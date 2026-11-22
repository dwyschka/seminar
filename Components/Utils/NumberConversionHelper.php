<?php

declare(strict_types=1);

namespace FvSeminar\Components\Utils;

class NumberConversionHelper
{
    public static function convertToEnglishNumber(mixed $number): float
    {
        return floatval(
            str_replace(
                ',',
                '.',
                str_replace('.', '', $number)
            )
        );
    }
}
