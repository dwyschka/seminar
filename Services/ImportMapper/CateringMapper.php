<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

class CateringMapper extends Mapper implements MapperInterface
{
    public function map(array $params): array
    {
        return [
            'olCateringNr'  => (int) $params['ID'],
            'olClientNr'    => (int) $params['Mandant'],
            'olSeminarNr'   => (int) $params['SeminarID'],
            'articleNumber' => (string) $params['Artikelnummer'],
        ];
    }
}
