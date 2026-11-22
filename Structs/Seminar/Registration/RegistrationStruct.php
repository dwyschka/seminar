<?php

declare(strict_types=1);

namespace FvSeminar\Structs\Seminar\Registration;

use DateTimeInterface;
use ArrayAccess;
use JsonSerializable;

class RegistrationStruct implements ArrayAccess, JsonSerializable
{
    private string $salutation;
    private string $firstname;
    private string $lastname;
    private string $email;
    private string $birthplace;
    private string $birthday;
    private ?string $phone;

    public function __construct(
        string $salutation,
        string $firstname,
        string $lastname,
        string $email,
        string $birthplace,
        string $birthday,
        ?string $phone
    ) {
        $this->salutation = $salutation;
        $this->firstname = $firstname;
        $this->lastname = $lastname;
        $this->email = $email;
        $this->birthplace = $birthplace;
        $this->birthday = $birthday;
        $this->phone = $phone;
    }

    public function getSalutation(): string
    {
        return $this->salutation;
    }

    public function getFirstname(): string
    {
        return $this->firstname;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getBirthplace(): string
    {
        return $this->birthplace;
    }

    public function getBirthday(): string
    {
        return $this->birthday;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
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

    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
