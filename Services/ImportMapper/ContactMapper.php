<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

class ContactMapper extends Mapper implements MapperInterface
{
    public function map(array $params): array
    {
        return [
            'olClientNr'    => (int) $params['Mandant'],
            'olContactNr'   => (int) $params['Nummer'],
            'olAddressNr'   => (int) $params['Adresse'],
            'firstname'     => (string) $params['Vorname'],
            'lastname'      => (string) $params['Nachname'],
            'salutation'    => $this->formatSalutation(trim(strtolower((string) ($params['Anrede'])))),
            'phone'         => (string) $params['Telefon'],
            'mobile'        => (string) $params['Mobilfunk'],
            'email'         => (string) $params['EMail'],
            'contactPerson' => (bool) $params['ASP'],
            'instructor'    => (bool) $params['Dozent'],
            'picture'       => isset($params['Bild']) ? (string) $params['Bild'] : null,
            'referenz1'     => isset($params['Referenz1']) ? (string) $params['Referenz1'] : null,
        ];
    }

    private function formatSalutation(string $salutation): string
    {
        return match ($salutation) {
            'herr' => 'mr',
            'frau' => 'ms',
            default => 'not_defined',
        };
    }
}
