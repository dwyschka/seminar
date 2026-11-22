<?php

declare(strict_types=1);

namespace FvSeminar\Components\Persister;

use Doctrine\ORM\Exception\ORMException;
use Monolog\Logger;
use Shopware\Components\Model\ModelEntity;
use Shopware\Components\Model\ModelManager;

class EntityPersister implements PersistInterface
{
    protected ModelManager $manager;
    protected Logger $logger;

    public function __construct(ModelManager $manager, Logger $logger)
    {
        $this->manager = $manager;
        $this->logger = $logger;
    }

    public function persist(ModelEntity $entity): bool
    {
        try {
            $this->manager->persist($entity);
            $this->manager->getConnection()->beginTransaction();
        } catch (ORMException $e) {
            $this->logger->error('Error persisting entity ', [
                'message' => $e->getMessage()
            ]);
        }

        try {
            $this->manager->flush();
            $this->manager->getConnection()->commit();
            $this->manager->clear();

            return true;
        } catch (\Exception $e) {
            $this->manager->getConnection()->rollBack();
            $this->logger->error('Error saving entity ', [
                'message' => $e->getMessage()
            ]);

            return false;
        }
    }
}
