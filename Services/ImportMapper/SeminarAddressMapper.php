<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

class SeminarAddressMapper extends Mapper implements MapperInterface
{
    public function map(array $params): array
    {
        return [
            'olSeminarAddressNr'    => (int) $params['ID'],
            'olClientNr'            => (int) $params['Mandant'],
            'olSeminarNr'           => (int) $params['SeminarID'],
            'olAddressNr'           => (int) $params['Adresse'],
            'articleNumber'         => (string) $params['Artikelnummer'],
        ];
    }
}
