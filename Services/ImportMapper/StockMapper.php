<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

class StockMapper extends Mapper implements MapperInterface
{
    public function map(array $params): array
    {
        return [
            'olSeminarNr'   => (int) $params['SeminarID'],
            'inStock'       => (int) $params['Bestand'],
        ];
    }
}
