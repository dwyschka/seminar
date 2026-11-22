<?php

declare(strict_types=1);

use FvSeminar\Components\LockHandler\LockHandler;
use FvSeminar\Components\Utils\Cli;
use FvSeminar\Setup\ConstantsProvider;
use Shopware\Components\Plugin\Configuration\CachedReader;
use FvSeminar\Repository\Seminar\SeminarRepository;
use FvSeminar\Models\Seminar\Seminar;

// @codingStandardsIgnoreLine
class Shopware_Controllers_Api_FvSeminarUpdateDate extends Enlight_Controller_Action
{
    private Enlight_Plugin_PluginManager $pluginManager;
    private CachedReader $configReader;

    public function preDispatch(): void
    {
        parent::preDispatch();

        $this->pluginManager = $this->container->get('plugin_manager');
        $this->configReader = $this->container->get(CachedReader::class);
    }

    public function indexAction(): void
    {
        $this->pluginManager->Controller()->ViewRenderer()->setNoRender();
        $aPluginConfig = $this->configReader->getByPluginName(ConstantsProvider::PLUGIN_NAME);

        /** @var Enlight_Controller_Request_Request $request */
        $request = $this->Request();

        
        $cliPath = Cli::getPhpBinaryPath($aPluginConfig['fv_seminar_php_cli_path']);

        $command = $cliPath
            . ' -d memory_limit=2048M'
            . ' bin/console fvseminar:update:date';

        exec($command);
        echo 'Seminar update date started';

        exit;
    }
}
