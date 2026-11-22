<?php

declare(strict_types=1);

namespace FvSeminar\Subscriber;

use Enlight\Event\SubscriberInterface;
use Enlight_Controller_Front;
use FvSeminar\Components\Logger\LoggerService;
use FvSeminar\Services\Seminar\SeminarCartService;
use FvSeminar\Setup\ConstantsProvider;
use Enlight_Event_EventArgs;
use Enlight_Hook_HookArgs;
use Enlight_Controller_ActionEventArgs;
use RuntimeException;
use FvSeminar\Services\Seminar\SeminarConfigFinder;
use FvSeminar\Structs\Seminar\Config\SeminarConfigStruct;


class Checkout implements SubscriberInterface
{
    private Enlight_Controller_Front $front;
    private SeminarCartService $seminarCartService;
    private LoggerService $loggerService;
    private SeminarConfigFinder $seminarConfigFinder;

    public function __construct(
        Enlight_Controller_Front $front,
        SeminarCartService $seminarCartService,
        LoggerService $loggerService,
        SeminarConfigFinder $seminarConfigFinder
    ) {
        $this->front = $front;
        $this->seminarCartService = $seminarCartService;
        $this->loggerService = $loggerService;
        $this->seminarConfigFinder = $seminarConfigFinder;
    }

    public static function getSubscribedEvents(): array
    {
        return array(
            'Enlight_Controller_Action_PostDispatchSecure_Frontend_Checkout' => 'onPostDispatchCheckout',
            'Shopware_Modules_Basket_AddArticle_CheckBasketForArticle' => 'onCheckBasketForArticle',
            'sBasket::sDeleteArticle::before' => 'onDeleteArticleBefore',
            'Shopware_Modules_Basket_GetBasket_FilterSQL' => 'addFvCustomAttributesToCartItem',
            'Shopware_Modules_Basket_GetBasket_FilterResult' => 'onGetBasketFilterResult',
            'sBasket::sCountBasket::replace' => 'onCountBasketReplace',
            'Shopware_Modules_Basket_getPriceForUpdateArticle_FilterPrice' => 'onGetPriceForUpdateArticleFilterPrice',
            'Shopware_Modules_Basket_AddArticle_Added' => 'onsBasketAddArticleAdded',
        );
    }

    public function onsBasketAddArticleAdded(Enlight_Event_EventArgs $args): void
    {
        $id = intval($args->get('id'));

        if (!$this->front->Request()->has(ConstantsProvider::CART_REQUEST_IDENT_KEY)) {
            return;
        }

        $this->seminarCartService->addCartAttributes($id, (int) Shopware()->Shop()->getId());
    }

    public function onPostDispatchCheckout(Enlight_Controller_ActionEventArgs $args): void
    {
        $controller = $args->getSubject();
        $view = $controller->View();
        $request = $args->getRequest();
        $actionName = $request->getActionName();

        if ($actionName === 'finish') {
            $this->seminarCartService->saveBundleOrder();
        }

        if (in_array($actionName, ['ajaxCart', 'ajax_add_article', 'cart', 'finish', 'confirm'])) {
            $assignData = $view->getAssign();
            $assignData = $this->seminarCartService->getExtendedBasketAssignForEntryArticle($assignData);

            // Add seminar config for each entry article in the cart
            $basket = $assignData['sBasket'] ?? [];
            foreach ($basket['content'] ?? [] as &$item) {
                if ($item[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE]) {
                    $seminarConfig = $this->seminarConfigFinder->getConfigByNumber($item['ordernumber']);
                    if ($seminarConfig !== null) {
                        $item[SeminarConfigStruct::EXTENSION_NAME] = $seminarConfig;
                    }
                }
            }
            $assignData['sBasket'] = $basket;
            $view->assign($assignData);
        }
    }
    private function addAccommodationAndCateringOptions(array &$item): void
    {
        if (isset($item[SeminarConfigStruct::EXTENSION_NAME])) {
            $seminarConfig = $item[SeminarConfigStruct::EXTENSION_NAME];

            // Get the first seminar from the collection
            $seminar = $seminarConfig->getSeminars()->first();
            if ($seminar) {
                $seminarNr = $seminar->getOlSeminarNr();

                // Get the first organizer from the collection
                $organizer = $seminarConfig->getOrganizers()->first();
                $organizerNr = $organizer ? $organizer->getOlAddressNr() : 0;

                // Use the SeminarConfigFinder to get accommodations and caterings
                $item['accommodationOptions'] = $this->seminarConfigFinder->getAccommodationsBySeminarAndOrganizer($seminarNr, $organizerNr);
                $item['cateringOptions'] = $this->seminarConfigFinder->getCateringsBySeminarAndOrganizer($seminarNr, $organizerNr);
            }
        }
    }
    public function onGetPriceForUpdateArticleFilterPrice(Enlight_Event_EventArgs $args): array
    {
        $basketId = (int) $args->get('id');
        $data = $args->getReturn();

        return $this->seminarCartService->getPriceDateForUpdateArticle($basketId, $data);
    }

    public function onCheckBasketForArticle(Enlight_Event_EventArgs $args): void
    {
        $queryBuilder = $args->get('queryBuilder');

        if ($this->front->Request()->get(ConstantsProvider::CART_REQUEST_IDENT_KEY)) {
            $queryBuilder->andWhere('quantity > 1000');
        }
    }

    public function onDeleteArticleBefore(Enlight_Hook_HookArgs $args): void
    {
        $this->seminarCartService->deleteBundleChildren((int) $args->get('id'));
    }

    public function onGetBasketFilterResult(Enlight_Event_EventArgs $args): void
    {
        $return = $args->getReturn();
        /** @var array $articles */
        $articles = $return['content'];

        try {
            foreach ($articles as &$article) {
                if (boolval($article[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE]) === true) {
                    $bundleConfiguration = $this->seminarCartService->getBundleConfigurationByBasketHash(
                        $article[ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH]
                    );
                    $article[ConstantsProvider::BUNDLE_CONFIGURATION_KEY] = $bundleConfiguration;

                    // Add seminar config
                    $seminarConfig = $this->seminarConfigFinder->getConfigByNumber($article['ordernumber']);
                    if ($seminarConfig !== null) {
                        $article[SeminarConfigStruct::EXTENSION_NAME] = $seminarConfig;
                    }

                    // Add accommodation and catering options
                    $this->addAccommodationAndCateringOptions($article);
                }
            }
        } catch (RuntimeException $exception) {
            $this->loggerService->error($exception->getMessage());
        }

        $return['content'] = $articles;
        $args->setReturn($return);
    }

    public function addFvCustomAttributesToCartItem(Enlight_Event_EventArgs $args): string
    {
        $sql = $args->getReturn();
        $replace = 'ob_attr6, ';
        $replace .= 's_order_basket_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE . ', ';
        $replace .= 's_order_basket_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE . ', ';
        $replace .= 's_order_basket_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE . ', ';
        $replace .= 's_order_basket_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE . ', ';
        $replace .= 's_order_basket_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION . ', ';
        $replace .= 's_order_basket_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_SEMINAR_NR . ', ';
        $replace .= 's_order_basket_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH;
        $sql = str_replace('ob_attr6', $replace, $sql);
        $args->setReturn($sql);

        return $sql;
    }

    public function onCountBasketReplace(Enlight_Hook_HookArgs $args): int
    {
        $count = $this->seminarCartService->fetchCountBasket();

        $args->setReturn($count);
        return $count;
    }
}
