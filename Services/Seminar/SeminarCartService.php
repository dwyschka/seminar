<?php

declare(strict_types=1);

namespace FvSeminar\Services\Seminar;

use FvSeminar\Components\Article\ArticleHelper;
use FvSeminar\Components\Logger\LoggerService;
use FvSeminar\Models\Address\Address;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Structs\Seminar\Accommodation\AccommodationStruct;
use FvSeminar\Structs\Seminar\Catering\CateringStruct;
use FvSeminar\Structs\Seminar\Registration\RegistrationStruct;
use FvSeminar\Util\PluginDataService;
use sBasket;
use sArticles;
use Shopware\Bundle\StoreFrontBundle\Struct\ListProduct;
use Shopware\Models\Article\Detail;
use Shopware\Models\Order\Order;
use sSystem;
use Exception;
use Shopware\Bundle\AttributeBundle\Service\DataLoader;
use Shopware\Bundle\AttributeBundle\Service\DataPersister;
use Shopware\Components\Model\ModelManager;
use Shopware\Components\Random;
use PDO;
use Enlight_Components_Db_Adapter_Pdo_Mysql;
use Enlight_Components_Session_Namespace;
use DateTime;
use FvSeminar\Components\Register\RegisterSessionProvider;
use Enlight_Controller_Front;
use Doctrine\DBAL\Connection;
use Shopware_Components_TemplateMail;

class SeminarCartService
{
    private sBasket $sBasket;
    private sArticles $sArticles;
    private sSystem $sSystem;
    private LoggerService $loggerService;
    private DataPersister $dataPersister;
    private DataLoader $dataLoader;
    private ModelManager $modelManager;
    private Enlight_Components_Db_Adapter_Pdo_Mysql $db;
    private Enlight_Components_Session_Namespace $session;
    private SeminarPriceService $seminarPriceService;
    private RegisterSessionProvider $registerSessionProvider;
    private Enlight_Controller_Front $front;
    private Connection $connection;
    private ArticleHelper $articleHelper;
    private SeminarService $seminarService;
    private PluginDataService $pluginDataService;
    private Shopware_Components_TemplateMail $templateMail;

    public function __construct(
        LoggerService                           $loggerService,
        DataPersister                           $dataPersister,
        DataLoader                              $dataLoader,
        ModelManager                            $modelManager,
        Enlight_Components_Db_Adapter_Pdo_Mysql $db,
        Enlight_Components_Session_Namespace    $session,
        SeminarPriceService                     $seminarPriceService,
        RegisterSessionProvider                 $registerSessionProvider,
        Enlight_Controller_Front                $front,
        Connection                              $connection,
        ArticleHelper                           $articleHelper,
        SeminarService                          $seminarService,
        PluginDataService                       $pluginDataService,
        Shopware_Components_TemplateMail        $templateMail
    )
    {
        $this->loggerService = $loggerService;
        $this->dataPersister = $dataPersister;
        $this->dataLoader = $dataLoader;
        $this->modelManager = $modelManager;
        $this->db = $db;
        $this->session = $session;
        $this->seminarPriceService = $seminarPriceService;
        $this->registerSessionProvider = $registerSessionProvider;
        $this->front = $front;
        $this->connection = $connection;
        $this->articleHelper = $articleHelper;
        $this->seminarService = $seminarService;
        $this->pluginDataService = $pluginDataService;
        $this->templateMail = $templateMail;
        $this->sBasket = Shopware()->Modules()->Basket();
        $this->sArticles = Shopware()->Modules()->Articles();
        $this->sSystem = Shopware()->System();
    }

    public function addToCart(
        string               $seminarOrderNumber,
        ?AccommodationStruct $accommodation = null,
        ?CateringStruct      $catering = null
    ): void
    {
        try {
            $accommodationProduct = $accommodation?->getProduct();
            $cateringProduct = $catering?->getProduct();
            $this->sBasket->sAddArticle($seminarOrderNumber);

            if ($accommodationProduct instanceof ListProduct) {
                $this->sBasket->sAddArticle($accommodationProduct->getNumber());
            }

            if ($cateringProduct instanceof ListProduct) {
                $this->sBasket->sAddArticle($cateringProduct->getNumber());
            }
        } catch (Exception $exception) {
            $this->loggerService->error(
                $exception->getMessage(),
                [
                    'seminarOrderNumber' => $seminarOrderNumber,
                    'accommodationProduct' => $accommodation?->getProduct(),
                    'cateringProduct' => $catering?->getProduct()
                ]
            );
        }
    }

    protected function calculateDurationAbsolute($seminar): string
    {

        $startDate = $seminar->getStartDate();
        $duration = $seminar->getDurationDays();

        if ($duration <= 1) {
            return $startDate->format('d.m.Y');
        }

        $absoluteDuration = $duration - 1;

        return $startDate->format('d.m.Y') . ' - ' . (clone $startDate)->modify(sprintf('+%d days', $absoluteDuration))->format('d.m.Y');

    }

    public function addCartAttributes(int $basketId, int $shopId): void
    {
        $request = $this->front->Request();
        $seminarNr = (int)$request->getParam('seminarNr');
        $organizerNr = (int)$request->getParam('organizerNr');
        $hash = $this->registerSessionProvider->getValue('cartHash');

        try {
            $pluginSettings = $this->pluginDataService->getPluginSettingsAsArray($shopId);
            $clientNr = (int)$pluginSettings[ConstantsProvider::CONFIG_CLIENT_NR];
            $seminar = $this->seminarService->getSeminarByNumberAndOrganizer($seminarNr, $organizerNr, $clientNr);
            $seminarTitle = $this->calculateDurationAbsolute($seminar);
            $organizer = $this->modelManager->getRepository(Address::class)->findOneBy([
                'olAddressNr' => $seminar->getOlOrganizerAddressNr()
            ]);
            $organizerTitle = $organizer ? $organizer->getName() : '';

            $data = [];
            $sql = 'SELECT ordernumber FROM s_order_basket WHERE `id` = ?';
            $orderNumber = (string)$this->connection->fetchOne($sql, [$basketId]);

            $articleDetail = $this->articleHelper->getArticleDetail($orderNumber);
            if (!$articleDetail instanceof Detail) {
                return;
            }

            $birthday = new DateTime(
                (string)$this->registerSessionProvider->getValue('birthday') . ' 00:00:00'
            );
            $registration = new RegistrationStruct(
                (string)$this->registerSessionProvider->getValue('salutation'),
                (string)$this->registerSessionProvider->getValue('firstname'),
                (string)$this->registerSessionProvider->getValue('lastname'),
                (string)$this->registerSessionProvider->getValue('email'),
                (string)$this->registerSessionProvider->getValue('birthplace'),
                $birthday->format('d.m.Y'),
                $this->registerSessionProvider->getValue('phone'),
            );

            if ($this->articleHelper->isEntryArticle($articleDetail)) {
                $data = [
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SEMINAR_NR => $seminarNr,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE => true,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH => $hash,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION => json_encode(
                        array_merge([
                            'seminarNr' => $seminarNr,
                            'seminarTitle' => $seminarTitle,
                            'organizerNr' => $organizerNr,
                            'organizerTitle' => $organizerTitle,
                            'seminarOrderNumber' => $orderNumber,
                            'examArticleNumber' => $seminar->getExamArticleNumber() ?? ''
                        ], $registration->toArray())
                    ),
                ];

            } elseif ($this->articleHelper->isAccommodationArticle($articleDetail)) {
                $data = [
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SEMINAR_NR => $seminarNr,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE => true,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH => $hash,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE => true,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION => json_encode(
                        array_merge([
                            'seminarNr' => $seminarNr,
                            'seminarTitle' => $seminarTitle,
                            'organizerNr' => $organizerNr,
                            'organizerTitle' => $organizerTitle,
                            'accommodationNr' => $this->registerSessionProvider->getValue('accommodationNr'),
                            'accommodationOrderNumber' => $orderNumber,
                        ], $registration->toArray())
                    ),
                ];

            } elseif ($this->articleHelper->isCateringArticle($articleDetail)) {
                $data = [
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SEMINAR_NR => $seminarNr,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE => true,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH => $hash,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE => true,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION => json_encode(
                        array_merge([
                            'seminarNr' => $seminarNr,
                            'seminarTitle' => $seminarTitle,
                            'organizerNr' => $organizerNr,
                            'organizerTitle' => $organizerTitle,
                            'cateringNr' => $this->registerSessionProvider->getValue('cateringNr'),
                            'cateringOrderNumber' => $orderNumber
                        ], $registration->toArray())
                    ),
                ];
            }

            if (count($data) > 0) {
                $this->dataPersister->persist($data, 's_order_basket_attributes', $basketId);
            }
        } catch (Exception $exception) {
            $this->loggerService->error($exception->getMessage(), ['basketId' => $basketId]);
        }
    }

    public function updateSeminarInCart(array $formData, SeminarConfigFinder $seminarConfigFinder): void
    {
        try {
            $basketItemId = $formData['basketItemId'] ?? null;
            if (!$basketItemId) {
                throw new \Exception('Basket item ID is missing');
            }

            $attributeData = $this->dataLoader->load('s_order_basket_attributes', $basketItemId);
            $hash = $attributeData[ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH] ?? null;

            if (!$hash) {
                throw new \Exception('Bundle hash is missing');
            }

            $bundleItems = $this->getBundleConfigurationByBasketHash($hash);

            $seminarNr = (int)$formData['seminarNr'];
            $organizerNr = (int)$formData['organizerNr'];
            $newAccommodationNr = isset($formData['accommodationNr']) ? (int)$formData['accommodationNr'] : null;
            $newCateringNr = isset($formData['cateringNr']) ? (int)$formData['cateringNr'] : null;

            $caterings = $seminarConfigFinder->getCateringsBySeminarAndOrganizer($seminarNr, $organizerNr);
            $accommodations = $seminarConfigFinder->getAccommodationsBySeminarAndOrganizer($seminarNr, $organizerNr);

            $birthday = new DateTime($formData['birthday'] . ' 00:00:00');
            $registration = new RegistrationStruct(
                $formData['salutation'],
                $formData['firstname'],
                $formData['lastname'],
                $formData['email'],
                $formData['birthplace'],
                $birthday->format('d.m.Y'),
                $formData['phone']
            );

            foreach ($bundleItems as $item) {
                $itemBasketId = $item['basketId'];
                $itemAttributeData = $this->dataLoader->load('s_order_basket_attributes', $itemBasketId);

                $existingSelection = json_decode($itemAttributeData[ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION] ?? '{}', true);

                $data = [
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SEMINAR_NR => $seminarNr,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH => $hash,
                ];

                $selectionData = array_merge($existingSelection, [
                    'seminarNr' => $seminarNr,
                    'organizerNr' => $organizerNr,
                ], $registration->toArray());

                if ($item[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE]) {
                    $data[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE] = true;
                    $selectionData['seminarOrderNumber'] = $item['ordernumber'];
                    $selectionData['examArticleNumber'] = $formData['examArticleNumber'] ?? '';
                } elseif ($item[ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE]) {
                    if ($newAccommodationNr === 0) {
                        $this->sBasket->sDeleteArticle($itemBasketId);
                        continue;
                    }
                    $data[ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE] = true;
                    $data[ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE] = true;
                    $selectionData['accommodationNr'] = $newAccommodationNr;
                    $selectionData['accommodationOrderNumber'] = $item['ordernumber'];
                } elseif ($item[ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE]) {
                    if ($newCateringNr === 0) {
                        $this->sBasket->sDeleteArticle($itemBasketId);
                        continue;
                    }
                    $data[ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE] = true;
                    $data[ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE] = true;
                    $selectionData['cateringNr'] = $newCateringNr;
                    $selectionData['cateringOrderNumber'] = $item['ordernumber'];
                }

                $data[ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION] = json_encode($selectionData);

                if (count($data) > 0) {
                    $this->dataPersister->persist($data, 's_order_basket_attributes', $itemBasketId);
                }
            }

            if ($newAccommodationNr && !isset($bundleItems['accommodation'])) {
                $accommodation = $accommodations->filterByNumber($newAccommodationNr);

                if ($accommodation instanceof AccommodationStruct) {
                    foreach ($accommodations->toArray() as $struct) {
                        foreach($bundleItems as $item) {
                            if($item['articleId'] == $struct->getProduct()->getId()) {
                                $this->sBasket->sDeleteArticle($item['basketId']);
                            }
                        }
                    }
                    $this->addAccommodationToCart($accommodation, $hash, $seminarNr, $organizerNr, $registration);
                }
            }

            if ($newCateringNr && !isset($bundleItems['catering'])) {
                $catering = $caterings->filterByNumber($newCateringNr);
                if ($catering instanceof CateringStruct) {
                    foreach ($caterings->toArray() as $struct) {
                        foreach($bundleItems as $item) {
                            if($item['articleId'] == $struct->getProduct()->getId()) {
                                $this->sBasket->sDeleteArticle($item['basketId']);
                            }
                        }
                    }

                    $this->addCateringToCart($catering, $hash, $seminarNr, $organizerNr, $registration);
                }
            }

        } catch (Exception $exception) {
            $this->loggerService->error($exception->getMessage(), ['formData' => $formData]);
            throw $exception;
        }
    }

    private function addAccommodationToCart(AccommodationStruct $accommodation, string $hash, int $seminarNr, int $organizerNr, RegistrationStruct $registration): void
    {
        $product = $accommodation->getProduct();
        if ($product) {
            $this->sBasket->sAddArticle($product->getNumber());
            // Fetch the newly added basket item
            $basketItem = $this->getLastAddedBasketItem($product->getNumber());

            if ($basketItem) {
                $data = [
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SEMINAR_NR => $seminarNr,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE => true,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH => $hash,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE => true,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION => json_encode(
                        array_merge([
                            'seminarNr' => $seminarNr,
                            'organizerNr' => $organizerNr,
                            'accommodationNr' => $accommodation->getOlAddressNr(),
                            'accommodationOrderNumber' => $product->getNumber(),
                        ], $registration->toArray())
                    ),
                ];

                $this->dataPersister->persist($data, 's_order_basket_attributes', $basketItem['id']);
            }
        }
    }

    private function addCateringToCart(CateringStruct $catering, string $hash, int $seminarNr, int $organizerNr, RegistrationStruct $registration): void
    {
        $product = $catering->getProduct();
        if ($product) {
            $this->sBasket->sAddArticle($product->getNumber());
            // Fetch the newly added basket item
            $basketItem = $this->getLastAddedBasketItem($product->getNumber());

            if ($basketItem) {
                $data = [
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SEMINAR_NR => $seminarNr,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE => true,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH => $hash,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE => true,
                    ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION => json_encode(
                        array_merge([
                            'seminarNr' => $seminarNr,
                            'organizerNr' => $organizerNr,
                            'cateringNr' => $catering->getOlCateringNr(),
                            'cateringOrderNumber' => $product->getNumber(),
                        ], $registration->toArray())
                    ),
                ];

                $this->dataPersister->persist($data, 's_order_basket_attributes', $basketItem['id']);
            }
        }
    }

    private function getLastAddedBasketItem(string $orderNumber): ?array
    {
        $sql = "SELECT * FROM s_order_basket 
            WHERE ordernumber = :orderNumber 
            AND sessionID = :sessionId 
            ORDER BY id DESC 
            LIMIT 1";

        $basketItem = $this->db->fetchRow($sql, [
            'orderNumber' => $orderNumber,
            'sessionId' => $this->session->get('sessionId')
        ]);

        return $basketItem ?: null;
    }

    public function getPriceDateForUpdateArticle(int $basketId, array $data): array
    {
        try {
            $price = null;
            $attributeData = $this->dataLoader->load('s_order_basket_attributes', $basketId);
            $isEntryArticle = (bool)$attributeData[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE];
            $isAccommodationArticle = (bool)$attributeData[ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE];
            $isCateringArticle = (bool)$attributeData[ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE];

            if (!$isEntryArticle && !$isAccommodationArticle && !$isCateringArticle) {
                return $data;
            }

            $this->front->Request()->setParam(ConstantsProvider::CART_REQUEST_IDENT_KEY, true);
            $selection = json_decode((string)$attributeData[ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION], true);
            if (empty($selection)) {
                return $data;
            }

            $seminarOrderNumber = (string)$selection['seminarOrderNumber'];
            $seminarNr = (int)$selection['seminarNr'];
            $organizerNr = (int)$selection['organizerNr'];

            if ($isEntryArticle) {
                $sArticle = $this->sArticles->sGetArticleById(0, null, $seminarOrderNumber);

                $price = $this->seminarPriceService->getEntryArticlePrice(
                    (float)$sArticle['price_numeric'],
                    $seminarNr,
                    $organizerNr
                );
            } elseif ($isAccommodationArticle) {
                $price = $this->seminarPriceService->getAccommodationPrice(
                    $seminarNr,
                    $organizerNr,
                    (int)$selection['accommodationNr']
                );
            } elseif ($isCateringArticle) {
                $price = $this->seminarPriceService->getCateringPrice(
                    $seminarNr,
                    $organizerNr,
                    (int)$selection['cateringNr']
                );
            }

            if ($price) {
                $data['config'] = $data['price'];
                $data['price'] = $price;
            }
        } catch (Exception $exception) {
            $this->loggerService->error($exception->getMessage(), ['basketId' => $basketId]);
        }

        return $data;
    }

    public function deleteBundleChildren(int $entryArticleBasketId): void
    {
        try {
            $attributeData = $this->dataLoader->load('s_order_basket_attributes', $entryArticleBasketId);
            if (!$attributeData[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE]) {
                return;
            }
            $bundleHash = (string)$attributeData[ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH];
            $bundleData = $this->getBundleConfigurationByBasketHash($bundleHash);
            if (count($bundleData) === 0) {
                return;
            }

            foreach ($bundleData as $basketItem) {
                if ((bool)$basketItem[ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE] === true) {
                    $this->sBasket->sDeleteArticle($basketItem['basketId']);
                }
            }
        } catch (Exception $exception) {
            $this->loggerService->error($exception->getMessage(), ['entryArticleBasketId' => $entryArticleBasketId]);
        }
    }

    public function getBundleConfigurationByBasketHash(string $hash): array
    {
        $builder = $this->modelManager->getConnection()->createQueryBuilder();
        $builder->select(
            'sOrderBasket.id AS basketId,
            sOrderBasket.articlename AS articlename,
            sOrderBasket.articleID AS articleId,
            sOrderBasket.ordernumber AS ordernumber,
            sOrderBasket.quantity AS quantity,
            sOrderBasket.price AS price,
            sOrderBasket.price AS netprice,
            sOrderBasketAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE . ',
            sOrderBasketAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE . ',
            sOrderBasketAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE . ',
            sOrderBasketAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE
        )
            ->from('s_order_basket', 'sOrderBasket')
            ->innerJoin(
                'sOrderBasket',
                's_order_basket_attributes',
                'sOrderBasketAttributes',
                'sOrderBasket.id = sOrderBasketAttributes.basketID'
            )
            ->where('sOrderBasketAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH . ' = :hash')
            ->andWhere('sOrderBasket.modus = 0')
            ->setParameter('hash', $hash);
        $statement = $builder->execute();
        $data = $statement->fetchAll(PDO::FETCH_ASSOC);

        $entryArticleQuantity = 1;
        $entryArticleKey = 0;
        $bundlePrice = 0;
        $bundleNetPrice = 0;
        foreach ($data as $key => $row) {
            if ((bool)$row[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE] === true) {
                $entryArticleQuantity = intval($row['quantity']);
                $entryArticleKey = $key;
                break;
            }
        }

        if ($entryArticleQuantity > 0) {
            foreach ($data as $row) {
                $bundleItemQuantity = intval($row['quantity'] / $entryArticleQuantity);
                $bundlePrice += ($bundleItemQuantity * $row['price']);
                $bundleNetPrice += ($bundleItemQuantity * $row['price']);
            }
            $data[$entryArticleKey]['fv_bundle_price'] = $bundlePrice;
            $data[$entryArticleKey]['fv_bundle_net_price'] = $bundleNetPrice;
        }

        return $data;
    }

    public function getBundleConfigurationByOrderHash(string $hash): array
    {
        $builder = $this->modelManager->getConnection()->createQueryBuilder();
        $builder->select(
            'sOrderDetails.id AS detailsId,
            sOrderDetails.name AS articlename,
            sOrderDetails.articleID AS articleId,
            sOrderDetails.articleordernumber AS articleOrdernumber,
            sOrderDetails.quantity AS quantity,
            sOrderDetails.price AS price,
            sOrderDetailsAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION . ',
            sOrderDetailsAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE . ',
            sOrderDetailsAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE . ',
            sOrderDetailsAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE . ',
            sOrderDetailsAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE
        )
            ->from('s_order_details', 'sOrderDetails')
            ->innerJoin(
                'sOrderDetails',
                's_order_details_attributes',
                'sOrderDetailsAttributes',
                'sOrderDetails.id = sOrderDetailsAttributes.detailID'
            )
            ->where('sOrderDetailsAttributes.' . ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH . ' = :hash')
            ->setParameter('hash', $hash);
        $statement = $builder->execute();
        $data = $statement->fetchAll(PDO::FETCH_ASSOC);

        $entryArticleQuantity = 1;
        $entryArticleKey = 0;
        $bundlePrice = 0;
        foreach ($data as $key => $row) {
            if ((bool)$row[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE] === true) {
                $entryArticleQuantity = intval($row['quantity']);
                $entryArticleKey = $key;
                break;
            }
        }

        if ($entryArticleQuantity > 0) {
            foreach ($data as $row) {
                $bundleItemQuantity = intval($row['quantity'] / $entryArticleQuantity);
                $bundlePrice += ($bundleItemQuantity * $row['price']);
            }
            $data[$entryArticleKey]['fv_bundle_price'] = $bundlePrice;
        }

        return $data;
    }

    public function fetchCountBasket(): int
    {
        return (int)$this->db->fetchOne(
            'SELECT COUNT(*) FROM s_order_basket
                    INNER JOIN s_order_basket_attributes ON s_order_basket.id = s_order_basket_attributes.basketID
                    WHERE s_order_basket.modus = 0
                        AND s_order_basket.sessionID = ?
                        AND s_order_basket_attributes. ' . ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE . ' = 0',
            [$this->session->get('sessionId')]
        );
    }

    public function getExtendedBasketAssignForEntryArticle(array $assign): array
    {
        if (!isset($assign['sBasket'])) {
            return $assign;
        }
        if (!is_array($assign['sBasket'])) {
            return $assign;
        }
        if (!isset($assign['sBasket']['content'])) {
            return $assign;
        }

        foreach ($assign['sBasket']['content'] as $key => $basketItem) {
            if (boolval($basketItem[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE]) === true) {
                if (isset($basketItem[ConstantsProvider::BUNDLE_CONFIGURATION_KEY])) {
                    /** @var array $entryArticle */
                    $entryArticle = $this->getEntryArticleFromBundle(
                        $basketItem[ConstantsProvider::BUNDLE_CONFIGURATION_KEY]
                    );

                    if (count($entryArticle) > 0) {
                        $tax = $this->getTotalTaxForBundle(
                            $assign['sBasket']['content'],
                            $basketItem[ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH]
                        );
                        $price = $entryArticle['fv_bundle_price'];
                        $netprice = $entryArticle['fv_bundle_netprice'];
                        $amount = $this->roundAmount($price) * intval($entryArticle['quantity']);

                        $assign['sBasket']['content'][$key]['price'] = $price;
                        $assign['sBasket']['content'][$key]['netprice'] = $netprice;
                        $assign['sBasket']['content'][$key]['amount'] = $amount;
                        $assign['sBasket']['content'][$key]['tax'] = $tax;
                    }
                }
            }
        }

        return $assign;
    }

    public function saveBundleOrder(): void
    {
        /** @var array $orderVariables */
        $orderVariables = $this->session['sOrderVariables']->getArrayCopy();
        $orderWithFvArticleConfig = false;

        if (!isset($orderVariables['sOrderNumber'])) {
            return;
        }

        try {
            $order = $this->modelManager->getRepository(Order::class)->findOneBy(
                ['number' => $orderVariables['sOrderNumber']]
            );

            if (!$order instanceof Order) {
                return;
            }

            foreach ($order->getDetails() as $orderDetail) {
                if (is_null($orderDetail)) {
                    continue;
                }

                $orderDetailAttributes = $this->dataLoader->load('s_order_details_attributes', $orderDetail->getId());
                if (boolval($orderDetailAttributes[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE]) === true) {
                    $orderWithFvArticleConfig = true;

                    $selection = json_decode(
                        (string)$orderDetailAttributes[ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION],
                        true
                    );
                    if (!empty($selection)) {
                        $this->sendMailSeminarParticipation($selection);
                    }
                }
            }

            if ($orderWithFvArticleConfig) {
                $this->dataPersister->persist(
                    [ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_CONFIG => 1],
                    's_order_attributes',
                    $order->getId()
                );
            }
        } catch (Exception $exception) {
            $this->loggerService->error($exception->getMessage(), ['orderVariables' => $orderVariables]);
        }
    }

    public function roundAmount($amount): float|int
    {
        return (floor($amount * 100 + .55) / 100);
    }

    public function generateEntryArticleHash(): string
    {
        return Random::getAlphanumericString(50);
    }

    private function getTotalTaxForBundle(array $basketContent, string $bundleHash): float
    {
        $totalTax = 0;
        foreach ($basketContent as $basketItem) {
            if ($basketItem[ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH] === $bundleHash) {
                if (!empty($basketItem['amountWithTax'])) {
                    $t = round((float)str_replace(',', '.', (string)$basketItem['amountWithTax']), 2);
                } else {
                    $t = str_replace(',', '.', (string)$basketItem['price']);
                    $t = (float)round($t * $basketItem['quantity'], 2);
                }
                if (!$this->sSystem->sUSERGROUPDATA['tax'] && $this->sSystem->sUSERGROUPDATA['id']) {
                    $p = (float)$this->sArticles->sRound(
                        $this->sArticles->sRound(round((float)$basketItem['netprice'], 2) * $basketItem['quantity'])
                    );
                } else {
                    $p = (float)$this->sArticles->sRound(
                        $this->sArticles->sRound($basketItem['netprice'] * $basketItem['quantity'])
                    );
                }
                $basketItemTax = floatval($t - $p);
                $totalTax += $basketItemTax;
            }
        }

        return $totalTax;
    }

    public function getEntryArticleFromBundle(array $bundleConfiguration): array
    {
        foreach ($bundleConfiguration as $bundleItem) {
            if (boolval($bundleItem[ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE]) === true) {
                return $bundleItem;
            }
        }

        return [];
    }

    private function sendMailSeminarParticipation(array $selection): void
    {
        $templateName = ConstantsProvider::SEMINAR_PARTICIPATION_MAIL_TEMPLATE;

        try {
            $pluginSettings = $this->pluginDataService->getPluginSettingsAsArray(Shopware()->Shop()->getId());
            $seminarNr = (int)$selection['seminarNr'];
            $organizerNr = (int)$selection['organizerNr'];
            $clientNr = (int)$pluginSettings[ConstantsProvider::CONFIG_CLIENT_NR];

            $seminar = $this->seminarService->getSeminarByNumberAndOrganizer($seminarNr, $organizerNr, $clientNr);

            if ($seminar) {
                $seminarTranslation = $this->seminarService->getSeminarTranslationByNumber($seminarNr, $clientNr);
                $seminarVenue = $this->seminarService->getAddressByNumber($seminar->getOlVenueAddressNr(), $clientNr);
                $seminarContacts = $this->seminarService->getContactsBySeminarNumber($seminarNr, $clientNr);

                $context = [
                    'fvSeminarTranslation' => $this->modelManager->toArray($seminarTranslation),
                    'seminar' => $this->modelManager->toArray($seminar),
                    'fvSeminarVenue' => $this->modelManager->toArray($seminarVenue),
                    'fvSeminarContacts' => $seminarContacts,
                    'seminarTitle' => $seminarTranslation->getDescription(),
                    'participantSalutation' => $selection['salutation'],
                    'participantFirstname' => $selection['firstname'],
                    'participantLastname' => $selection['lastname'],
                    'participantEmail' => $selection['email'],
                    'participantPhone' => $selection['phone'],
                    'participantBirthplace' => $selection['birthplace'],
                ];

                if (!empty($selection['birthday'])) {
                    $context['participantBirthday'] = new DateTime($selection['birthday']);
                }

                $mail = $this->templateMail->createMail($templateName, $context);

                $mail->addTo($selection['email']);
                $mail->send();
            }
        } catch (Exception $exception) {
            $this->loggerService->error($exception->getMessage(), ['selection' => $selection]);
        }
    }
}
