<?php

declare(strict_types=1);

namespace FvSeminar\Models\Contact;

use Shopware\Components\Model\ModelEntity;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Table(name="fv_seminar_contact")
 * @ORM\Entity()
 */
class Contact extends ModelEntity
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
     * @ORM\Column(name="ol_contact_nr", type="integer", nullable=false)
     */
    private int $olContactNr;

    /**
     * @ORM\Column(name="ol_address_nr", type="integer", nullable=false)
     */
    private int $olAddressNr;

    /**
     * @ORM\Column(name="salutation", type="string", length=30, nullable=false)
     */
    private string $salutation = 'not_defined';

    /**
     * @ORM\Column(name="firstname", type="string", length=100, nullable=true)
     */
    private ?string $firstname;

    /**
     * @ORM\Column(name="lastname", type="string", length=100, nullable=true)
     */
    private ?string $lastname;

    /**
     * @ORM\Column(name="phone", type="string", length=50, nullable=true)
     */
    private ?string $phone;

    /**
     * @ORM\Column(name="mobile", type="string", length=50, nullable=true)
     */
    private ?string $mobile;

    /**
     * @ORM\Column(name="email", type="string", length=100, nullable=true)
     */
    private ?string $email;

    /**
     * @ORM\Column(name="contact_person", type="boolean", nullable=false)
     */
    private bool $contactPerson = false;

    /**
     * @ORM\Column(name="instructor", type="boolean", nullable=false)
     */
    private bool $instructor = false;

    /**
     * @ORM\Column(name="picture", type="string", length=255, nullable=true)
     */
    private ?string $picture;

    /**
     * @ORM\Column(name="referenz1", type="string", length=255, nullable=true)
     */
    private ?string $referenz1;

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

    /**
     * @return int
     */
    public function getOlContactNr(): int
    {
        return $this->olContactNr;
    }

    public function setOlContactNr(int $olContactNr): self
    {
        $this->olContactNr = $olContactNr;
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

    public function getSalutation(): string
    {
        return $this->salutation;
    }

    public function setSalutation(string $salutation): self
    {
        $this->salutation = $salutation;
        return $this;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(?string $firstname): self
    {
        $this->firstname = $firstname;
        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(?string $lastname): self
    {
        $this->lastname = $lastname;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;
        return $this;
    }

    public function getMobile(): ?string
    {
        return $this->mobile;
    }

    public function setMobile(?string $mobile): self
    {
        $this->mobile = $mobile;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function isContactPerson(): bool
    {
        return $this->contactPerson;
    }

    public function setContactPerson(bool $contactPerson): self
    {
        $this->contactPerson = $contactPerson;
        return $this;
    }

    public function isInstructor(): bool
    {
        return $this->instructor;
    }

    public function setInstructor(bool $instructor): self
    {
        $this->instructor = $instructor;
        return $this;
    }

    public function getPicture(): ?string
    {
        return $this->picture;
    }

    public function setPicture(?string $picture): self
    {
        $this->picture = $picture;
        return $this;
    }

    public function getReferenz1(): ?string
    {
        return $this->referenz1;
    }

    public function setReferenz1(?string $referenz1): self
    {
        $this->referenz1 = $referenz1;
        return $this;
    }
}
