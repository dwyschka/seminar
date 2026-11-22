<?php

declare(strict_types=1);

namespace FvSeminar\Structs\Seminar\Accommodation;

use ArrayAccess;
use Shopware\Bundle\StoreFrontBundle\Struct\ListProduct;
use Shopware\Bundle\StoreFrontBundle\Struct\Media;

class AccommodationStruct implements ArrayAccess
{
    private int $olAddressNr;
    private string $name;
    private string $street;
    private string $zipcode;
    private string $city;
    private string $countryIso;
    private string $countryName;
    private ?string $description;
    private ?string $descriptionHtml;
    private ?ListProduct $product;
    private ?float $price;
    private ?Media $cover;

    public function __construct(
        int $olAddressNr,
        string $name,
        string $street,
        string $zipcode,
        string $city,
        string $countryIso,
        string $countryName,
        ?string $description = null,
        ?string $descriptionHtml = null,
        ?ListProduct $product = null,
        ?float $price = null,
        ?Media $cover = null
    ) {
        $this->olAddressNr = $olAddressNr;
        $this->name = $name;
        $this->street = $street;
        $this->zipcode = $zipcode;
        $this->city = $city;
        $this->countryIso = $countryIso;
        $this->countryName = $countryName;
        $this->description = $description;
        $this->descriptionHtml = $descriptionHtml;
        $this->product = $product;
        $this->price = $price;
        $this->cover = $cover;
    }

    public function getOlAddressNr(): int
    {
        return $this->olAddressNr;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getStreet(): string
    {
        return $this->street;
    }

    public function getZipcode(): string
    {
        return $this->zipcode;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    public function getCountryIso(): string
    {
        return $this->countryIso;
    }

    public function getCountryName(): string
    {
        return $this->countryName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDescriptionHtml(): ?string
    {
        return $this->descriptionHtml;
    }

    public function getProduct(): ?ListProduct
    {
        return $this->product;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function getCover(): ?Media
    {
        return $this->cover;
    }

    public function getCoverFullPath(): ?string
    {
        if (!$this->cover) {
            return null;
        }

        $shop = Shopware()->Shop();
        $protocol = $shop->getSecure() ? 'https' : 'http';

        return $protocol . '://' . $shop->getHost() . $shop->getBasePath() . '/' . $this->cover->getPath();
    }

    public function offsetGet($offset): mixed
    {
        return $this->$offset;
    }
    public function offsetSet($offset, $value): void
    {
        $this->$offset = $value;
    }

    public function offsetUnset($offset): void
    {
        unset($this->$offset);
    }

    public function offsetExists($offset): bool
    {
        return property_exists($this, $offset);
    }
}
