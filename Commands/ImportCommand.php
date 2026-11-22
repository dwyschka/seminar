<?php

declare(strict_types=1);

namespace FvSeminar\Commands;

use FvSeminar\Services\DataImport\AddressImportService;
use FvSeminar\Services\DataImport\CateringImportService;
use FvSeminar\Services\DataImport\CateringTranslationImportService;
use FvSeminar\Services\DataImport\ContactImportService;
use FvSeminar\Services\DataImport\ImportServiceInterface;
use FvSeminar\Services\DataImport\SeminarAddressImportService;
use FvSeminar\Services\DataImport\SeminarAddressTranslationImportService;
use FvSeminar\Services\DataImport\SeminarContactImportService;
use FvSeminar\Services\DataImport\SeminarImportService;
use FvSeminar\Services\DataImport\SeminarTranslationImportService;
use FvSeminar\Util\PluginDataService;
use Shopware\Commands\ShopwareCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use FvSeminar\Components\LockHandler\LockHandler;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use Symfony\Component\Filesystem\Filesystem;
use FvSeminar\Components\Logger\CsvImportLogger;

class ImportCommand extends ShopwareCommand
{
    private array $importClasses = [
        SeminarImportService::class,
        AddressImportService::class,
        ContactImportService::class,
        SeminarTranslationImportService::class,
        SeminarAddressImportService::class,
        SeminarAddressTranslationImportService::class,
        CateringImportService::class,
        CateringTranslationImportService::class,
        SeminarContactImportService::class,
    ];

    public function __construct()
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setName('fvseminar:import')
            ->setDescription('FvSeminar - import');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $lock = new LockHandler('fvseminar_import');
        $container = Shopware()->Container();
        $logDir = $container->get('kernel')->getLogDir();
        $lifetimeInDays = $container->get(PluginDataService::class)->getImportLogLifetime();

        register_shutdown_function(
            [$lock, 'release']
        );

        $styleError = new OutputFormatterStyle('red', 'black', array('bold'));
        $styleSuccess = new OutputFormatterStyle('green', 'black', array('bold'));
        $output->getFormatter()->setStyle('error', $styleError);
        $output->getFormatter()->setStyle('success', $styleSuccess);

        foreach ($this->importClasses as $class) {
            $logger = new CsvImportLogger(
                new Filesystem(),
                $lifetimeInDays,
                $logDir
            );

            $importService = $container->get($class);
            if (!$importService instanceof ImportServiceInterface) {
                continue;
            }
            $importService->setImportLogger($logger);

            $output->writeln([
                'Starting ' . $importService->getImportType() . ' ...',
                '============',
            ]);
            $errorMsg = $importService->processImport();

            if (strlen($errorMsg) > 0) {
                $output->writeln('<error>' . $errorMsg . '</error>');
            } else {
                $output->writeln('<success>Data imported successfully</success>');
            }
            $output->writeln(' ');
            unset($importService);
            unset($logger);
        }

        $output->writeln(' ');

        return 0;
    }
}
