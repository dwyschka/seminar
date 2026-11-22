<?php

declare(strict_types=1);

namespace FvSeminar\Components\Register;

use Enlight_Components_Session_Namespace;

class RegisterSessionProvider
{
    private const STORAGE_KEY = 'fvSeminarRegister';
    private Enlight_Components_Session_Namespace $session;

    public function __construct(Enlight_Components_Session_Namespace $session)
    {
        $this->session = $session;
    }

    public function saveValue(string $key, mixed $value): void
    {
        $storage = $this->createStorage();
        $storage[$key] = $value;
        $this->setStorage($storage);
    }

    public function getValue(string $key): ?string
    {
        if (!$this->hasValue($key)) {
            return null;
        }

        $storage = $this->getStorage();
        if (!isset($storage[$key])) {
            return null;
        }

        return $storage[$key];
    }

    public function removeStorage(): void
    {
        if (!$this->hasStorage()) {
            return;
        }
        $this->setStorage([]);
    }

    private function removeValue(string $key): void
    {
        if (!$this->hasValue($key)) {
            return;
        }

        $storage = $this->getStorage();
        unset($storage[$key]);
        $this->setStorage($storage);
    }

    private function hasValue(string $key): bool
    {
        if (!$this->hasStorage()) {
            return false;
        }
        $storage = $this->getStorage();

        if (!isset($storage[$key])) {
            return false;
        }

        return true;
    }
    private function createStorage(): array
    {
        return $this->hasStorage() ? $this->getStorage() : [];
    }

    private function hasStorage(): bool
    {
        return $this->session->has(self::STORAGE_KEY);
    }

    public function getStorage(): array
    {
        return (array) $this->session->get(self::STORAGE_KEY);
    }

    private function setStorage(array $storage): void
    {
        $this->session->set(self::STORAGE_KEY, $storage);
    }
}
