<?php

declare(strict_types=1);

namespace FvSeminar\Structs\Seminar\Config;

use DateTimeInterface;
use ArrayAccess;

class SeminarStruct implements ArrayAccess
{
    private int $olSeminarNr;
    private string $orderNumber;
    private DateTimeInterface $startDate;
    private ?int $durationDays;
    private ?int $participantsNumber;

    public function __construct(
        int $olSeminarNr,
        string $orderNumber,
        DateTimeInterface $startDate,
        ?int $durationDays,
        ?int $participantsNumber
    ) {
        $this->olSeminarNr = $olSeminarNr;
        $this->orderNumber = $orderNumber;
        $this->startDate = $startDate;
        $this->durationDays = $durationDays;
        $this->participantsNumber = $participantsNumber;
    }

    public function getOlSeminarNr(): int
    {
        return $this->olSeminarNr;
    }

    public function getOrderNumber(): string
    {
        return $this->orderNumber;
    }

    public function getStartDate(): DateTimeInterface
    {
        return $this->startDate;
    }

    public function getDurationDays(): ?int
    {
        return $this->durationDays;
    }

    public function getParticipantsNumber(): ?int
    {
        return $this->participantsNumber;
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
