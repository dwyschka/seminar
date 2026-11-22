<?php

declare(strict_types=1);

namespace FvSeminar\Models\Seminar;

use Shopware\Components\Model\ModelEntity;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="fv_seminar_catering")
 * @ORM\Entity()
 */
class Catering extends ModelEntity
{
    /**
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private int $id;

    /**
     * @ORM\Column(name="ol_catering_nr", type="integer", nullable=false)
     */
    private int $olCateringNr;

    /**
     * @ORM\Column(name="ol_client_nr", type="integer", nullable=false)
     */
    private int $olClientNr;

    /**
     * @ORM\Column(name="ol_seminar_nr", type="integer", nullable=false)
     */
    private int $olSeminarNr;

    /**
     * @ORM\Column(name="article_number", type="string", nullable=true)
     */
    private ?string $articleNumber;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getOlCateringNr(): int
    {
        return $this->olCateringNr;
    }

    public function setOlCateringNr(int $olCateringNr): self
    {
        $this->olCateringNr = $olCateringNr;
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

    public function getArticleNumber(): ?string
    {
        return $this->articleNumber;
    }

    public function setArticleNumber(?string $articleNumber): self
    {
        $this->articleNumber = $articleNumber;
        return $this;
    }
}
