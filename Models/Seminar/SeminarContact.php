<?php

declare(strict_types=1);

namespace FvSeminar\Models\Seminar;

use Doctrine\ORM\Mapping as ORM;
use Shopware\Components\Model\ModelEntity;

/**
 * @ORM\Table(name="fv_seminar_contact_assignment")
 * @ORM\Entity()
 */
class SeminarContact extends ModelEntity
{
    /**
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private int $id;

    /**
     * @ORM\Column(name="ol_client_nr", type="integer", nullable=false)
     */
    private int $olClientNr;

    /**
     * @ORM\Column(name="ol_seminar_nr", type="integer", nullable=false)
     */
    private int $olSeminarNr;

    /**
     * @ORM\Column(name="ol_contact_nr", type="integer", nullable=false)
     */
    private int $olContactNr;

    /**
     * @ORM\Column(name="type", type="integer", nullable=true)
     */
    private ?int $type;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getOlClientNr(): int
    {
        return $this->olClientNr;
    }

    public function setOlClientNr(int $olClientNr): self
    {
        $this->olClientNr = $olClientNr;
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

    public function getOlContactNr(): int
    {
        return $this->olContactNr;
    }

    public function setOlContactNr(int $olContactNr): self
    {
        $this->olContactNr = $olContactNr;
        return $this;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(?int $type): self
    {
        $this->type = $type;
        return $this;
    }
}
