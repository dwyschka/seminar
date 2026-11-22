<?php

declare(strict_types=1);

namespace FvSeminar\Components\Persister;

use Shopware\Components\Model\ModelEntity;

interface PersistInterface
{
    public function persist(ModelEntity $entity): bool;
}
