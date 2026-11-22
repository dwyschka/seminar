<?php

declare(strict_types=1);

use Monolog\Logger;
use Shopware\Models\Article\Detail;

//@codingStandardsIgnoreLine
class Shopware_Controllers_Backend_FvSeminarWaitingList extends Shopware_Controllers_Backend_Application
{
    protected $model = 'FvSeminar\Models\WaitingList\WaitingList';
    protected $alias = 'waitingList';

    private Logger $pluginLogger;
    private $modelManager;
    
    public function preDispatch(): void
    {
        parent::preDispatch();
        $this->pluginLogger = $this->container->get('pluginlogger');
        $this->modelManager = $this->container->get('models');
    }

    public function listAction(): void
    {
        // Get standard list data
        parent::listAction();

        $repository = $this->modelManager->getRepository($this->model);
        // Get the view data
        $data = $this->View()->getAssign();
        
        // Modify the data
        if (isset($data['data'])) {
            foreach ($data['data'] as &$item) {
                // Format birthday for display
                $seminarWaitingList = $repository->find($item['id']);

                $detailRepository = Shopware()->Models()->getRepository(Detail::class);
                try {
                    $articleNumber = $seminarWaitingList->getSeminar()->getArticleNumber();

                    $articleDetail = $detailRepository->findOneBy(['number' => $articleNumber]);

                    if ($articleDetail === null) {
                        $name = 'UNKNOWN';
                    } else {
                        $name = $articleDetail->getArticle()->getName();
                    }
                    $item['seminarId'] = $seminarWaitingList->getSeminar()->getOlSeminarNr();
                    $item['seminarName'] = sprintf('%s - %s', $articleNumber, $name);

                } catch (\Exception $e) {
                    
                }
            }
        }

        // Reassign modified data to view
        $this->View()->assign($data);
    }
        
    public function save($data): array
    {
        try {
            $data['birthday'] = new Datetime($data['birthday']);
        } catch (Exception $exception) {
            $this->pluginLogger->error('FvSeminarWaitingList backend save', [
                'message' => $exception->getMessage()
            ]);
        }

        return parent::save($data);
    }
}
