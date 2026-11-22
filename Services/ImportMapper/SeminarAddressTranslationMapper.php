<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

class SeminarAddressTranslationMapper extends Mapper implements MapperInterface
{
    public function map(array $params): array
    {
        return [
            'olSeminarAddressNr'    => (int) $params['ID'],
            'localeId'              => $this->getLocaleIdByLanguage((string) $params['Sprache']),
            'description'           => (string) $params['Text'],
            'descriptionHtml'       => null
        ];
    }
}
