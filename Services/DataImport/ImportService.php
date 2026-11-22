<?php

declare(strict_types=1);

namespace FvSeminar\Services\DataImport;

use Doctrine\DBAL\Exception;
use FilesystemIterator;
use SplFileInfo;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Util\PluginDataService;
use Monolog\ErrorHandler;
use Shopware\Components\Model\ModelManager;
use Enlight_Components_Db_Adapter_Pdo_Mysql;
use FvSeminar\Components\Logger\CsvImportLogger;
use FvSeminar\Components\Utils\FileHelper;
use FvSeminar\Components\Persister\PersistInterface;
use FvSeminar\Services\ImportMapper\MapperInterface;
use Shopware_Components_CsvIterator;

class ImportService implements ImportServiceInterface
{
    protected ModelManager $modelManager;
    protected Enlight_Components_Db_Adapter_Pdo_Mysql $db;
    protected CsvImportLogger $importLogger;
    protected array $aPluginSettings;
    protected string $importPath;
    protected string $importType = 'parent';
    protected string $entityClass = '';
    protected FileHelper $fileHelper;
    protected bool $convertToUTF8 = false;
    protected array $importCheckFields = [];
    protected ?int $shopId = null;
    protected PersistInterface $persister;
    protected string $rowIdentifier;
    protected MapperInterface $mapper;
    protected PluginDataService $pluginDataService;

    public function __construct(
        ModelManager $modelManager,
        \Enlight_Components_Db_Adapter_Pdo_Mysql $db,
        CsvImportLogger $importLogger,
        PluginDataService $pluginDataService,
        FileHelper $fileHelper,
        MapperInterface $mapper,
        PersistInterface $persister
    ) {
        $this->modelManager = $modelManager;
        $this->db = $db;
        $this->importLogger = $importLogger;
        $this->pluginDataService = $pluginDataService;
        $this->fileHelper = $fileHelper;
        $this->mapper = $mapper;
        $this->persister = $persister;
    }

    /**
     * @throws \Exception
     */
    public function processImport(?int $shopId = null): string
    {
        ini_set("max_execution_time", "0");
        ini_set("memory_limit", "3072M");

        $this->aPluginSettings = $this->pluginDataService->getPluginSettingsAsArray($shopId);
        $this->importPath = Shopware()->DocPath() . $this->aPluginSettings[ConstantsProvider::CONFIG_IMPORT_PATH];

        $errorMsg = '';
        $this->setShopId($shopId);
        ErrorHandler::register($this->importLogger);
        $this->importLogger->setLogSubFolder(
            $this->getLogSubFolderByImportType()
        );
        $this->importLogger->pushHandler(Shopware()->Container()->get('monolog.handler.main'));
        register_shutdown_function(
            [$this->importLogger, 'logEnd']
        );

        $importFile = $this->getImportFile();
        $this->importLogger->logStart();

        if (!$importFile) {
            $logMsgFileNotFound = 'CSV-File in "' . $this->importPath . '" not found.';
            $errorMsg .= $logMsgFileNotFound . "\n";
            $this->importLogger->addError($logMsgFileNotFound);

            return $errorMsg;
        } else {
            $this->importLogger->addDebug('Open CSV-File "' . $importFile->getRealPath() . '"');
        }

        if (!$this->fileHelper->isFileEncodingUTF8($importFile)) {
            $this->setConvertToUTF8(true);
        }

        $csvIterator = new Shopware_Components_CsvIterator($importFile, ';');

        //Step 1 - reading data
        $dataToImport = $this->getDataToImport($csvIterator);
        $this->importLogger->addDebug('Close CSV-File "' . $importFile->getRealPath() . '"');

        if (count($dataToImport) === 0) {
            $logMsgNoDataToImport = 'There is no data to import.';
            $errorMsg .= $logMsgNoDataToImport . "\n";
            $this->importLogger->addError($logMsgNoDataToImport);

            return $errorMsg;
        }

        //Step 2 - clean up data
        $recordsToImport = $this->cleanUpDataToImport($dataToImport, $csvIterator->GetHeader());

        //Step 3 - writing in DB
        $this->writeDataToImportInDB($recordsToImport);

        if ($this->aPluginSettings['fv_seminar_csv_import_delete_files']) {
            $this->importLogger->addDebug('Delete CSV-File "' . $importFile->getRealPath() . '"');
            unlink($importFile->getRealPath());
        }

        return $errorMsg;
    }

    public function getImportType(): string
    {
        return $this->importType;
    }

    public function getDataToImport(\Shopware_Components_CsvIterator $csvIterator): array
    {
        $dataToImport = array();
        $this->importLogger->addDebug('################### Start step 1: reading from File ###################');

        foreach ($csvIterator as $csvRow) {
            if ($this->isConvertToUTF8()) {
                array_walk($csvRow, array($this, 'convertCsvRowToUTF8'));
            }

            $dataToImport[] = $csvRow;
        }

        return $dataToImport;
    }

    public function cleanUpDataToImport(array $dataToImport, $csvHeader): array
    {
        $this->importLogger->addDebug('################### Start step 2: clean up data ###################');
        $skippedData = array();

        foreach ($dataToImport as $dataToImportKey => $csvRow) {
            foreach ($this->importCheckFields as $importCheckField) {
                if (!@isset($csvRow[$importCheckField]) or strlen(strval($csvRow[$importCheckField])) === 0) {
                    unset($dataToImport[$dataToImportKey]);
                    $this->importLogger->addAlert(
                        'Row with ' . $this->rowIdentifier . ' Nr. ' . $csvRow[$this->rowIdentifier] .
                        ' was excluded from import (value "' . $importCheckField . '" is missing or wrong)',
                        $csvRow
                    );
                    //This data can not be imported
                    $skippedData[] = $csvRow;
                }
            }
        }

        if (count($skippedData) > 0) {
            $skippedDataCsvName = $this->saveSkippedDataToCsv($skippedData, $csvHeader);
            $this->importLogger->addAlert('Excluded data saved in CSV-File "' . $skippedDataCsvName . '"');
        } else {
            $this->importLogger->addDebug('No problems found.');
        }

        return $dataToImport;
    }

    /**
     * @throws Exception
     */
    public function writeDataToImportInDB(array $dataToImport): void
    {
        $this->importLogger->addDebug('################### Start step 3: writing in DB ###################');

        if (count($dataToImport) === 0) {
            return;
        }

        $tableName = $this->modelManager->getClassMetadata($this->entityClass)->getTableName();
        $this->truncateTables([$tableName]);

        foreach ($dataToImport as $csvRow) {
            $data = $this->mapper->map($csvRow);
            $entity = new $this->entityClass();

            $entity->fromArray($data);

            if ($this->persister->persist($entity)) {
                $this->importLogger->debug($this->entityClass . ' created', $data);
            }
        }
    }

    public function setImportLogger(CsvImportLogger $importLogger): void
    {
        $this->importLogger = $importLogger;
    }

    private function getShopId(): ?int
    {
        return $this->shopId;
    }

    private function setShopId(?int $shopId): void
    {
        $this->shopId = !is_null($shopId) ? $shopId : 1;
    }

    private function convertCsvRowToUTF8(&$csvRow): void
    {
        $csvRow = $this->w1250ToUtf8($csvRow);
    }

    private function convertCsvRowFromUTF8(&$csvRow): void
    {
        $csvRow = iconv('UTF-8', 'Windows-1250', $csvRow);
    }

    private function saveSkippedDataToCsv(array $skippedData, $csvHeader): string
    {
        $filename = str_replace('.log', '_missing.csv', $this->importLogger->getFilename());
        $path = $this->importLogger->getLogFolder() . '/' . $filename;
        $fp = fopen($path, 'w');
        fputcsv($fp, $csvHeader, ";");
        foreach ($skippedData as $csvRow) {
            if ($this->isConvertToUTF8()) {
                //array_walk($csvRow, array($this, 'convertCsvRowFromUTF8'));
            }
            fputcsv($fp, $csvRow, ";");
        }
        fclose($fp);

        return $path;
    }

    private function getImportFile(): ?SplFileInfo
    {
        $files = array();
        $filePattern = $this->getFilePatternByImportType();
        $dir = new \RecursiveDirectoryIterator(realpath($this->importPath), FilesystemIterator::SKIP_DOTS);
        $iterator = new \RecursiveIteratorIterator($dir);

        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {
            $fileExt = strtolower($file->getExtension());
            if ($fileExt === 'csv' and ($filePattern === $file->getFilename())) {
                $realPath = $file->getRealPath();

                $content = file_get_contents($realPath);
                if ('UTF-8' !== mb_detect_encoding($content, ['UTF-8', 'windows-1252'], true)) {
                    file_put_contents($realPath, utf8_encode($content));
                }
                
                $files[] = [
                    'file' => $file,
                    'mTime' => $file->getMTime()
                ];
            }
        }


        if (count($files) > 0) {
            usort($files, function ($a, $b) {
                if ($a['mTime'] === $b['mTime']) {
                    return 0;
                }
                return ($a['mTime'] > $b['mTime']) ? 1 : -1;
            });

            return $files[0]['file'];
        }

        return null;
    }

    private function setConvertToUTF8(bool $convertToUTF8): void
    {
        $this->convertToUTF8 = $convertToUTF8;
    }

    private function isConvertToUTF8(): bool
    {
        return $this->convertToUTF8;
    }

    /**
     * @throws Exception
     */
    private function truncateTables(array $tables): void
    {
        $connection = $this->modelManager->getConnection();
        $platform = $connection->getDatabasePlatform();
        $connection->executeStatement('SET foreign_key_checks = 0');

        foreach ($tables as $table) {
            $connection->executeStatement($platform->getTruncateTableSQL($table, true));
            $this->importLogger->debug('Truncate table "' . $table . '"');
        }
        $connection->executeStatement('SET foreign_key_checks = 1');
    }

    private function getFilePatternByImportType(): string
    {
        return match ($this->getImportType()) {
            ConstantsProvider::ADDRESS_IMPORT_TYPE => $this->aPluginSettings['fv_seminar_csv_seminar_address_file_pattern'],
            ConstantsProvider::CONTACT_IMPORT_TYPE => $this->aPluginSettings['fv_seminar_csv_seminar_contact_file_pattern'],
            ConstantsProvider::CATERING_IMPORT_TYPE => $this->aPluginSettings['fv_seminar_csv_seminar_catering_file_pattern'],
            ConstantsProvider::CATERING_TRANSLATION_IMPORT_TYPE => $this->aPluginSettings['fv_seminar_csv_seminar_catering_translation_file_pattern'],
            ConstantsProvider::SEMINAR_IMPORT_TYPE => $this->aPluginSettings['fv_seminar_csv_seminar_file_pattern'],
            ConstantsProvider::SEMINAR_ADDRESS_IMPORT_TYPE => $this->aPluginSettings['fv_seminar_csv_seminar_address_assignment_file_pattern'],
            ConstantsProvider::SEMINAR_ADDRESS_TRANSLATION_IMPORT_TYPE => $this->aPluginSettings['fv_seminar_csv_seminar_address_assignment_translation_file_pattern'],
            ConstantsProvider::SEMINAR_CONTACT_IMPORT_TYPE => $this->aPluginSettings['fv_seminar_csv_seminar_contact_assignment_file_pattern'],
            ConstantsProvider::SEMINAR_TRANSLATION_IMPORT_TYPE => $this->aPluginSettings['fv_seminar_csv_seminar_translation_file_pattern'],
            ConstantsProvider::STOCK_IMPORT_TYPE => $this->aPluginSettings['fv_seminar_csv_seminar_stock_file_pattern'],
        };
    }

    private function getLogSubFolderByImportType(): string
    {
        return match ($this->getImportType()) {
            ConstantsProvider::ADDRESS_IMPORT_TYPE => ConstantsProvider::ADDRESS_IMPORT_LOG_DIR,
            ConstantsProvider::CONTACT_IMPORT_TYPE => ConstantsProvider::CONTACT_IMPORT_LOG_DIR,
            ConstantsProvider::CATERING_IMPORT_TYPE => ConstantsProvider::CATERING_IMPORT_LOG_DIR,
            ConstantsProvider::CATERING_TRANSLATION_IMPORT_TYPE => ConstantsProvider::CATERING_TRANSLATION_IMPORT_LOG_DIR,
            ConstantsProvider::SEMINAR_IMPORT_TYPE => ConstantsProvider::SEMINAR_IMPORT_LOG_DIR,
            ConstantsProvider::SEMINAR_ADDRESS_IMPORT_TYPE => ConstantsProvider::SEMINAR_ADDRESS_IMPORT_LOG_DIR,
            ConstantsProvider::SEMINAR_ADDRESS_TRANSLATION_IMPORT_TYPE => ConstantsProvider::SEMINAR_ADDRESS_TRANSLATION_IMPORT_LOG_DIR,
            ConstantsProvider::SEMINAR_CONTACT_IMPORT_TYPE => ConstantsProvider::SEMINAR_CONTACT_IMPORT_LOG_DIR,
            ConstantsProvider::SEMINAR_TRANSLATION_IMPORT_TYPE => ConstantsProvider::SEMINAR_TRANSLATION_IMPORT_LOG_DIR,
            ConstantsProvider::STOCK_IMPORT_TYPE => ConstantsProvider::STOCK_IMPORT_LOG_DIR,
        };
    }

    private function w1250ToUtf8($text): string
    {
        $map = array(
            chr(0x8A) => chr(0xA9),
            chr(0x8C) => chr(0xA6),
            chr(0x8D) => chr(0xAB),
            chr(0x8E) => chr(0xAE),
            chr(0x8F) => chr(0xAC),
            chr(0x9C) => chr(0xB6),
            chr(0x9D) => chr(0xBB),
            chr(0xA1) => chr(0xB7),
            chr(0xA5) => chr(0xA1),
            chr(0xBC) => chr(0xA5),
            chr(0x9F) => chr(0xBC),
            chr(0xB9) => chr(0xB1),
            chr(0x9A) => chr(0xB9),
            chr(0xBE) => chr(0xB5),
            chr(0x9E) => chr(0xBE),
            chr(0x80) => '&euro;',
            chr(0x82) => '&sbquo;',
            chr(0x84) => '&bdquo;',
            chr(0x85) => '&hellip;',
            chr(0x86) => '&dagger;',
            chr(0x87) => '&Dagger;',
            chr(0x89) => '&permil;',
            chr(0x8B) => '&lsaquo;',
            chr(0x91) => '&lsquo;',
            chr(0x92) => '&rsquo;',
            chr(0x93) => '&ldquo;',
            chr(0x94) => '&rdquo;',
            chr(0x95) => '&bull;',
            chr(0x96) => '&ndash;',
            chr(0x97) => '&mdash;',
            chr(0x99) => '&trade;',
            chr(0x9B) => '&rsquo;',
            chr(0xA6) => '&brvbar;',
            chr(0xA9) => '&copy;',
            chr(0xAB) => '&laquo;',
            chr(0xAE) => '&reg;',
            chr(0xB1) => '&plusmn;',
            chr(0xB5) => '&micro;',
            chr(0xB6) => '&para;',
            chr(0xB7) => '&middot;',
            chr(0xBB) => '&raquo;',
        );

        return html_entity_decode(mb_convert_encoding(strtr($text, $map), 'UTF-8', 'ISO-8859-2'), ENT_QUOTES, 'UTF-8');
    }
}
