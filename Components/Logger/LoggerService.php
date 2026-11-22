<?php

declare(strict_types=1);

namespace FvSeminar\Components\Logger;

use Shopware\Components\Logger;

class LoggerService implements LoggerServiceInterface
{
    private const MESSAGE_PREFIX = 'FvSeminar: ';
    private Logger $logger;

    public function __construct(Logger $baseLogger)
    {
        $this->logger = $baseLogger;
    }

    public function debug(string $message, array $context = []): void
    {
        $this->logger->debug($this->createFinalMessage($message), $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->logger->warning($this->createFinalMessage($message), $context);
    }

    public function notify(string $message, array $context = []): void
    {
        $this->logger->notice($this->createFinalMessage($message), $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->logger->error($this->createFinalMessage($message), $context);
    }

    private function createFinalMessage(string $message): string
    {
        return self::MESSAGE_PREFIX . $message;
    }
}
