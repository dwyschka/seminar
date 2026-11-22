<?php

declare(strict_types=1);

namespace FvSeminar\Services\Seminar;

use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Structs\Seminar\Accommodation\AccommodationStruct;
use FvSeminar\Structs\Seminar\Catering\CateringStruct;
use FvSeminar\Util\PluginDataService;
use Shopware\Bundle\StoreFrontBundle\Service\ContextServiceInterface;
use sArticles;

class SeminarPriceService
{
    private SeminarService $seminarService;
    private SeminarConfigFinder $seminarConfigFinder;
    private ContextServiceInterface $contextService;
    private PluginDataService $pluginDataService;
    private sArticles $sArticles;

    public function __construct(
        SeminarService $seminarService,
        SeminarConfigFinder $seminarConfigFinder,
        ContextServiceInterface $contextService,
        PluginDataService $pluginDataService
    ) {
        $this->seminarService = $seminarService;
        $this->seminarConfigFinder = $seminarConfigFinder;
        $this->contextService = $contextService;
        $this->pluginDataService = $pluginDataService;
        $this->sArticles = Shopware()->Modules()->Articles();
    }

    public function getTotalPrice(
        float $priceNumeric,
        int $seminarNr,
        int $organizerNr,
        ?int $accommodationNr = null,
        ?int $cateringNr = null
    ): float {
        $price = $this->getEntryArticlePrice($priceNumeric, $seminarNr, $organizerNr);

        if ($accommodationNr) {
            $price += $this->getAccommodationPrice($seminarNr, $organizerNr, $accommodationNr);
        }

        if ($cateringNr) {
            $price += $this->getCateringPrice($seminarNr, $organizerNr, $cateringNr);
        }

        return $price;
    }

    public function getEntryArticlePrice(float $priceNumeric, int $seminarNr, int $organizerNr): float
    {
        $pluginSettings = $this->pluginDataService->getPluginSettingsAsArray(
            $this->contextService->getShopContext()->getShop()->getId()
        );
        $clientNr = (int) $pluginSettings[ConstantsProvider::CONFIG_CLIENT_NR];

        $seminar = $this->seminarService->getSeminarByNumberAndOrganizer($seminarNr, $organizerNr, $clientNr);

        if (null === $seminar) {
            return 0;
        }

        $examArticlePriceNumeric = 0;
        if ($seminar->getExamArticleNumber()) {
            $sExamArticle = $this->sArticles->sGetArticleById(0, null, $seminar->getExamArticleNumber());

            if ($sExamArticle) {
                $examArticlePriceNumeric = $sExamArticle['price_numeric'] ?? 0;
            }
        }

        return $this->getAdjustedPrice($priceNumeric, $seminar->getPriceAdjustment(), (float) $examArticlePriceNumeric);
    }

    public function getAccommodationPrice(int $seminarNr, int $organizerNr, int $accommodationNr): float
    {
        $accommodations = $this->seminarConfigFinder->getAccommodationsBySeminarAndOrganizer($seminarNr, $organizerNr);
        if ($accommodations->count() > 0) {
            $accommodation = $accommodations->filterByNumber($accommodationNr);
            if ($accommodation instanceof AccommodationStruct) {
                return (float) $accommodation->getPrice();
            }
        }

        return 0;
    }

    public function getCateringPrice(int $seminarNr, int $organizerNr, int $cateringNr): float
    {
        $caterings = $this->seminarConfigFinder->getCateringsBySeminarAndOrganizer($seminarNr, $organizerNr);
        if ($caterings->count() > 0) {
            $catering = $caterings->filterByNumber($cateringNr);
            if ($catering instanceof CateringStruct) {
                return (float) $catering->getPrice();
            }
        }

        return 0;
    }

    private function getAdjustedPrice(float $price, ?float $priceAdjustment, float $examArticlePriceNumeric = 0): float
    {
        if (null === $priceAdjustment) {
            return $price;
        }

        $price = $price + $examArticlePriceNumeric;

        $adjustedPrice = $price + $priceAdjustment;

        return max($adjustedPrice, 0);
    }

    private function getRecordByNumber(?array $data, int $number, string $identifier): ?array
    {
        if (null === $data) {
            return null;
        }

        foreach ($data as $record) {
            if (!isset($record[$identifier])) {
                continue;
            }

            if ($record[$identifier] === $number) {
                return $record;
            }
        }

        return null;
    }
}
