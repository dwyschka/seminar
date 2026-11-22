<?php

declare(strict_types=1);

namespace FvSeminar\Services\WaitingList;

use Shopware\Components\Model\ModelManager;
use FvSeminar\Models\WaitingList\WaitingList;

class WaitingListService
{
    private ModelManager $modelManager;

    public function __construct(ModelManager $modelManager)
    {
        $this->modelManager = $modelManager;
    }

    public function save(array $data): WaitingList
    {
        $waitingList = new WaitingList();
        $waitingList->fromArray($data);

        $this->modelManager->persist($waitingList);
        $this->modelManager->flush();

        return $waitingList;
    }
}
