<?php

declare(strict_types=1);

namespace FvSeminar\Setup;

use Shopware\Bundle\AttributeBundle\Service\TypeMappingInterface;

class AttributeDataProvider
{
    public static function getCustomAttributes(): array
    {
        return [
            [
                'table' => 's_articles_attributes',
                'column' => ConstantsProvider::S_ARTICLES_ATTRIBUTES_TYPE,
                'type' => TypeMappingInterface::TYPE_INTEGER,
                'data' => [
                    'label' => 'Seminar-Typ (1-4)',
                    'supportText' => "'1' für Lehrgang, '2' für Unterkunft, '3' für Verpflegung, '4' für Prüfung",
                    'displayInBackend' => true,
                    'translatable' => false,
                    'custom' => true,
                    'position' => 10,
                ],
                'default' => 0
            ],
            [
                'table' => 's_articles_attributes',
                'column' => ConstantsProvider::S_ARTICLES_ATTRIBUTES_NEXT_DATE,
                'type' => TypeMappingInterface::TYPE_DATE,
                'data' => [
                    'label' => 'Nächstes Seminar',
                    'supportText' => "Das Datum des nächsten Seminares",
                    'displayInBackend' => true,
                    'translatable' => false,
                    'custom' => true,
                    'position' => 11,
                ],
                'default' => null
            ],
            [
                'table' => 's_order_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_CONFIG,
                'type' => TypeMappingInterface::TYPE_BOOLEAN,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => 0
            ],
            [
                'table' => 's_order_basket_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE,
                'type' => TypeMappingInterface::TYPE_BOOLEAN,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => 0
            ],
            [
                'table' => 's_order_basket_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE,
                'type' => TypeMappingInterface::TYPE_BOOLEAN,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => 0
            ],
            [
                'table' => 's_order_basket_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_SEMINAR_NR,
                'type' => TypeMappingInterface::TYPE_STRING,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => null
            ],
            [
                'table' => 's_order_basket_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE,
                'type' => TypeMappingInterface::TYPE_BOOLEAN,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => 0
            ],
            [
                'table' => 's_order_basket_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE,
                'type' => TypeMappingInterface::TYPE_BOOLEAN,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => 0
            ],
            [
                'table' => 's_order_basket_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH,
                'type' => TypeMappingInterface::TYPE_STRING,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => null
            ],
            [
                'table' => 's_order_basket_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION,
                'type' => TypeMappingInterface::TYPE_TEXT,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => null
            ],
            [
                'table' => 's_order_details_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_ENTRY_ARTICLE,
                'type' => TypeMappingInterface::TYPE_BOOLEAN,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => 0
            ],
            [
                'table' => 's_order_details_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_CHILD_ARTICLE,
                'type' => TypeMappingInterface::TYPE_BOOLEAN,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => 0
            ],
            [
                'table' => 's_order_details_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_SEMINAR_NR,
                'type' => TypeMappingInterface::TYPE_STRING,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => null
            ],
            [
                'table' => 's_order_details_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE,
                'type' => TypeMappingInterface::TYPE_BOOLEAN,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => 0
            ],
            [
                'table' => 's_order_details_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_CATERING_ARTICLE,
                'type' => TypeMappingInterface::TYPE_BOOLEAN,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => 0
            ],
            [
                'table' => 's_order_details_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH,
                'type' => TypeMappingInterface::TYPE_STRING,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => null
            ],
            [
                'table' => 's_order_details_attributes',
                'column' => ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION,
                'type' => TypeMappingInterface::TYPE_TEXT,
                'data' => [
                    'label' => '',
                    'displayInBackend' => false,
                    'translatable' => false,
                    'custom' => false,
                    'position' => 0,
                ],
                'default' => null
            ],
        ];
    }
}
