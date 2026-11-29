<?php

declare(strict_types=1);

namespace FvSeminar\Setup;

class ConstantsProvider
{
    public const PLUGIN_NAME = 'FvSeminar';

    public const SNIPPET_NAMESPACE = 'frontend/plugins/fv_seminar';

    //plugin settings
    public const CONFIG_IMPORT_LOG_LIFETIME = 'fv_seminar_csv_import_log_lifetime';
    public const CONFIG_IMPORT_PATH = 'fv_seminar_csv_import_path';
    public const CONFIG_CLIENT_NR = 'fv_seminar_client_nr';
    public const CONFIG_PLUGIN_ACTIVE = 'fv_seminar_active';

    public const CONFIG_SEMINAR_DOWNLOAD_PATH = 'fv_seminar_seminar_download_path';
    public const CONFIG_CUSTOMER_DOWNLOAD_PATH = 'fv_seminar_customer_download_path';

    //folder for logs (in 'var/log/')
    public const PLUGIN_LOG_DIR = 'FvSeminar';
    public const ADDRESS_IMPORT_LOG_DIR = self::PLUGIN_LOG_DIR . '/ImportAddress';
    public const CONTACT_IMPORT_LOG_DIR = self::PLUGIN_LOG_DIR . '/ImportContact';
    public const CATERING_IMPORT_LOG_DIR = self::PLUGIN_LOG_DIR . '/ImportCatering';
    public const CATERING_TRANSLATION_IMPORT_LOG_DIR = self::PLUGIN_LOG_DIR . '/ImportCateringTranslation';
    public const SEMINAR_IMPORT_LOG_DIR = self::PLUGIN_LOG_DIR . '/ImportSeminar';
    public const SEMINAR_ADDRESS_IMPORT_LOG_DIR = self::PLUGIN_LOG_DIR . '/ImportSeminarAddress';
    public const SEMINAR_ADDRESS_TRANSLATION_IMPORT_LOG_DIR = self::PLUGIN_LOG_DIR . '/ImportSeminarAddressTranslation';
    public const SEMINAR_CONTACT_IMPORT_LOG_DIR = self::PLUGIN_LOG_DIR . '/ImportSeminarContact';
    public const SEMINAR_TRANSLATION_IMPORT_LOG_DIR = self::PLUGIN_LOG_DIR . '/ImportSeminarTranslation';
    public const STOCK_IMPORT_LOG_DIR = self::PLUGIN_LOG_DIR . '/ImportStock';
    public const DOCUMENT_LOG_DIR = self::PLUGIN_LOG_DIR . '/Documents';

    //Import types
    public const ADDRESS_IMPORT_TYPE = 'AddressImport';
    public const CONTACT_IMPORT_TYPE = 'ContactImport';
    public const CATERING_IMPORT_TYPE = 'CateringImport';
    public const CATERING_TRANSLATION_IMPORT_TYPE = 'CateringTranslationImport';
    public const SEMINAR_IMPORT_TYPE = 'SeminarImport';
    public const SEMINAR_ADDRESS_IMPORT_TYPE = 'SeminarAddressImport';
    public const SEMINAR_ADDRESS_TRANSLATION_IMPORT_TYPE = 'SeminarAddressTranslationImport';
    public const SEMINAR_CONTACT_IMPORT_TYPE = 'SeminarContactImport';
    public const SEMINAR_TRANSLATION_IMPORT_TYPE = 'SeminarTranslationImport';
    public const STOCK_IMPORT_TYPE = 'StockImport';

    // s_articles_attributes
    public const S_ARTICLES_ATTRIBUTES_TYPE = 'fv_seminar_type';
    public const S_ARTICLES_ATTRIBUTES_NEXT_DATE = 'fv_seminar_next_date';

    public const ARTICLE_TYPE_DEFAULT = 0;
    public const ARTICLE_TYPE_SEMINAR = 1;
    public const ARTICLE_TYPE_ACCOMMODATION = 2;
    public const ARTICLE_TYPE_CATERING = 3;
    public const ARTICLE_TYPE_TEST = 4;

    //custom columns in 's_order_attributes' / 's_order_basket_attributes'
    public const S_ORDER_ATTRIBUTES_ENTRY_ARTICLE = 'fv_seminar_entry_article';
    public const S_ORDER_ATTRIBUTES_CHILD_ARTICLE = 'fv_seminar_child_article';
    public const S_ORDER_ATTRIBUTES_ACCOMMODATION_ARTICLE = 'fv_seminar_accommodation_article';
    public const S_ORDER_ATTRIBUTES_CATERING_ARTICLE = 'fv_seminar_catering_article';

    public const S_ORDER_ATTRIBUTES_ARTICLE_BUNDLE_HASH = 'fv_seminar_bundle_hash';
    public const S_ORDER_ATTRIBUTES_SELECTION = 'fv_seminar_selection';
    public const S_ORDER_ATTRIBUTES_ARTICLE_CONFIG = 'fv_seminar_config';
    public const S_ORDER_ATTRIBUTES_SEMINAR_NR = 'fv_seminar_nr';
    public const BUNDLE_CONFIGURATION_KEY = 'fv_seminar_bundle_configuration';

    public const CART_REQUEST_IDENT_KEY = 'fvSeminarProduct';

    public const SEMINAR_PARTICIPATION_MAIL_TEMPLATE = 'fvSeminarParticipation';

    public const DOCUMENT_MAIL_TEMPLATE = 'fvSeminarCustomerDocument';
}
