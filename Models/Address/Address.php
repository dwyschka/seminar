<?php

declare(strict_types=1);

namespace FvSeminar\Models\Address;

use Doctrine\ORM\Mapping as ORM;
use Shopware\Components\Model\ModelEntity;
use Shopware\Models\Country\Country;

/**
 * @ORM\Table(name="fv_seminar_address")
 * @ORM\Entity()
 */
class Address extends ModelEntity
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
     * @ORM\Column(name="ol_address_nr", type="integer", nullable=false)
     */
    private int $olAddressNr;

    /**
     * @ORM\Column(name="name", type="string", length=255, nullable=true)
     */
    private ?string $name;

    /**
     * @ORM\Column(name="name_additional", type="string", length=255, nullable=true)
     */
    private ?string $nameAdditional;

    /**
     * @ORM\Column(name="delivery_additional", type="string", length=255, nullable=true)
     */
    private ?string $deliveryAdditional;

    /**
     * @ORM\Column(name="delivery_street", type="string", length=255, nullable=true)
     */
    private ?string $deliveryStreet;

    /**
     * @ORM\Column(name="delivery_zipcode", type="string", length=50, nullable=true)
     */
    private ?string $deliveryZipcode;

    /**
     * @ORM\Column(name="delivery_city", type="string", length=100, nullable=true)
     */
    private ?string $deliveryCity;

    /**
     * @ORM\ManyToOne(targetEntity="Shopware\Models\Country\Country")
     * @ORM\JoinColumn(name="delivery_country_id", referencedColumnName="id", nullable=true)
     */
    private ?Country $deliveryCountry;

    /**
     * @ORM\Column(name="organizer", type="boolean", nullable=false)
     */
    private bool $organizer = false;

    /**
     * @ORM\Column(name="venue", type="boolean", nullable=false)
     */
    private bool $venue = false;

    /**
     * @ORM\Column(name="accommodation", type="boolean", nullable=false)
     */
    private bool $accommodation = false;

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

    public function getOlAddressNr(): int
    {
        return $this->olAddressNr;
    }

    public function setOlAddressNr(int $olAddressNr): self
    {
        $this->olAddressNr = $olAddressNr;
        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getNameAdditional(): ?string
    {
        return $this->nameAdditional;
    }

    public function setNameAdditional(?string $nameAdditional): self
    {
        $this->nameAdditional = $nameAdditional;
        return $this;
    }

    public function getDeliveryAdditional(): ?string
    {
        return $this->deliveryAdditional;
    }

    public function setDeliveryAdditional(?string $deliveryAdditional): self
    {
        $this->deliveryAdditional = $deliveryAdditional;
        return $this;
    }

    public function getDeliveryStreet(): ?string
    {
        return $this->deliveryStreet;
    }

    public function setDeliveryStreet(?string $deliveryStreet): self
    {
        $this->deliveryStreet = $deliveryStreet;
        return $this;
    }

    public function getDeliveryZipcode(): ?string
    {
        return $this->deliveryZipcode;
    }

    public function setDeliveryZipcode(?string $deliveryZipcode): self
    {
        $this->deliveryZipcode = $deliveryZipcode;
        return $this;
    }

    public function getDeliveryCity(): ?string
    {
        return $this->deliveryCity;
    }

    public function setDeliveryCity(?string $deliveryCity): self
    {
        $this->deliveryCity = $deliveryCity;
        return $this;
    }

    public function getDeliveryCountry(): ?Country
    {
        return $this->deliveryCountry;
    }

    public function setDeliveryCountry(?Country $deliveryCountry): self
    {
        $this->deliveryCountry = $deliveryCountry;
        return $this;
    }

    public function isOrganizer(): bool
    {
        return $this->organizer;
    }

    public function setOrganizer(bool $organizer): self
    {
        $this->organizer = $organizer;
        return $this;
    }

    public function isVenue(): bool
    {
        return $this->venue;
    }

    public function setVenue(bool $venue): self
    {
        $this->venue = $venue;
        return $this;
    }

    public function isAccommodation(): bool
    {
        return $this->accommodation;
    }

    public function setAccommodation(bool $accommodation): self
    {
        $this->accommodation = $accommodation;
        return $this;
    }
}
