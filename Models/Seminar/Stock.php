<?php

declare(strict_types=1);

namespace FvSeminar\Models\Seminar;

use Doctrine\ORM\Mapping as ORM;
use Shopware\Components\Model\ModelEntity;

/**
 * @ORM\Table(name="fv_seminar_stock")
 * @ORM\Entity()
 */
class Stock extends ModelEntity
{
    /**
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private int $id;

    /**
     * @ORM\Column(name="ol_seminar_nr", type="integer", nullable=false)
     */
    private int $olSeminarNr;

    /**
     * @ORM\Column(name="in_stock", type="integer", nullable=false)
     */
    private int $inStock = 0;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getOlSeminarNr(): int
    {
        return $this->olSeminarNr;
    }

    public function setOlSeminarNr(int $olSeminarNr): self
    {
        $this->olSeminarNr = $olSeminarNr;
        return $this;
    }

    public function getInStock(): int
    {
        return $this->inStock;
    }

    public function setInStock(int $inStock): self
    {
        $this->inStock = $inStock;
        return $this;
    }
}
