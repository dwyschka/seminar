<?php

declare(strict_types=1);

namespace FvSeminar\Components\Logger;

interface LoggerServiceInterface
{
    public function debug(string $message, array $context = []): void;

    public function notify(string $message, array $context = []): void;

    public function warning(string $message, array $context = []): void;

    public function error(string $message, array $context = []): void;
}
