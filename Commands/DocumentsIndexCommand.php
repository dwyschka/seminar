<?php

declare(strict_types=1);

namespace FvSeminar\Commands;

use FvSeminar\Components\LockHandler\LockHandler;
use FvSeminar\Services\Document\DocumentIndexService;
use Shopware\Commands\ShopwareCommand;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class DocumentsIndexCommand extends ShopwareCommand
{
    protected function configure(): void
    {
        $this
            ->setName('fvseminar:documents:index')
            ->setDescription('FvSeminar - index new customer documents');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $lock = new LockHandler('fvseminar_documents_index');
        $container = Shopware()->Container();

        register_shutdown_function(
            [$lock, 'release']
        );

        $styleError = new OutputFormatterStyle('red', 'black', array('bold'));
        $styleSuccess = new OutputFormatterStyle('green', 'black', array('bold'));
        $output->getFormatter()->setStyle('error', $styleError);
        $output->getFormatter()->setStyle('success', $styleSuccess);

        $documentIndexService = $container->get(DocumentIndexService::class);
        $output->writeln([
            'Starting documents indexing ...',
            '============',
        ]);
        $errorMsg = $documentIndexService->processIndex();

        if (strlen($errorMsg) > 0) {
            $output->writeln('<error>' . $errorMsg . '</error>');
        } else {
            $output->writeln('<success>Documents indexed successfully</success>');
        }
        $output->writeln(' ');

        return 0;
    }
}
