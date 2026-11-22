<?php

declare(strict_types=1);

namespace FvSeminar\Structs\Seminar\Catering;

use Doctrine\Common\Collections\ArrayCollection;

class CateringCollection extends ArrayCollection
{
    public function filterByNumber(int $cateringNr): ?CateringStruct
    {
        $catering = $this->filter(
            function (CateringStruct $catering) use ($cateringNr) {
                return $catering->getOlCateringNr() === $cateringNr;
            }
        )->first();

        return ($catering instanceof CateringStruct) ? $catering : null;
    }
}
