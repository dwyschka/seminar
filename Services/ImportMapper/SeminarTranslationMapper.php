<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

class SeminarTranslationMapper extends Mapper implements MapperInterface
{
    public function map(array $params): array
    {
        return [
            'olSeminarNr'       => (int) $params['SeminarID'],
            'olClientNr'        => (int) $params['Mandant'],
            'localeId'          => $this->getLocaleIdByLanguage((string) $params['Sprache']),
            'description'       => (string) $params['Beschreibung'],
            'descriptionHtml'   => (string) $params['BeschreibungHTML'],
        ];
    }
}
