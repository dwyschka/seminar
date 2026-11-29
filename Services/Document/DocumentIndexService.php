<?php

declare(strict_types=1);

namespace FvSeminar\Services\Document;

use DateTime;
use DirectoryIterator;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Util\PluginDataService;
use Monolog\Logger;
use Shopware\Components\Model\ModelManager;
use FvSeminar\Models\Document\Document;

class DocumentIndexService
{
    /** Erlaubte Dateierweiterungen, die indiziert werden */
    private array $allowedExtensions = ['pdf'];

    private ModelManager $modelManager;
    private PluginDataService $pluginDataService;
    private Logger $pluginLogger;

    public function __construct(
        ModelManager $modelManager,
        PluginDataService $pluginDataService,
        Logger $pluginLogger
    ) {
        $this->modelManager = $modelManager;
        $this->pluginDataService = $pluginDataService;
        $this->pluginLogger = $pluginLogger;
    }

    /**
     * Indiziert alle neuen Dokumente im Kunden-Dokumenten-Ordner.
     * Bereits indizierte Dateien (per Dateiname) werden uebersprungen,
     * Dateien bleiben im Ordner (Download im Kundenkonto bleibt erhalten).
     */
    public function processIndex(): string
    {
        $errorMsg = '';
        $pluginSettings = $this->pluginDataService->getPluginSettingsAsArray();
        $folderPath = (string) ($pluginSettings[ConstantsProvider::CONFIG_CUSTOMER_DOWNLOAD_PATH] ?? '');

        $folderRealPath = $this->resolveFolderPath($folderPath);
        if ($folderRealPath === null) {
            $errorMsg = 'Document folder in "' . $folderPath . '" not found or not readable.';
            $this->pluginLogger->error('DocumentsIndex', ['message' => $errorMsg]);

            return $errorMsg;
        }

        $documentFolderFiles = $this->scanFolder($folderRealPath);
        if (count($documentFolderFiles) === 0) {
            return '';
        }

        $indexed = 0;
        $skipped = [];

        foreach ($documentFolderFiles as $file) {
            $fileName = $file['fileName'];
            $filePath = $file['filePath'];

            $existingDocument = $this->modelManager
                ->getRepository(Document::class)
                ->findOneBy(['fileName' => $fileName]);
            if ($existingDocument !== null) {
                continue;
            }

            $parsed = $this->parseFileName($file['baseName']);
            if ($parsed['customerNumber'] === null) {
                $skipped[] = $fileName;
                continue;
            }

            $newDocument = new Document();
            $newDocument->setCustomerNumber($parsed['customerNumber']);
            $newDocument->setSeminarNr($parsed['seminarNr']);
            $newDocument->setDocumentType($parsed['documentType']);
            $newDocument->setFileName($fileName);
            $newDocument->setFilePath($filePath);
            $newDocument->setFileSize((int) filesize($filePath));
            $newDocument->setFileSha256(@hash_file('sha256', $filePath) ?: null);
            $newDocument->setIndexedAt(new DateTime());
            $newDocument->setMailStatus(Document::MAIL_STATUS_PENDING);

            $this->modelManager->persist($newDocument);
            $indexed++;
        }

        try {
            $this->modelManager->flush();
        } catch (\Throwable $e) {
            $errorMsg = 'Documents index: flush failed: ' . $e->getMessage();
            $this->pluginLogger->error('DocumentsIndex', ['message' => $errorMsg]);
        }

        if (count($skipped) > 0) {
            $this->pluginLogger->warning('DocumentsIndex', [
                'message' => 'Skipped files without valid customer number in file name',
                'files' => $skipped,
            ]);
        }

        if ($indexed > 0) {
            $this->pluginLogger->info('DocumentsIndex', ['message' => 'Indexed ' . $indexed . ' new document(s)']);
        }

        return $errorMsg;
    }

    private function resolveFolderPath(string $folderPath): ?string
    {
        if (trim($folderPath) === '') {
            return null;
        }

        $folderPath = Shopware()->DocPath() . ltrim($folderPath, '/');
        $folderRealPath = realpath($folderPath);

        if ($folderRealPath === false || !is_dir($folderRealPath) || !is_readable($folderRealPath)) {
            return null;
        }

        return $folderRealPath;
    }

    /**
     * Flat scan des Ordners, ohne Unterverzeichnisse (analog zum Download im Kundenkonto).
     *
     * @return array<int, array{fileName: string, baseName: string, filePath: string}>
     */
    private function scanFolder(string $folderRealPath): array
    {
        $result = [];

        foreach (new DirectoryIterator($folderRealPath) as $file) {
            if ($file->isDot() || !$file->isFile()) {
                continue;
            }

            $extension = strtolower($file->getExtension());
            if (!in_array($extension, $this->allowedExtensions, true)) {
                continue;
            }

            $result[] = [
                'fileName' => $file->getBasename(),
                'baseName' => $file->getBasename('.' . $file->getExtension()),
                'filePath' => $file->getPathname(),
            ];
        }

        return $result;
    }

    /**
     * Zerlegt "<Kundennummer>[_<SeminarNr>]_<Typ>" in customerNumber, seminarNr, documentType.
     *
     * @return array{customerNumber: ?string, seminarNr: ?int, documentType: ?string}
     */
    public function parseFileName(string $baseName): array
    {
        $segments = explode('_', $baseName);
        if (count($segments) < 2) {
            return ['customerNumber' => null, 'seminarNr' => null, 'documentType' => null];
        }

        $customerNumber = trim(array_shift($segments));
        if ($customerNumber === '') {
            return ['customerNumber' => null, 'seminarNr' => null, 'documentType' => null];
        }

        $seminarNr = null;
        if (count($segments) > 1 && ctype_digit($segments[0])) {
            $seminarNr = (int) $segments[0];
            array_shift($segments);
        }

        $documentType = trim(implode('_', $segments));

        return [
            'customerNumber' => $customerNumber,
            'seminarNr' => $seminarNr,
            'documentType' => $documentType !== '' ? $documentType : null,
        ];
    }
}
