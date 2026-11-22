<?php

declare(strict_types=1);

namespace FvSeminar\Services\Seminar;

use Doctrine\Common\Collections\ArrayCollection;
use FvSeminar\Components\Article\ArticleHelper;
use FvSeminar\Models\Seminar\Seminar;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Structs\Seminar\Accommodation\AccommodationCollection;
use FvSeminar\Structs\Seminar\Accommodation\AccommodationStruct;
use FvSeminar\Structs\Seminar\Catering\CateringCollection;
use FvSeminar\Structs\Seminar\Catering\CateringStruct;
use FvSeminar\Structs\Seminar\Config\OrganizerStruct;
use FvSeminar\Structs\Seminar\Config\SeminarConfigStruct;
use FvSeminar\Structs\Seminar\Config\SeminarStruct;
use FvSeminar\Util\PluginDataService;
use Shopware\Bundle\StoreFrontBundle\Service\ContextServiceInterface;

class SeminarConfigFinder
{
    private SeminarService $seminarService;
    private ArticleHelper $articleHelper;
    private ContextServiceInterface $contextService;
    private PluginDataService $pluginDataService;

    public function __construct(
        SeminarService $seminarService,
        ArticleHelper $articleHelper,
        ContextServiceInterface $contextService,
        PluginDataService $pluginDataService
    ) {
        $this->seminarService = $seminarService;
        $this->articleHelper = $articleHelper;
        $this->contextService = $contextService;
        $this->pluginDataService = $pluginDataService;
    }

    public function getConfigByNumber(
        string $orderNumber,
        int $seminarNr = 0,
        int $organizerNr = 0
    ): ?SeminarConfigStruct {
        $pluginSettings = $this->getPluginSettings();

        $seminars = $this->seminarService->getSeminarsByNumber(
            $orderNumber,
            (int) $pluginSettings[ConstantsProvider::CONFIG_CLIENT_NR],
            $organizerNr
        );
        $organizers = $this->seminarService->getOrganizersByNumber(
            $orderNumber,
            (int) $pluginSettings[ConstantsProvider::CONFIG_CLIENT_NR],
            $seminarNr
        );

        if (empty($seminars) || empty($organizers)) {
            return null;
        }
        $seminarCollection = new ArrayCollection();
        $organizerCollection = new ArrayCollection();

        foreach ($seminars as $seminar) {
            if (!$seminar instanceof Seminar) {
                continue;
            }
            if (null === $seminar->getStartDate()) {
                continue;
            }

            $seminarStruct = new SeminarStruct(
                $seminar->getOlSeminarNr(),
                $seminar->getArticleNumber(),
                $seminar->getStartDate(),
                $seminar->getDurationDays(),
                $seminar->getParticipantsNumber()
            );

            $seminarCollection->add($seminarStruct);
        }

        foreach ($organizers as $organizer) {
            $organizerStruct = new OrganizerStruct(
                (int) $organizer['olAddressNr'],
                (string) $organizer['name'],
                (string) $organizer['deliveryStreet'],
                (string) $organizer['deliveryZipcode'],
                (string) $organizer['deliveryCity'],
                (string) $organizer['deliveryCountryIso'],
                (string) $organizer['deliveryCountryName'],
            );

            $organizerCollection->add($organizerStruct);
        }

        return new SeminarConfigStruct($orderNumber, $seminarCollection, $organizerCollection);
    }

    public function getAccommodationsBySeminarAndOrganizer(int $seminarNr, int $organizerNr): AccommodationCollection
    {
        $pluginSettings = $this->getPluginSettings();
        $clientNr = (int) $pluginSettings[ConstantsProvider::CONFIG_CLIENT_NR];

        $accommodationCollection = new AccommodationCollection();
        $seminar = $this->seminarService->getSeminarByNumberAndOrganizer($seminarNr, $organizerNr, $clientNr);

        if (null === $seminar) {
            return $accommodationCollection;
        }
        $context = $this->contextService->getShopContext();
        $accommodations = $this->seminarService->getAccommodationsBySeminarNumber(
            $seminar->getOlSeminarNr(),
            $clientNr,
            $context->getShop()->getLocale()->getId()
        );

        foreach ($accommodations as $accommodation) {
            $articleNumber = (string) $accommodation['articleNumber'];
            $product = $this->articleHelper->getListProduct($articleNumber, $context);

            $accommodationStruct = new AccommodationStruct(
                (int) $accommodation['olAddressNr'],
                (string) $accommodation['name'],
                (string) $accommodation['deliveryStreet'],
                (string) $accommodation['deliveryZipcode'],
                (string) $accommodation['deliveryCity'],
                (string) $accommodation['deliveryCountryIso'],
                (string) $accommodation['deliveryCountryName'],
                (string) $accommodation['description'],
                (string) $accommodation['descriptionHtml'],
                $product,
                $product ? $this->articleHelper->getDefaultCalculatedPrice($product, $context) : null,
                $product?->getCover()
            );
            $accommodationCollection->add($accommodationStruct);
        }

        return $accommodationCollection;
    }

    public function getCateringsBySeminarAndOrganizer(int $seminarNr, int $organizerNr): CateringCollection
    {
        $pluginSettings = $this->getPluginSettings();
        $clientNr = (int) $pluginSettings[ConstantsProvider::CONFIG_CLIENT_NR];

        $cateringCollection = new CateringCollection();
        $seminar = $this->seminarService->getSeminarByNumberAndOrganizer($seminarNr, $organizerNr, $clientNr);

        if (null === $seminar) {
            return $cateringCollection;
        }
        $context = $this->contextService->getShopContext();
        $caterings = $this->seminarService->getCateringsBySeminarNumber(
            $seminar->getOlSeminarNr(),
            $clientNr,
            $context->getShop()->getLocale()->getId()
        );

        foreach ($caterings as $catering) {
            $articleNumber = (string) $catering['articleNumber'];
            $product = $this->articleHelper->getListProduct($articleNumber, $context);

            $cateringStruct = new CateringStruct(
                (int) $catering['olCateringNr'],
                (string) $catering['description'],
                (string) $catering['descriptionHtml'],
                $product,
                $product ? $this->articleHelper->getDefaultCalculatedPrice($product, $context) : null,
                $product?->getCover()
            );

            $cateringCollection->add($cateringStruct);
        }

        return $cateringCollection;
    }

    private function getPluginSettings(): array
    {
        return $this->pluginDataService->getPluginSettingsAsArray(
            $this->contextService->getShopContext()->getShop()->getId()
        );
    }
}
