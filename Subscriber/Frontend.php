<?php

declare(strict_types=1);

namespace FvSeminar\Subscriber;

use Enlight\Event\SubscriberInterface;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Util\PluginDataService;
use Enlight_Controller_ActionEventArgs;

class Frontend implements SubscriberInterface
{
    private PluginDataService $pluginDataService;

    public function __construct(PluginDataService $pluginDataService)
    {
        $this->pluginDataService = $pluginDataService;
    }

    public static function getSubscribedEvents(): array
    {
        return array(
            'Enlight_Controller_Action_PostDispatchSecure_Frontend' => 'addPluginSettings',
            'Enlight_Controller_Action_PostDispatchSecure_Widgets' => 'addPluginSettings',
            'Enlight_Controller_Action_PostDispatchSecure_Frontend_Account' => 'redirectToSeminarOverview',
            'Enlight_Controller_Action_PostDispatchSecure_Frontend_FvSeminarAccount' => 'redirectToOrdersOverview',
        );
    }

    public function redirectToOrdersOverview(Enlight_Controller_ActionEventArgs $args): void
    {
        $controller = $args->getSubject();
        $actionName = strtolower($args->getRequest()->getActionName());

        $pluginSettings = $this->pluginDataService->getPluginSettingsAsArray(Shopware()->Shop()->getId());
        if (!$pluginSettings[ConstantsProvider::CONFIG_PLUGIN_ACTIVE] && $actionName === 'seminars') {
            $controller->redirect(['controller' => 'Account', 'action' => 'orders']);
        }
    }

    public function redirectToSeminarOverview(Enlight_Controller_ActionEventArgs $args): void
    {
        $pluginSettings = $this->pluginDataService->getPluginSettingsAsArray(Shopware()->Shop()->getId());
        if (!$pluginSettings[ConstantsProvider::CONFIG_PLUGIN_ACTIVE]) {
            return;
        }

        $controller = $args->getSubject();
        $actionName = strtolower($args->getRequest()->getActionName());
        if ($actionName === 'orders') {
            $controller->redirect(['controller' => 'FvSeminarAccount', 'action' => 'seminars']);
        }
    }

    public function addPluginSettings(Enlight_Controller_ActionEventArgs $args): void
    {
        $view = $args->getSubject()->View();

        $view->assign(
            'fvSeminarSettings',
            $this->pluginDataService->getPluginSettingsAsArray(Shopware()->Shop()->getId())
        );
    }
}
