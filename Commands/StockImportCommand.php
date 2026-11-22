<?php

declare(strict_types=1);

namespace FvSeminar\Commands;

use Shopware\Commands\ShopwareCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use FvSeminar\Components\LockHandler\LockHandler;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use FvSeminar\Services\DataImport\StockImportService;

class StockImportCommand extends ShopwareCommand
{
    public function __construct()
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setName('fvseminar:stock:import')
            ->setDescription('FvSeminar - stock import');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $lock = new LockHandler('fvseminar_stock_import');
        $container = Shopware()->Container();

        register_shutdown_function(
            [$lock, 'release']
        );

        $styleError = new OutputFormatterStyle('red', 'black', array('bold'));
        $styleSuccess = new OutputFormatterStyle('green', 'black', array('bold'));
        $output->getFormatter()->setStyle('error', $styleError);
        $output->getFormatter()->setStyle('success', $styleSuccess);

        $stockImportService = $container->get(StockImportService::class);
        $output->writeln([
            'Starting ' . $stockImportService->getImportType() . ' ...',
            '============',
        ]);
        $errorMsg = $stockImportService->processImport();

        if (strlen($errorMsg) > 0) {
            $output->writeln('<error>' . $errorMsg . '</error>');
        } else {
            $output->writeln('<success>Data imported successfully</success>');
        }
        $output->writeln(' ');

        return 0;
    }
}
