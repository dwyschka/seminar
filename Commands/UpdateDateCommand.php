<?php

declare(strict_types=1);

namespace FvSeminar\Commands;

use Shopware\Commands\ShopwareCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Formatter\OutputFormatterStyle;
use FvSeminar\Services\DataImport\StockImportService;
use FvSeminar\Models\Seminar\Seminar;

class UpdateDateCommand extends ShopwareCommand
{
    public function __construct()
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setName('fvseminar:update:date')
            ->setDescription('FvSeminar - update date');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {

        $container = Shopware()->Container();
        $logger = Shopware()->Container()->get('pluginlogger');

        $styleError = new OutputFormatterStyle('red', 'black', array('bold'));
        $styleSuccess = new OutputFormatterStyle('green', 'black', array('bold'));
        $output->getFormatter()->setStyle('error', $styleError);
        $output->getFormatter()->setStyle('success', $styleSuccess);

        $modelManager = Shopware()->Container()->get('models');
        $seminarRepository = $modelManager->getRepository(Seminar::class);

        $articleDetailRepository = Shopware()->Models()->getRepository('Shopware\Models\Article\Detail');

        try {
            foreach($articleDetailRepository->findAll() as $detailData) {

                $orderNumber = $detailData->getNumber();
                $seminar = $seminarRepository->findOneBy(['articleNumber' => $orderNumber], [
                    'startDate' => 'ASC',
                ]);

                if(!$seminar) {
                    $output->writeln('Not found ' . $orderNumber);
                    $detailData->getAttribute()->setFvSeminarNextDate(null);
                    continue;
                }

                $date = $seminar->getStartDate()->format('Y-m-d');
                $time = strtotime($date);
                $today = strtotime(date('Y-m-d'));

                if($time < $today) {
                    $date = null;
                }

                $output->writeln('Set Date ' . $date . ' Set Data' . $seminar->getArticleNumber());
                $detailData->getAttribute()->setFvSeminarNextDate($date);
            }
        } catch (\Exception $e) {
            $output->writeln($e->getMessage());
        }
        Shopware()->Models()->flush();

        return 0;
    }
}
