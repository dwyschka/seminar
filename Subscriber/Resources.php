<?php

declare(strict_types=1);

namespace FvSeminar\Subscriber;

use Enlight\Event\SubscriberInterface;
use FvSeminar\Components\Utils\Cli;
use Shopware\Components\Plugin\Configuration\CachedReader;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Models\Seminar\Seminar;

class Resources implements SubscriberInterface
{
    private string $pluginDir;

    public function __construct(string $pluginDir)
    {
        $this->pluginDir = $pluginDir;
    }

    public static function getSubscribedEvents(): array
    {
        return array(
            'Theme_Inheritance_Template_Directories_Collected' => 'onCollectTemplateDir',
            'Shopware_CronJob_FvSeminarCronjobSetDates' => 'onFvSeminarCronjob'
        );
    }

    public function onCollectTemplateDir(\Enlight_Event_EventArgs $args): void
    {
        $dirs = $args->getReturn();
        $dirs[] = $this->pluginDir . '/Resources/views/';
        $args->setReturn($dirs);
    }


    public function onFvSeminarCronjob(\Shopware_Components_Cron_CronJob $job) {

        $container = Shopware()->Container();
        $logger = Shopware()->Container()->get('pluginlogger');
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
                    $detailData->getAttribute()->setFvSeminarNextDate(null);
                    continue;
                }

                $date = $seminar->getStartDate()->format('Y-m-d');
                $time = strtotime($date);
                $today = strtotime(date('Y-m-d'));

                if($time < $today) {
                    $date = null;
                }

                $detailData->getAttribute()->setFvSeminarNextDate($date);
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
        Shopware()->Models()->flush();

    }
}
