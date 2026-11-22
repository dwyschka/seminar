<?php

declare(strict_types=1);

namespace FvSeminar\Services\DataImport;

use FvSeminar\Models\Address\Address;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Util\PluginDataService;
use Shopware\Components\Model\ModelManager;
use FvSeminar\Components\Logger\CsvImportLogger;
use FvSeminar\Components\Utils\FileHelper;
use FvSeminar\Components\Persister\PersistInterface;
use FvSeminar\Services\ImportMapper\MapperInterface;

class AddressImportService extends ImportService
{
    protected string $importType = ConstantsProvider::ADDRESS_IMPORT_TYPE;
    protected string $entityClass = Address::class;
    protected array $importCheckFields = ['Name1'];
    protected string $rowIdentifier = 'Name1';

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
