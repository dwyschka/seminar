<?php

declare(strict_types=1);

namespace FvSeminar\Services\ImportMapper;

use FvSeminar\Util\PluginDataService;

abstract class Mapper implements MapperInterface
{
    abstract public function map(array $params): array;

    public function getLocaleIdByLanguage(string $lang): int
    {
        $langKey = strtoupper(trim($lang));
        $aPluginSettings = Shopware()->Container()->get(PluginDataService::class)->getPluginSettingsAsArray();

        $languageMapping = json_decode($aPluginSettings['fv_seminar_csv_import_language_mapping'], true);
        $languageMappingFallback = (int) $aPluginSettings['fv_seminar_csv_import_language_mapping_fallback'];
        if ($languageMappingFallback <= 0) {
            $languageMappingFallback = 1;
        }

        if (empty($languageMapping)) {
            return $languageMappingFallback;
        }

        $languageMapping = array_flip($languageMapping);

        if (!isset($languageMapping[$langKey])) {
            return $languageMappingFallback;
        }

        return $languageMapping[$langKey];
    }
}
