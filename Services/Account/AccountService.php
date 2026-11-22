<?php

declare(strict_types=1);

namespace FvSeminar\Services\Account;

use Enlight_Components_Db_Adapter_Pdo_Mysql;
use Enlight_Components_Session_Namespace;
use FvSeminar\Setup\ConstantsProvider;
use sAdmin;
use sArticles;
use Shopware\Bundle\StoreFrontBundle\Service\ContextServiceInterface;
use Shopware\Bundle\StoreFrontBundle\Service\ListProductServiceInterface;
use Shopware\Components\Compatibility\LegacyStructConverter;
use FvSeminar\Services\Seminar\SeminarCartService;

class AccountService
{
    private Enlight_Components_Db_Adapter_Pdo_Mysql $db;
    private Enlight_Components_Session_Namespace $session;
    private ContextServiceInterface $contextService;
    private ListProductServiceInterface $listProductService;
    private LegacyStructConverter $converter;
    private SeminarCartService $seminarCartService;
    private sAdmin $sAdmin;
    private sArticles $sArticles;

    public function __construct(
        Enlight_Components_Db_Adapter_Pdo_Mysql $db,
        Enlight_Components_Session_Namespace $session,
        ContextServiceInterface $contextService,
        ListProductServiceInterface $listProductService,
        LegacyStructConverter $converter,
        SeminarCartService $seminarCartService
    ) {
        $this->db = $db;
        $this->session = $session;
        $this->contextService = $contextService;
        $this->listProductService = $listProductService;
        $this->converter = $converter;
        $this->seminarCartService = $seminarCartService;
        $this->sAdmin = Shopware()->Modules()->Admin();
        $this->sArticles = Shopware()->Modules()->Articles();
    }

    public function getOrderedSeminars(int $destinationPage = 1, int $perPage = 10): array
    {
        $shop = Shopware()->Shop();
        $destinationPage = !empty($destinationPage) ? $destinationPage : 1;
        $limitStart = $this->db->quote(($destinationPage - 1) * $perPage);
        $limitEnd = $this->db->quote($perPage);

        $sql = "
            SELECT SQL_CALC_FOUND_ROWS o.*, cu.templatechar as currency_html, cu.symbol_position as currency_position, DATE_FORMAT(ordertime, '%d.%m.%Y %H:%i') AS datum, state.name as stateName
            FROM s_order o
            LEFT JOIN s_order_attributes as attr
            ON o.id = attr.orderID
            LEFT JOIN s_core_currencies as cu
            ON o.currency = cu.currency
            LEFT JOIN s_core_states as state ON state.id = o.status
            WHERE userID = ? AND status != -1
            AND subshopID = ?
            AND attr.fv_seminar_config = 1
            ORDER BY ordertime DESC
            LIMIT $limitStart, $limitEnd
        ";

        $orders = $this->db->fetchAll(
            $sql,
            [
                $this->session->get('sUserId'),
                $shop->getId(),
            ]
        );
        $foundOrdersCount = (int) $this->db->fetchOne('SELECT FOUND_ROWS()');

        foreach ($orders as $orderKey => $orderValue) {
            $orders[$orderKey]['invoice_amount'] = $this->sArticles->sFormatPrice($orderValue['invoice_amount']);
            $orders[$orderKey]['invoice_amount_net'] = $this->sArticles->sFormatPrice(
                $orderValue['invoice_amount_net']
            );
            $orders[$orderKey]['invoice_shipping'] = $this->sArticles->sFormatPrice($orderValue['invoice_shipping']);

            $orders = $this->processOpenOrderDetails($orderValue, $orders, (string) $orderKey);
            $orders[$orderKey]['dispatch'] = $this->sAdmin->sGetPremiumDispatch($orderValue['dispatchID']);
        }

        $orderData = [];
        $orderData['orderData'] = $orders;
        $numberOfPages = 0;

        if ($limitEnd != 0) {
            $numberOfPages = ceil($foundOrdersCount / $limitEnd);
        }

        $orderData['numberOfPages'] = $numberOfPages;
        $orderData['pages'] = $this->sAdmin->getPagerStructure($destinationPage, $numberOfPages);

        return $orderData;
    }

    private function processOpenOrderDetails(array $orderValue, array $orders, string $orderKey): array
    {
        $orderDetails = $this->db->fetchAll(
            'SELECT s_order_details.*,
                        s_order_details_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE . ',
                        s_order_details_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE . ',
                        s_order_details_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH . ',
                        s_order_details_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE . ',
                        s_order_details_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE . ',
                        s_order_details_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION . ',
                        s_order_details_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_SEMINAR_NR . '
                        FROM s_order_details
                        LEFT JOIN s_order_details_attributes
                            ON s_order_details.id = s_order_details_attributes.detailID
                        WHERE s_order_details.orderID = ?
                        AND s_order_details_attributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE . ' = 1
                        ORDER BY s_order_details.id ASC',
            [$orderValue['id']]
        );

        if (!\count($orderDetails)) {
            unset($orders[$orderKey]);

            return $orders;
        }

        $context = $this->contextService->getShopContext();
        $orderProductOrderNumbers = array_column($orderDetails, 'articleordernumber');
        $listProducts = $this->listProductService->getList($orderProductOrderNumbers, $context);
        $listProducts = $this->converter->convertListProductStructList($listProducts);

        foreach ($orderDetails as $orderDetailsKey => $orderDetailsValue) {
            $bundleHashKey = ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH;
            $bundleHash = (string) $orderDetailsValue[$bundleHashKey];
            if (strlen($bundleHash) <= 5) {
                continue;
            }

            $bundleConfiguration = $this->seminarCartService->getBundleConfigurationByOrderHash($bundleHash);
            if (empty($bundleConfiguration)) {
                continue;
            }

            $entryArticle = $this->seminarCartService->getEntryArticleFromBundle($bundleConfiguration);
            if (empty($entryArticle)) {
                continue;
            }

            $orderDetails[$orderDetailsKey]['quantity'] = $entryArticle['quantity'];
            $orderDetails[$orderDetailsKey]['price'] = $entryArticle['fv_bundle_price'];

            $orderDetails[$orderDetailsKey][ConstantsProvider::BUNDLE_CONFIGURATION_KEY] = $bundleConfiguration;
        }

        foreach ($listProducts as &$listProduct) {
            $listProduct = array_merge($listProduct, $listProduct['prices'][0]);
        }

        foreach ($orderDetails as $orderDetailsKey => $orderDetailsValue) {
            $amountNumeric = round($orderDetailsValue['price'] * $orderDetailsValue['quantity'], 2);
            $orderDetails[$orderDetailsKey]['amountNumeric'] = $amountNumeric;
            $orderDetails[$orderDetailsKey]['priceNumeric'] = $orderDetailsValue['price'];
            $orderDetails[$orderDetailsKey]['amount'] = $this->sArticles->sFormatPrice(
                $orderDetails[$orderDetailsKey]['amountNumeric']
            );
            $orderDetails[$orderDetailsKey]['price'] = $this->sArticles->sFormatPrice($orderDetailsValue['price']);
        }

        $orders[$orderKey]['details'] = $orderDetails;

        return $orders;
    }
}
