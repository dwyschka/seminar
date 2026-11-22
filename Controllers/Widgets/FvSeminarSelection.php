<?php

declare(strict_types=1);

use FvSeminar\Components\Logger\LoggerService;
use FvSeminar\Services\Seminar\SeminarConfigFinder;
use FvSeminar\Structs\Seminar\Config\SeminarConfigStruct;
use FvSeminar\Services\Seminar\SeminarPriceService;
use FvSeminar\Services\Seminar\SeminarService;
use FvSeminar\Util\PluginDataService;
use FvSeminar\Setup\ConstantsProvider;
use Shopware\Components\Model\ModelManager;

// @codingStandardsIgnoreLine
class Shopware_Controllers_Widgets_FvSeminarSelection extends Enlight_Controller_Action
{
    private SeminarPriceService $seminarPriceService;
    private SeminarConfigFinder $seminarConfigFinder;
    private sArticles $sArticles;
    private LoggerService $loggerService;
    private SeminarService $seminarService;
    private PluginDataService $pluginDataService;
    private ModelManager $modelManager;

    public function preDispatch(): void
    {
        $this->seminarPriceService = $this->container->get(SeminarPriceService::class);
        $this->sArticles = Shopware()->Modules()->Articles();
        $this->seminarConfigFinder = $this->container->get(SeminarConfigFinder::class);
        $this->loggerService = $this->container->get(LoggerService::class);
        $this->seminarService = $this->container->get(SeminarService::class);
        $this->pluginDataService = $this->container->get(PluginDataService::class);
        $this->modelManager = $this->getModelManager();
    }

    /**
     * Renders the login hint on the detail page for guests.
     * Rendered as widget (ESI) so the HTTP cache of the detail page does not mix up login states.
     */
    public function loginHintAction(): void
    {
        // Template zuerst laden - loadTemplate() verwirft vorher zugewiesene Variablen
        $this->View()->loadTemplate('widgets/fv_seminar/login_hint.tpl');

        $this->View()->assign(
            'fvSeminarUserLoggedIn',
            (bool) Shopware()->Modules()->Admin()->sCheckUser()
        );
    }

    public function ajaxOrganizerLoadAction(): void
    {
        $this->Front()->Plugins()->ViewRenderer()->setNoRender();
        $seminarNr = (int) $this->Request()->getParam('seminarNr');
        $orderNumber = $this->Request()->getParam('orderNumber');
        if (null === $orderNumber) {
            return;
        }

        try {
            $seminarConfig = $this->seminarConfigFinder->getConfigByNumber($orderNumber, $seminarNr);
            if (null === $seminarConfig) {
                return;
            }

            $this->View()->assign(SeminarConfigStruct::EXTENSION_NAME, $seminarConfig);
            $this->View()->assign('selectedOrganizerNr', $this->Request()->getParam('selectedOrganizerNr'));
            $template = $this->View()->fetch('widgets/fv_seminar/ajax_organizer_load.tpl');
            $this->Response()->setHeader('Content-type', 'application/json', true);
            $this->Response()->setBody(json_encode($template));
        } catch (Exception $e) {
            $this->View()->assign('errorMessage', $e->getMessage());
            $this->loggerService->error($e->getMessage());
        }
    }

    public function ajaxSeminarLoadAction(): void
    {
        $this->Front()->Plugins()->ViewRenderer()->setNoRender();
        $organizerNr = (int) $this->Request()->getParam('organizerNr');
        $orderNumber = $this->Request()->getParam('orderNumber');
        if (null === $orderNumber) {
            return;
        }

        try {
            $seminarConfig = $this->seminarConfigFinder->getConfigByNumber($orderNumber, 0, $organizerNr);
            if (null === $seminarConfig) {
                return;
            }

            $this->View()->assign(SeminarConfigStruct::EXTENSION_NAME, $seminarConfig);
            $this->View()->assign('selectedSeminarNr', $this->Request()->getParam('selectedSeminarNr'));
            $template = $this->View()->fetch('widgets/fv_seminar/ajax_seminar_load.tpl');
            $this->Response()->setHeader('Content-type', 'application/json', true);
            $this->Response()->setBody(json_encode($template));
        } catch (Exception $e) {
            $this->View()->assign('errorMessage', $e->getMessage());
            $this->loggerService->error($e->getMessage());
        }
    }

    public function ajaxCartCapabilityAction(): void
    {
        $this->Front()->Plugins()->ViewRenderer()->setNoRender();
        $orderNumber = $this->Request()->getParam('orderNumber');
        $cartCapability = (bool) $this->Request()->getParam('cartCapability');
        if (null === $orderNumber) {
            return;
        }

        try {
            $pluginSettings = $this->pluginDataService->getPluginSettingsAsArray(Shopware()->Shop()->getId());
            $seminarNr = (int)$this->Request()->getParam('selectedSeminarNr');
            $organizerNr = (int)$this->Request()->getParam('selectedOrganizerNr');
            $clientNr = (int) $pluginSettings[ConstantsProvider::CONFIG_CLIENT_NR];

            $isSeminarBuyable = $this->seminarService->isSeminarBuyable($seminarNr, $clientNr);

            $sArticle = $this->sArticles->sGetArticleById(0, null, $orderNumber);
            $sArticle['price'] = $this->seminarPriceService->getTotalPrice(
                (float)$sArticle['price_numeric'],
                $seminarNr,
                $organizerNr
            );

            $seminar = $this->seminarService->getSeminarByNumberAndOrganizer($seminarNr, $organizerNr, $clientNr);

            if ($seminar) {
                $this->View()->assign('fvSeminar', $this->modelManager->toArray($seminar));

                $seminarTranslation = $this->seminarService->getSeminarTranslationByNumber($seminarNr, $clientNr);
                if ($seminarTranslation) {
                    $this->View()->assign('fvSeminarTranslation', $this->modelManager->toArray($seminarTranslation));
                    $response['seminarDescription'] = $seminarTranslation->getDescriptionHtml();
                }

                $seminarVenue = $this->seminarService->getAddressByNumber($seminar->getOlVenueAddressNr(), $clientNr);
                if ($seminarVenue) {
                    $this->View()->assign('fvSeminarVenue', $this->modelManager->toArray($seminarVenue));
                }

                $seminarContacts = $this->seminarService->getContactsBySeminarNumber($seminarNr, $clientNr);
                if ($seminarContacts) {
                    $this->View()->assign('fvSeminarContacts', $seminarContacts);
                }

                $seminarInstructors = $this->seminarService->getInstructorsBySeminarNumber($seminarNr, $clientNr);
                if ($seminarInstructors) {
                    $this->View()->assign('fvSeminarInstructors', $seminarInstructors);
                }

                $seminarStock = $this->seminarService->getStock($seminarNr, $clientNr);

                if($seminarStock) {
                    $this->View()->assign('fvSeminarStock', $seminarStock);
                }
            }

            $this->View()->assign('sArticle', $sArticle);
            $this->View()->assign('sView', 1);
            $this->View()->assign('fvSeminarCartCapability', $cartCapability);
            $this->View()->assign(
                SeminarConfigStruct::EXTENSION_NAME,
                $this->seminarConfigFinder->getConfigByNumber($orderNumber)
            );
            $this->View()->assign('Shop', Shopware()->Shop());

            $response['isSeminarBuyable'] = $isSeminarBuyable;
            $response['seminarOverview'] = $this->View()->fetch('frontend/fv_seminar/selection/seminar_overview.tpl');
            $response['content'] = $this->View()->fetch('frontend/detail/data.tpl');

            $this->Response()->setHeader('Content-type', 'application/json', true);
            $this->Response()->setBody(json_encode($response));
        } catch (Exception $e) {
            $this->View()->assign('errorMessage', $e->getMessage());
            $this->loggerService->error($e->getMessage());
        }
    }
}
