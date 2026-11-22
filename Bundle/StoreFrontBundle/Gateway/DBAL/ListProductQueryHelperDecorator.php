<?php

declare(strict_types=1);

namespace FvSeminar\Bundle\StoreFrontBundle\Gateway\DBAL;

use Doctrine\DBAL\Query\QueryBuilder;
use FvSeminar\Setup\ConstantsProvider;
use Shopware\Bundle\StoreFrontBundle\Gateway\ListProductQueryHelperInterface;
use Shopware\Bundle\StoreFrontBundle\Struct\ShopContextInterface;

class ListProductQueryHelperDecorator implements ListProductQueryHelperInterface
{
    private ListProductQueryHelperInterface $decorated;

    public function __construct(ListProductQueryHelperInterface $decorated)
    {
        $this->decorated = $decorated;
    }

    public function getQuery(array $numbers, ShopContextInterface $context): QueryBuilder
    {
        $query = $this->decorated->getQuery($numbers, $context);

        $request = Shopware()->Front()->Request();
        if (!$request) {
            return $query;
        }

        if ($request->has(ConstantsProvider::CART_REQUEST_IDENT_KEY)) {
            return $query;
        }

        $query->andWhere('productAttribute.fv_seminar_type IN (
            ' . ConstantsProvider::ARTICLE_TYPE_DEFAULT . ',
            ' . ConstantsProvider::ARTICLE_TYPE_SEMINAR . '
        )');

        return $query;
    }
}
