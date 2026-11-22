<?php

declare(strict_types=1);

namespace FvSeminar\Models\Seminar;

use Shopware\Components\Model\ModelEntity;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="fv_seminar_address_assignment_translation")
 * @ORM\Entity()
 */
class SeminarAddressTranslation extends ModelEntity
{
    /**
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private int $id;

    /**
     * @ORM\Column(name="ol_seminar_address_nr", type="integer", nullable=false)
     */
    private int $olSeminarAddressNr;

    /**
     * @ORM\Column(name="locale_id", type="integer", nullable=false)
     */
    private int $localeId;

    /**
     * @ORM\Column(name="description", type="text", nullable=true)
     */
    private ?string $description;

    /**
     * @ORM\Column(name="description_html", type="text", nullable=true)
     */
    private ?string $descriptionHtml;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getOlSeminarAddressNr(): int
    {
        return $this->olSeminarAddressNr;
    }

    public function setOlSeminarAddressNr(int $olSeminarAddressNr): self
    {
        $this->olSeminarAddressNr = $olSeminarAddressNr;
        return $this;
    }

    public function getLocaleId(): int
    {
        return $this->localeId;
    }

    public function setLocaleId(int $localeId): self
    {
        $this->localeId = $localeId;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getDescriptionHtml(): ?string
    {
        return $this->descriptionHtml;
    }

    public function setDescriptionHtml(?string $descriptionHtml): self
    {
        $this->descriptionHtml = $descriptionHtml;
        return $this;
    }
}
