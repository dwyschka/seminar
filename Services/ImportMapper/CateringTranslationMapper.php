<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

class CateringTranslationMapper extends Mapper implements MapperInterface
{
    public function map(array $params): array
    {
        return [
            'olCateringNr'      => (int) $params['ID'],
            'localeId'          => $this->getLocaleIdByLanguage((string) $params['Sprache']),
            'description'       => (string) $params['Text'],
            'descriptionHtml'   => null,
        ];
    }
}
