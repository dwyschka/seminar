<?php

declare(strict_types=1);

namespace FvSeminar\Structs\Seminar\Accommodation;

use Doctrine\Common\Collections\ArrayCollection;

class AccommodationCollection extends ArrayCollection
{
    public function filterByNumber(int $accommodationNr): ?AccommodationStruct
    {
        $accommodation = $this->filter(
            function (AccommodationStruct $accommodation) use ($accommodationNr) {
                return $accommodation->getOlAddressNr() === $accommodationNr;
            }
        )->first();

        return ($accommodation instanceof AccommodationStruct) ? $accommodation : null;
    }
}
