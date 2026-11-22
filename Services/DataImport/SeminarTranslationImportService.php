<?php

declare(strict_types=1);

namespace FvSeminar\Services\DataImport;

use FvSeminar\Models\Seminar\SeminarTranslation;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Util\PluginDataService;
use Shopware\Components\Model\ModelManager;
use FvSeminar\Components\Logger\CsvImportLogger;
use FvSeminar\Components\Utils\FileHelper;
use FvSeminar\Components\Persister\PersistInterface;
use FvSeminar\Services\ImportMapper\MapperInterface;

class SeminarTranslationImportService extends ImportService
{
    protected string $importType = ConstantsProvider::SEMINAR_TRANSLATION_IMPORT_TYPE;
    protected string $entityClass = SeminarTranslation::class;
    protected array $importCheckFields = ['SeminarID'];
    protected string $rowIdentifier = 'SeminarID';

    public function __construct(
        ModelManager $modelManager,
        \Enlight_Components_Db_Adapter_Pdo_Mysql $db,
        CsvImportLogger $importLogger,
        PluginDataService $pluginDataService,
        FileHelper $fileHelper,
        MapperInterface $mapper,
        PersistInterface $persister
    ) {
        parent::__construct($modelManager, $db, $importLogger, $pluginDataService, $fileHelper, $mapper, $persister);
    }
}
