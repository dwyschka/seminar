<?php

declare(strict_types=1);

namespace FvSeminar\Bundle\SearchBundle;

use FvSeminar\Setup\ConstantsProvider;
use Shopware\Bundle\SearchBundle\ConditionInterface;
use Shopware\Bundle\SearchBundle\Criteria;
use Shopware\Bundle\SearchBundle\StoreFrontCriteriaFactoryInterface;
use Shopware\Bundle\StoreFrontBundle\Struct\ShopContextInterface;
use Enlight_Controller_Request_Request as Request;
use Shopware\Bundle\SearchBundle\Condition\ProductAttributeCondition;

class StoreFrontCriteriaFactoryDecorator implements StoreFrontCriteriaFactoryInterface
{
    private StoreFrontCriteriaFactoryInterface $decorated;

    public function __construct(StoreFrontCriteriaFactoryInterface $decorated)
    {
        $this->decorated = $decorated;
    }

    public function createBaseCriteria($categoryIds, ShopContextInterface $context): Criteria
    {
        return $this->decorated->createBaseCriteria($categoryIds, $context);
    }

    public function createListingCriteria(Request $request, ShopContextInterface $context): Criteria
    {
        return $this->decorated->createListingCriteria($request, $context);
    }

    public function createSearchCriteria(Request $request, ShopContextInterface $context): Criteria
    {
        return $this->enrichProductTypeCondition(
            $this->decorated->createSearchCriteria($request, $context)
        );
    }

    public function createAjaxSearchCriteria(Request $request, ShopContextInterface $context): Criteria
    {
        return $this->enrichProductTypeCondition(
            $this->decorated->createAjaxSearchCriteria($request, $context)
        );
    }

    public function createAjaxListingCriteria(Request $request, ShopContextInterface $context): Criteria
    {
        return $this->decorated->createAjaxListingCriteria($request, $context);
    }

    public function createAjaxCountCriteria(Request $request, ShopContextInterface $context): Criteria
    {
        return $this->decorated->createAjaxCountCriteria($request, $context);
    }

    public function createProductNavigationCriteria(
        Request $request,
        ShopContextInterface $context,
        $categoryId
    ): Criteria {
        return $this->decorated->createProductNavigationCriteria($request, $context, $categoryId);
    }

    private function enrichProductTypeCondition(Criteria $criteria): Criteria
    {
        $criteria->addCondition(
            new ProductAttributeCondition(
                'fv_seminar_type',
                ConditionInterface::OPERATOR_IN,
                [ConstantsProvider::ARTICLE_TYPE_DEFAULT, ConstantsProvider::ARTICLE_TYPE_SEMINAR]
            )
        );

        return $criteria;
    }
}
