<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

class SeminarContactMapper extends Mapper implements MapperInterface
{
    public function map(array $params): array
    {
        return [
            'olClientNr'    => (int) $params['Mandant'],
            'olSeminarNr'   => (int) $params['SeminarID'],
            'olContactNr'   => (string) $params['ASPNummer'],
            'type'          => (int) $params['ASPTyp'],
        ];
    }
}
