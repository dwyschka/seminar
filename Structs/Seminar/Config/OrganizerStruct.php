<?php

declare(strict_types=1);

namespace FvSeminar\Structs\Seminar\Config;

use ArrayAccess;

class OrganizerStruct implements ArrayAccess
{
    private int $olAddressNr;
    private string $name;
    private string $street;
    private string $zipcode;
    private string $city;
    private string $countryIso;
    private string $countryName;

    public function __construct(
        int $olAddressNr,
        string $name,
        string $street,
        string $zipcode,
        string $city,
        string $countryIso,
        string $countryName
    ) {
        $this->olAddressNr = $olAddressNr;
        $this->name = $name;
        $this->street = $street;
        $this->zipcode = $zipcode;
        $this->city = $city;
        $this->countryIso = $countryIso;
        $this->countryName = $countryName;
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
