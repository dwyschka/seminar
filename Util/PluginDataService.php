<?php

declare(strict_types=1);

namespace FvSeminar\Util;

use FvSeminar\Setup\ConstantsProvider;
use Shopware\Components\Plugin\Configuration\CachedReader;

class PluginDataService
{
    private CachedReader $configReader;

    public function __construct(CachedReader $configReader)
    {
        $this->configReader = $configReader;
    }

    public function getPluginSettingsAsArray(?int $shopId = null): array
    {
        return $this->configReader->getByPluginName(ConstantsProvider::PLUGIN_NAME, $shopId);
    }

    public function getImportLogLifetime(): int
    {
        $aSettings = $this->getPluginSettingsAsArray();

        return (int) $aSettings[ConstantsProvider::CONFIG_IMPORT_LOG_LIFETIME];
    }
}
