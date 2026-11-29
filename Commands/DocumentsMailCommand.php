<?php

declare(strict_types=1);

namespace FvSeminar\Commands;

use FvSeminar\Components\LockHandler\LockHandler;
use FvSeminar\Services\Document\DocumentMailService;
use Shopware\Commands\ShopwareCommand;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class DocumentsMailCommand extends ShopwareCommand
{
    protected function configure(): void
    {
        $this
            ->setName('fvseminar:documents:send')
            ->setDescription('FvSeminar - send notification mails for new customer documents');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $lock = new LockHandler('fvseminar_documents_send');
        $container = Shopware()->Container();

        register_shutdown_function(
            [$lock, 'release']
        );

        $styleError = new OutputFormatterStyle('red', 'black', array('bold'));
        $styleSuccess = new OutputFormatterStyle('green', 'black', array('bold'));
        $output->getFormatter()->setStyle('error', $styleError);
        $output->getFormatter()->setStyle('success', $styleSuccess);

        $documentMailService = $container->get(DocumentMailService::class);
        $output->writeln([
            'Starting documents mail dispatch ...',
            '============',
        ]);
        $errorMsg = $documentMailService->processMails();

        if (strlen($errorMsg) > 0) {
            $output->writeln('<error>' . $errorMsg . '</error>');
        } else {
            $output->writeln('<success>Document mails processed successfully</success>');
        }
        $output->writeln(' ');

        return 0;
    }
}
