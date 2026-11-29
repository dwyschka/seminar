<?php

declare(strict_types=1);

use Doctrine\ORM\Query\Expr\Join;
use Monolog\Logger;
use Shopware\Models\Article\Detail;

//@codingStandardsIgnoreLine
class Shopware_Controllers_Backend_FvSeminarWaitingList extends Shopware_Controllers_Backend_Application
{
    protected $model = 'FvSeminar\Models\WaitingList\WaitingList';
    protected $alias = 'waitingList';

    private Logger $pluginLogger;
    private $modelManager;
    private ?string $searchTerm = null;
    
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

                    $variant = '';
                    $articleId = null;
                    if ($articleDetail === null) {
                        $name = 'UNKNOWN';
                    } else {
                        $name = $articleDetail->getArticle()->getName();
                        $articleId = $articleDetail->getArticle()->getId();
                        $options = [];
                        foreach ($articleDetail->getConfiguratorOptions() as $option) {
                            $options[] = $option->getName();
                        }
                        $variant = implode(', ', $options);
                    }
                    $item['seminarId'] = $seminarWaitingList->getSeminar()->getOlSeminarNr();
                    $item['articleNumber'] = $articleNumber;
                    $item['articleId'] = $articleId;
                    $item['seminarName'] = $name;
                    $item['seminarVariant'] = $variant;
                    $item['seminarStartDate'] = $seminarWaitingList->getSeminar()->getStartDate();
                    $item['seminarDuration'] = $seminarWaitingList->getSeminar()->getDurationDays();

                } catch (\Exception $e) {
                    
                }
            }
        }

        // Reassign modified data to view
        $this->View()->assign($data);
    }
        
    /**
     * Die Standardsuche durchsucht nur die Spalten der Warteliste und verknuepft die Bedingungen
     * per OR mit den uebrigen Filtern. Darum wird der Suchbegriff hier herausgenommen und in
     * getListQuery() als eigene, geklammerte Bedingung inkl. Seminar und Artikelname angewendet.
     */
    protected function getList($offset, $limit, $sort = [], $filter = [], array $wholeParams = [])
    {
        $this->searchTerm = null;

        foreach ($filter as $key => $condition) {
            if (($condition['property'] ?? null) === 'search') {
                $this->searchTerm = trim((string) $condition['value']);
                unset($filter[$key]);
            }
        }

        return parent::getList($offset, $limit, $sort, array_values($filter), $wholeParams);
    }

    protected function getListQuery()
    {
        $builder = parent::getListQuery();

        if ($this->searchTerm === null || $this->searchTerm === '') {
            return $builder;
        }

        $builder->leftJoin($this->alias . '.seminar', 'seminar')
            ->leftJoin(Detail::class, 'articleDetail', Join::WITH, 'articleDetail.number = seminar.articleNumber')
            ->leftJoin('articleDetail.article', 'article')
            ->leftJoin('articleDetail.configuratorOptions', 'configuratorOption');

        $searchFields = [
            $this->alias . '.firstName',
            $this->alias . '.lastName',
            $this->alias . '.email',
            $this->alias . '.phone',
            $this->alias . '.birthplace',
            $this->alias . '.seminarDescription',
            'seminar.olSeminarNr',
            'seminar.articleNumber',
            'article.name',
            'configuratorOption.name',
        ];

        $dateFields = [
            $this->alias . '.createdAt',
            'seminar.startDate',
        ];

        $where = [];
        foreach ($searchFields as $field) {
            $where[] = $builder->expr()->like($field, ':search');
        }
        foreach ($dateFields as $field) {
            $where[] = $builder->expr()->like($field, ':dateSearch');
        }

        $builder->andWhere($builder->expr()->orX(...$where))
            ->setParameter('search', '%' . $this->searchTerm . '%')
            ->setParameter('dateSearch', '%' . $this->convertDateSearchTerm($this->searchTerm) . '%');

        return $builder;
    }

    /**
     * Wandelt deutsche Datumsangaben in das DB-Format um, damit z.B. "22.11.2026", "11.2026"
     * oder "22.11." in datetime-Spalten gefunden werden.
     */
    private function convertDateSearchTerm(string $term): string
    {
        if (preg_match('/^(\d{1,2})\.(\d{1,2})\.(\d{4})$/', $term, $m)) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }

        if (preg_match('/^(\d{1,2})\.(\d{4})$/', $term, $m)) {
            return sprintf('%04d-%02d', $m[2], $m[1]);
        }

        if (preg_match('/^(\d{1,2})\.(\d{1,2})\.?$/', $term, $m)) {
            return sprintf('-%02d-%02d', $m[2], $m[1]);
        }

        return $term;
    }

    public function save($data): array
    {
        // created_at wird nur beim Anlegen gesetzt und ist im Backend nicht editierbar,
        // die Seminar-Felder werden nur fuer die Anzeige in listAction() ergaenzt
        unset(
            $data['createdAt'],
            $data['articleNumber'],
            $data['articleId'],
            $data['seminarVariant'],
            $data['seminarStartDate'],
            $data['seminarDuration'],
            $data['customerName']
        );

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
