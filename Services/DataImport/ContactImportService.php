<?php

declare(strict_types=1);

namespace FvSeminar\Services\DataImport;

use FvSeminar\Models\Contact\Contact;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Util\PluginDataService;
use Shopware\Components\Model\ModelManager;
use FvSeminar\Components\Logger\CsvImportLogger;
use FvSeminar\Components\Utils\FileHelper;
use FvSeminar\Components\Persister\PersistInterface;
use FvSeminar\Services\ImportMapper\MapperInterface;

class ContactImportService extends ImportService
{
    protected string $importType = ConstantsProvider::CONTACT_IMPORT_TYPE;
    protected string $entityClass = Contact::class;
    protected array $importCheckFields = ['Nummer'];
    protected string $rowIdentifier = 'Nummer';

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
