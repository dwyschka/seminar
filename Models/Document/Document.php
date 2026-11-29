<?php

declare(strict_types=1);

namespace FvSeminar\Models\Document;

use Shopware\Components\Model\ModelEntity;
use Doctrine\ORM\Mapping as ORM;
use DateTime;
use DateTimeInterface;

/**
 * Index aller im Kunden-Dokumenten-Ordner indizierten Dokumente.
 * Dient als Grundlage fuer den Mailversand, wenn ein neues Dokument fuer
 * einen Kunden generiert wurde.
 *
 * @ORM\Table(name="fv_seminar_document", indexes={
 *     @ORM\Index(name="idx_document_file_name", columns={"file_name"}),
 *     @ORM\Index(name="idx_document_customer_number", columns={"customer_number"}),
 *     @ORM\Index(name="idx_document_mail_sent", columns={"mail_sent"}),
 *     @ORM\Index(name="idx_document_mail_status", columns={"mail_status"})
 * })
 * @ORM\Entity(repositoryClass="FvSeminar\Repository\Document\DocumentRepository")
 */
class Document extends ModelEntity
{
    public const MAIL_STATUS_PENDING = 'pending';
    public const MAIL_STATUS_SENT = 'sent';
    public const MAIL_STATUS_FAILED = 'failed';
    public const MAIL_STATUS_BLOCKED = 'blocked';

    /**
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private int $id;

    /**
     * @ORM\Column(name="shop_id", type="integer", nullable=false)
     */
    private int $shopId = 1;

    /**
     * Kundennummer aus dem Dateinamen (s_user.customernumber).
     *
     * @ORM\Column(name="customer_number", type="string", length=255, nullable=false)
     */
    private string $customerNumber;

    /**
     * Seminar-Nr. aus dem Dateinamen, falls enthalten (optional).
     *
     * @ORM\Column(name="seminar_nr", type="integer", nullable=true)
     */
    private ?int $seminarNr = null;

    /**
     * Aus dem Dateinamen abgeleiteter Dokumenttyp (restliche Namensbestandteile).
     *
     * @ORM\Column(name="document_type", type="string", length=255, nullable=true)
     */
    private ?string $documentType;

    /**
     * @ORM\Column(name="file_name", type="string", length=255, nullable=false)
     */
    private string $fileName;

    /**
     * Absoluter Pfad der Datei im Dokumenten-Ordner.
     *
     * @ORM\Column(name="file_path", type="string", length=500, nullable=false)
     */
    private string $filePath;

    /**
     * @ORM\Column(name="file_size", type="integer", nullable=true)
     */
    private ?int $fileSize = null;

    /**
     * SHA-256 der Datei beim Indizieren (Erkennung geaenderter/geloeschter Dateien).
     *
     * @ORM\Column(name="file_sha256", type="string", length=64, nullable=true)
     */
    private ?string $fileSha256 = null;

    /**
     * @ORM\Column(name="indexed_at", type="datetime", nullable=false)
     */
    private DateTimeInterface $indexedAt;

    /**
     * @ORM\Column(name="mail_sent", type="boolean", nullable=false)
     */
    private bool $mailSent = false;

    /**
     * Aktueller Mail-Status: pending | sent | failed | blocked.
     *
     * @ORM\Column(name="mail_status", type="string", length=20, nullable=false, options={"default": Document::MAIL_STATUS_PENDING})
     */
    private string $mailStatus = self::MAIL_STATUS_PENDING;

    /**
     * @ORM\Column(name="mail_sent_at", type="datetime", nullable=true)
     */
    private ?DateTimeInterface $mailSentAt = null;

    /**
     * Anzahl fehlgeschlagener Versandversuche.
     *
     * @ORM\Column(name="mail_attempts", type="integer", nullable=false)
     */
    private int $mailAttempts = 0;

    /**
     * Fehlermeldung des letzten fehlgeschlagenen Versandversuchs.
     *
     * @ORM\Column(name="mail_error", type="text", nullable=true)
     */
    private ?string $mailError = null;

    public function __construct()
    {
        $this->indexedAt = new DateTime();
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

    public function getShopId(): int
    {
        return $this->shopId;
    }

    public function setShopId(int $shopId): self
    {
        $this->shopId = $shopId;
        return $this;
    }

    public function getCustomerNumber(): string
    {
        return $this->customerNumber;
    }

    public function setCustomerNumber(string $customerNumber): self
    {
        $this->customerNumber = $customerNumber;
        return $this;
    }

    public function getSeminarNr(): ?int
    {
        return $this->seminarNr;
    }

    public function setSeminarNr(?int $seminarNr): self
    {
        $this->seminarNr = $seminarNr;
        return $this;
    }

    public function getDocumentType(): ?string
    {
        return $this->documentType;
    }

    public function setDocumentType(?string $documentType): self
    {
        $this->documentType = $documentType;
        return $this;
    }

    public function getFileName(): string
    {
        return $this->fileName;
    }

    public function setFileName(string $fileName): self
    {
        $this->fileName = $fileName;
        return $this;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }

    public function setFilePath(string $filePath): self
    {
        $this->filePath = $filePath;
        return $this;
    }

    public function getFileSize(): ?int
    {
        return $this->fileSize;
    }

    public function setFileSize(?int $fileSize): self
    {
        $this->fileSize = $fileSize;
        return $this;
    }

    public function getFileSha256(): ?string
    {
        return $this->fileSha256;
    }

    public function setFileSha256(?string $fileSha256): self
    {
        $this->fileSha256 = $fileSha256;
        return $this;
    }

    public function getIndexedAt(): DateTimeInterface
    {
        return $this->indexedAt;
    }

    public function setIndexedAt(DateTimeInterface $indexedAt): self
    {
        $this->indexedAt = $indexedAt;
        return $this;
    }

    public function isMailSent(): bool
    {
        return $this->mailSent;
    }

    public function setMailSent(bool $mailSent): self
    {
        $this->mailSent = $mailSent;
        return $this;
    }

    public function getMailSentAt(): ?DateTimeInterface
    {
        return $this->mailSentAt;
    }

    public function setMailSentAt(?DateTimeInterface $mailSentAt): self
    {
        $this->mailSentAt = $mailSentAt;
        return $this;
    }

    public function getMailStatus(): string
    {
        return $this->mailStatus;
    }

    public function setMailStatus(string $mailStatus): self
    {
        $this->mailStatus = $mailStatus;
        return $this;
    }

    public function getMailAttempts(): int
    {
        return $this->mailAttempts;
    }

    public function setMailAttempts(int $mailAttempts): self
    {
        $this->mailAttempts = $mailAttempts;
        return $this;
    }

    public function getMailError(): ?string
    {
        return $this->mailError;
    }

    public function setMailError(?string $mailError): self
    {
        $this->mailError = $mailError;
        return $this;
    }
}
