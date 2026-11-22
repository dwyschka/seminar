<?php

declare(strict_types=1);

namespace FvSeminar\Structs\Seminar\Catering;

use ArrayAccess;
use Shopware\Bundle\StoreFrontBundle\Struct\ListProduct;
use Shopware\Bundle\StoreFrontBundle\Struct\Media;

class CateringStruct implements ArrayAccess
{
    private int $olCateringNr;
    private ?string $description;
    private ?string $descriptionHtml;
    private ?ListProduct $product;
    private ?float $price;
    private ?Media $cover;

    public function __construct(
        int $olCateringNr,
        ?string $description = null,
        ?string $descriptionHtml = null,
        ?ListProduct $product = null,
        ?float $price = null,
        ?Media $cover = null
    ) {
        $this->olCateringNr = $olCateringNr;
        $this->description = $description;
        $this->descriptionHtml = $descriptionHtml;
        $this->product = $product;
        $this->price = $price;
        $this->cover = $cover;
    }

    public function getOlCateringNr(): int
    {
        return $this->olCateringNr;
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
