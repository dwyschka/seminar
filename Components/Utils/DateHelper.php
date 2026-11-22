<?php

declare(strict_types=1);

namespace FvSeminar\Components\Utils;

use DateTime;
use Exception;

class DateHelper
{
    public static function convertToDateTime(?string $time, bool $defaultInFuture = true): DateTime
    {
        if (!$time) {
            if ($defaultInFuture === true) {
                return new DateTime('2099-01-01 00:00:00');
            } else {
                return new DateTime('now');
            }
        }

        try {
            $converted = new DateTime(
                substr($time, 6, 4) . '-' .
                substr($time, 3, 2) . '-' .
                substr($time, 0, 2) .
                ' 00:00:00'
            );
        } catch (Exception $exception) {
            $converted = new DateTime('now');
        }

        return $converted;
    }

    public static function isDateTimeInTheFuture(DateTime $dateTime): bool
    {
        $now = new DateTime();
        $now->setTime(0, 0, 0);

        return $dateTime >= $now;
    }
}
