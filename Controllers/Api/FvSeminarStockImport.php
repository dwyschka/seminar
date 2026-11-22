<?php

declare(strict_types=1);

use FvSeminar\Components\LockHandler\LockHandler;
use FvSeminar\Components\Utils\Cli;
use FvSeminar\Setup\ConstantsProvider;
use Shopware\Components\Plugin\Configuration\CachedReader;

// @codingStandardsIgnoreLine
class Shopware_Controllers_Api_FvSeminarStockImport extends Enlight_Controller_Action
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

        $lock = new LockHandler('fvseminar_stock_import');
        if (!$lock->lock()) {
            http_response_code(503);
            echo 'Seminar stock import is already running.';
            exit;
        }

        $cliPath = Cli::getPhpBinaryPath($aPluginConfig['fv_seminar_php_cli_path']);

        $command = $cliPath
            . ' -d log_level=error -d memory_limit=2048M'
            . ' bin/console fvseminar:stock:import';

        if ($request->has('shopId')) {
            $shopId = $request->getParam('shopId') ?: 1;
            $command .= ' --shopid=' . escapeshellarg((string) $shopId);
        }

        exec($command . '> /dev/null 2>&1 &');
        echo 'Seminar stock import has been started and is still running.';

        exit;
    }
}
