<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

interface MapperInterface
{
    public function map(array $params): array;
}
