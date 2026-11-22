<?php

declare(strict_types=1);

namespace FvSeminar\Structs\Seminar\Config;

use Doctrine\Common\Collections\Collection;
use ArrayAccess;

class SeminarConfigStruct implements ArrayAccess
{
    public const EXTENSION_NAME = 'fvSeminarConfig';

    private string $productOrderNumber;
    private Collection $seminars;
    private Collection $organizers;

    public function __construct(string $productOrderNumber, Collection $seminars, Collection $organizers)
    {
        $this->productOrderNumber = $productOrderNumber;
        $this->seminars = $seminars;
        $this->organizers = $organizers;
    }

    public function getProductOrderNumber(): string
    {
        return $this->productOrderNumber;
    }

    public function getSeminars(): Collection
    {
        return $this->seminars;
    }

    public function getOrganizers(): Collection
    {
        return $this->organizers;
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
