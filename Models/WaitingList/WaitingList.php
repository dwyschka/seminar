<?php

declare(strict_types=1);

namespace FvSeminar\Models\WaitingList;

use FvSeminar\Models\Seminar\Seminar;
use Shopware\Components\Model\ModelEntity;
use Doctrine\ORM\Mapping as ORM;
use DateTime;
use DateTimeInterface;

/**
 * @ORM\Table(name="fv_seminar_waiting_list")
 * @ORM\Entity(repositoryClass="FvSeminar\Repository\WaitingList\WaitingListRepository")
 */
class WaitingList extends ModelEntity
{
    /**
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private int $id;

    /**
     * @ORM\Column(name="shop_id", type="integer", nullable=false)
     */
    private int $shopId;

    /**
     * @ORM\Column(name="salutation", type="string", nullable=true)
     */
    private ?string $salutation;

    /**
     * @ORM\Column(name="first_name", type="string", nullable=true)
     */
    private ?string $firstName;

    /**
     * @ORM\Column(name="last_name", type="string", nullable=false)
     */
    private string $lastName;

    /**
     * @ORM\Column(name="email", type="string", nullable=false)
     */
    private string $email;

    /**
     * @ORM\Column(name="phone", type="string", nullable=true)
     */
    private ?string $phone;

    /**
     * @ORM\Column(name="birthplace", type="string", nullable=true)
     */
    private ?string $birthplace;

    /**
     * @ORM\Column(name="birthday", type="date", nullable=true)
     */
    private ?DateTimeInterface $birthday;

    /**
     * @ORM\ManyToOne(targetEntity="FvSeminar\Models\Seminar\Seminar")
     * @ORM\JoinColumn(name="seminar_id", referencedColumnName="id")
     */
    private Seminar $seminar;

    /**
     * @ORM\Column(name="seminar_description", type="text", nullable=true)
     */
    private ?string $seminarDescription;

    /**
     * JSON-Snapshot der Veranstaltung zum Zeitpunkt der Wartelisten-Anmeldung (nur Monitoring).
     *
     * @ORM\Column(name="snapshot", type="json_array", nullable=true)
     */
    private ?array $snapshot = null;

    /**
     * @ORM\Column(name="contacted", type="boolean")
     */
    private bool $contacted = false;

    /**
     * @ORM\Column(name="created_at", type="datetime", nullable=true)
     */
    private ?DateTimeInterface $createdAt = null;

    public function __construct()
    {
        $this->createdAt = new DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getSeminarId(): int
    {
        return $this->seminarId;
    }

    public function setSeminarId(int $seminarId): self
    {
        $this->seminarId = $seminarId;
        return $this;
    }
    
    public function getShopId(): int
    {
        return $this->shopId;
    }

    public function setShopId(int $shopId): self
    {
        $this->shopId = $shopId;
        return $this;
    }

    public function getSalutation(): ?string
    {
        return $this->salutation;
    }

    public function setSalutation(?string $salutation): self
    {
        $this->salutation = $salutation;
        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): self
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): self
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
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

    public function getBirthplace(): ?string
    {
        return $this->birthplace;
    }

    public function setBirthplace(?string $birthplace): self
    {
        $this->birthplace = $birthplace;
        return $this;
    }

    public function getBirthday(): ?DateTimeInterface
    {
        return $this->birthday;
    }

    public function setBirthday(?DateTimeInterface $birthday): self
    {
        $this->birthday = $birthday;
        return $this;
    }

    public function getSeminar(): Seminar
    {
        return $this->seminar;
    }

    public function setSeminar(Seminar $seminar): self
    {
        $this->seminar = $seminar;
        return $this;
    }

    public function getSeminarDescription(): ?string
    {
        return $this->seminarDescription;
    }

    public function setSeminarDescription(?string $seminarDescription): self
    {
        $this->seminarDescription = $seminarDescription;
        return $this;
    }

    public function getSnapshot(): ?array
    {
        return $this->snapshot;
    }

    public function setSnapshot(?array $snapshot): self
    {
        $this->snapshot = $snapshot;
        return $this;
    }

    public function isContacted(): bool
    {
        return $this->contacted;
    }

    public function setContacted(bool $contacted): self
    {
        $this->contacted = $contacted;
        return $this;
    }

    public function getCreatedAt(): ?DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }
}
