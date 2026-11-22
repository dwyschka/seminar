<?php

declare(strict_types=1);

namespace FvSeminar\Components\Article;

use FvSeminar\Components\Logger\LoggerService;
use FvSeminar\Setup\ConstantsProvider;
use Shopware\Bundle\AttributeBundle\Service\DataLoader;
use Shopware\Bundle\StoreFrontBundle\Service\ListProductServiceInterface;
use Shopware\Bundle\StoreFrontBundle\Service\PriceCalculationServiceInterface;
use Shopware\Bundle\StoreFrontBundle\Struct\ListProduct;
use Shopware\Bundle\StoreFrontBundle\Struct\ShopContextInterface;
use Shopware\Components\Model\ModelManager;
use Shopware\Models\Article\Detail;
use Exception;

class ArticleHelper
{
    private ModelManager $modelManager;
    private DataLoader $attributeLoader;
    private LoggerService $loggerService;
    private ListProductServiceInterface $listProductService;
    private PriceCalculationServiceInterface $priceCalculationService;

    public function __construct(
        ModelManager $modelManager,
        DataLoader $attributeLoader,
        LoggerService $loggerService,
        ListProductServiceInterface $listProductService,
        PriceCalculationServiceInterface $priceCalculationService
    ) {
        $this->modelManager = $modelManager;
        $this->attributeLoader = $attributeLoader;
        $this->loggerService = $loggerService;
        $this->listProductService = $listProductService;
        $this->priceCalculationService = $priceCalculationService;
    }

    public function getArticleDetail(string $orderNumber): ?Detail
    {
        return $this->modelManager->getRepository(Detail::class)->findOneBy(
            ['number' => $orderNumber]
        );
    }

    public function getListProduct(string $orderNumber, ShopContextInterface $context): null|ListProduct
    {
        $listProduct = $this->listProductService->get($orderNumber, $context);

        return ($listProduct instanceof ListProduct ? $listProduct : null);
    }

    public function getDefaultCalculatedPrice(ListProduct $product, ShopContextInterface $context): ?float
    {
        $this->priceCalculationService->calculateProduct($product, $context);

        if($product->getPriceGroup()?->getName() === 'kostenlos') {
            return 0.0;
        }

        $prices = $product->getPrices();
        if (empty($prices)) {
            return null;
        }
        if (count($prices) === 0) {
            return null;
        }

        return $prices[0]->getCalculatedPrice();
    }

    public function isEntryArticle(Detail $articleDetail): bool
    {
        try {
            $articleAttributeData = $this->getArticleAttributeData($articleDetail->getId());
            $seminarType = ConstantsProvider::ARTICLE_TYPE_SEMINAR;

            return (int) $articleAttributeData[ConstantsProvider::S_ARTICLES_ATTRIBUTES_TYPE] === $seminarType;
        } catch (Exception $exception) {
            $this->loggerService->error($exception->getMessage(), ['detail' => $articleDetail]);
        }

        return false;
    }

    public function isAccommodationArticle(Detail $articleDetail): bool
    {
        try {
            $articleAttributeData = $this->getArticleAttributeData($articleDetail->getId());
            $seminarType = ConstantsProvider::ARTICLE_TYPE_ACCOMMODATION;

            return (int) $articleAttributeData[ConstantsProvider::S_ARTICLES_ATTRIBUTES_TYPE] === $seminarType;
        } catch (Exception $exception) {
            $this->loggerService->error($exception->getMessage(), ['detail' => $articleDetail]);
        }

        return false;
    }

    public function isCateringArticle(Detail $articleDetail): bool
    {
        try {
            $articleAttributeData = $this->getArticleAttributeData($articleDetail->getId());
            $seminarType = ConstantsProvider::ARTICLE_TYPE_CATERING;

            return (int) $articleAttributeData[ConstantsProvider::S_ARTICLES_ATTRIBUTES_TYPE] === $seminarType;
        } catch (Exception $exception) {
            $this->loggerService->error($exception->getMessage(), ['detail' => $articleDetail]);
        }

        return false;
    }

    private function getArticleAttributeData(int $articleDetailId): array
    {
        try {
            return $this->attributeLoader->load('s_articles_attributes', $articleDetailId);
        } catch (Exception $exception) {
            $this->loggerService->error($exception->getMessage(), ['articleDetailId' => $articleDetailId]);
        }

        return [];
    }
}
