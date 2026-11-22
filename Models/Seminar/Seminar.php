<?php

declare(strict_types=1);

namespace FvSeminar\Models\Seminar;

use Shopware\Components\Model\ModelEntity;
use Doctrine\ORM\Mapping as ORM;
use DateTimeInterface;

/**
 * @ORM\Table(name="fv_seminar")
 * @ORM\Entity(repositoryClass="FvSeminar\Repository\Seminar\SeminarRepository")
 */
class Seminar extends ModelEntity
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
     * @ORM\Column(name="ol_client_nr", type="integer", nullable=false)
     */
    private int $olClientNr;

    /**
     * @ORM\Column(name="article_number", type="string", nullable=true)
     */
    private ?string $articleNumber;

    /**
     * @ORM\Column(name="ol_organizer_address_nr", type="integer", nullable=false)
     */
    private int $olOrganizerAddressNr;

    /**
     * @ORM\Column(name="start_date", type="datetime", nullable=true)
     */
    private ?DateTimeInterface $startDate;

    /**
     * @ORM\Column(name="duration_days", type="integer", nullable=true)
     */
    private ?int $durationDays;

    /**
     * @ORM\Column(name="ol_venue_address_nr", type="integer", nullable=false)
     */
    private int $olVenueAddressNr;

    /**
     * @ORM\Column(name="participants_number", type="integer", nullable=true)
     */
    private ?int $participantsNumber;

    /**
     * @ORM\Column(name="exam_article_number", type="string", nullable=true)
     */
    private ?string $examArticleNumber;

    /**
     * @ORM\Column(name="registration_end", type="datetime", nullable=true)
     */
    private ?DateTimeInterface $registrationEnd;

    /**
     * @ORM\Column(name="certificate_id", type="integer", nullable=true)
     */
    private ?int $certificateId;

    /**
     * @ORM\Column(name="price_adjustment", type="float", nullable=true)
     */
    private ?float $priceAdjustment;

    /**
     * @ORM\Column(name="active", type="boolean", nullable=false)
     */
    private bool $active;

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

    public function getOlClientNr(): int
    {
        return $this->olClientNr;
    }

    public function setOlClientNr(int $olClientNr): self
    {
        $this->olClientNr = $olClientNr;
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

    public function getOlOrganizerAddressNr(): int
    {
        return $this->olOrganizerAddressNr;
    }

    public function setOlOrganizerAddressNr(int $olOrganizerAddressNr): self
    {
        $this->olOrganizerAddressNr = $olOrganizerAddressNr;
        return $this;
    }

    public function getStartDate(): ?DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(?DateTimeInterface $startDate): self
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function getDurationDays(): ?int
    {
        return $this->durationDays;
    }

    public function setDurationDays(?int $durationDays): self
    {
        $this->durationDays = $durationDays;
        return $this;
    }

    public function getOlVenueAddressNr(): int
    {
        return $this->olVenueAddressNr;
    }

    public function setOlVenueAddressNr(int $olVenueAddressNr): self
    {
        $this->olVenueAddressNr = $olVenueAddressNr;
        return $this;
    }

    public function getParticipantsNumber(): ?int
    {
        return $this->participantsNumber;
    }

    public function setParticipantsNumber(?int $participantsNumber): self
    {
        $this->participantsNumber = $participantsNumber;
        return $this;
    }

    public function getExamArticleNumber(): ?string
    {
        return $this->examArticleNumber;
    }

    public function setExamArticleNumber(?string $examArticleNumber): self
    {
        $this->examArticleNumber = $examArticleNumber;
        return $this;
    }

    public function getRegistrationEnd(): ?DateTimeInterface
    {
        return $this->registrationEnd;
    }

    public function setRegistrationEnd(?DateTimeInterface $registrationEnd): self
    {
        $this->registrationEnd = $registrationEnd;
        return $this;
    }

    public function getCertificateId(): ?int
    {
        return $this->certificateId;
    }

    public function setCertificateId(?int $certificateId): self
    {
        $this->certificateId = $certificateId;
        return $this;
    }

    public function getPriceAdjustment(): ?float
    {
        return $this->priceAdjustment;
    }

    public function setPriceAdjustment(?float $priceAdjustment): self
    {
        $this->priceAdjustment = $priceAdjustment;
        return $this;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): self
    {
        $this->active = $active;
        return $this;
    }
}
