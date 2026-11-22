<?php

declare(strict_types=1);

namespace FvSeminar\Services\DataImport;

interface ImportServiceInterface
{
    public function processImport(?int $shopId = null): string;

    public function getImportType(): string;
}
