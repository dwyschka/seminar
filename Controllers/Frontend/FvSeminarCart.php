<?php

declare(strict_types=1);

use FvSeminar\Services\Seminar\SeminarConfigFinder;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Components\Register\RegisterSessionProvider;
use FvSeminar\Services\Seminar\SeminarPriceService;
use FvSeminar\Services\Seminar\SeminarCartService;
use FvSeminar\Services\WaitingList\WaitingListService;
use FvSeminar\Services\Seminar\SeminarService;
use FvSeminar\Util\PluginDataService;

// @codingStandardsIgnoreLine
class Shopware_Controllers_Frontend_FvSeminarCart extends Enlight_Controller_Action
{
    private SeminarConfigFinder $seminarConfigFinder;
    private SeminarPriceService $seminarPriceService;
    private SeminarCartService $seminarCartService;
    private WaitingListService $waitingListService;
    private SeminarService $seminarService;
    private PluginDataService $pluginDataService;
    private Enlight_Components_Snippet_Namespace $namespace;
    private RegisterSessionProvider $registerSessionProvider;
    private sArticles $sArticles;

    public function preDispatch(): void
    {
        $this->sArticles = Shopware()->Modules()->Articles();
        $this->seminarConfigFinder = $this->container->get(SeminarConfigFinder::class);
        $this->seminarPriceService = $this->container->get(SeminarPriceService::class);
        $this->seminarCartService = $this->container->get(SeminarCartService::class);
        $this->waitingListService = $this->container->get(WaitingListService::class);
        $this->seminarService = $this->container->get(SeminarService::class);
        $this->pluginDataService = $this->container->get(PluginDataService::class);
        $snippetManager = $this->container->get('snippets');
        $this->namespace = $snippetManager->getNamespace(ConstantsProvider::SNIPPET_NAMESPACE);
        $this->registerSessionProvider = $this->container->get(RegisterSessionProvider::class);

        $this->View()->assign('orderNumber', $this->Request()->getParam('orderNumber'));
        $this->View()->assign('organizerNr', $this->Request()->getParam('organizerNr'));
        $this->View()->assign('seminarNr', $this->Request()->getParam('seminarNr'));
        $this->Front()->Plugins()->ViewRenderer()->setNoRender();
        $this->Request()->setParam(ConstantsProvider::CART_REQUEST_IDENT_KEY, true);
    }

    /**
     * Der Artikel wird hier ueber einen eigenen Controller in den Warenkorb gelegt, nicht ueber
     * den Standard-Checkout. Darum muss Shopware selbst mitgeteilt werden, dass sich der Warenkorb
     * geaendert hat:
     * - Warenkorb-Summen in der Session aktualisieren
     * - HTTP-Cache: "nocache"-Cookie mit Tag "checkout" setzen, damit der Warenkorb im Seitenkopf
     *   (widgets/checkout/info) nicht mehr aus dem Cache kommt.
     */
    private function markBasketAsChanged(): void
    {
        try {
            Shopware()->Modules()->Basket()->sRefreshBasket();
        } catch (\Throwable $e) {
        }

        try {
            $httpCache = $this->container->get('plugins')->Core()->get('HttpCache');
            if ($httpCache && is_callable([$httpCache, 'setNoCacheTag'])) {
                $httpCache->setNoCacheTag('checkout');
            }
        } catch (\Throwable $e) {
        }
    }

    public function ajaxClearFormDataAction(): void
    {
        $this->registerSessionProvider->removeStorage();
        $response['success'] = true;
        $this->Response()->setHeader('Content-type', 'application/json', true);
        $this->Response()->setBody(json_encode($response));
    }

    public function ajaxUpdateSeminarAction(): void
    {
        try {
            $formData = $this->Request()->getParams();

            $this->seminarCartService->updateSeminarInCart($formData, $this->seminarConfigFinder);
            $this->markBasketAsChanged();

            $response['success'] = true;
            $response['message'] = $this->namespace->get('fvSeminarEditSuccessMessage', 'Seminar wurde erfolgreich aktualisiert');
        } catch (\Exception $e) {
            $response['success'] = false;
            $response['message'] = $e->getMessage();
        }

        $this->Response()->setHeader('Content-type', 'application/json', true);
        $this->Response()->setBody(json_encode($response));
    }

    public function ajaxEditSeminarFormLoadAction(): void
    {
        $title = $this->namespace->get('fvSeminarUserRegisterModalTitle', 'Teilnehmer-Daten eintragen');
        try {
            $orderNumber = $this->Request()->getParam('orderNumber');
            $seminarNr = (int)$this->Request()->getParam('seminarSelection')['seminarNr'];
            $organizerNr = (int)$this->Request()->getParam('seminarSelection')['organizerNr'];
            $isSeminarBuyable = (bool)$this->Request()->getParam('isSeminarBuyable');
            $seminarData = $this->Request()->getParam('seminarData');
            $selectedAccommodationNr = null;
            $selectedCateringNr = null;

            foreach ($seminarData as $item) {
                if ($item['fv_seminar_child_article'] == '1') {
                    if ($item['fv_seminar_accommodation_article'] == '1') {
                        $selectedAccommodationNr = $item['articleId'];
                    }
                    if ($item['fv_seminar_catering_article'] == '1') {
                        $selectedCateringNr = $item['articleId'];
                    }
                }
            }
            $sArticle = $this->getArticleByNumber($orderNumber);
            $totalPrice = $this->seminarPriceService->getTotalPrice(
                (float)$sArticle['price_numeric'],
                $seminarNr,
                $organizerNr
            );

            // Fetch accommodation and catering options
            $accommodations = $this->seminarConfigFinder->getAccommodationsBySeminarAndOrganizer($seminarNr, $organizerNr);
            $caterings = $this->seminarConfigFinder->getCateringsBySeminarAndOrganizer($seminarNr, $organizerNr);
            // Use the seminarSelection data from the payload
            $seminarSelection = $this->Request()->getParam('seminarSelection');

            $formData = [
                'salutation' => $seminarSelection['salutation'],
                'firstname' => $seminarSelection['firstname'],
                'lastname' => $seminarSelection['lastname'],
                'email' => $seminarSelection['email'],
                'phone' => $seminarSelection['phone'],
                'birthplace' => $seminarSelection['birthplace'],
                'birthday' => $seminarSelection['birthday'],
                // Add accommodationNr and cateringNr if available in the payload
            ];

            $this->View()->assign([
                'fvSeminarTotalPrice' => $totalPrice,
                'isSeminarBuyable' => $isSeminarBuyable,
                'accommodations' => $accommodations,
                'caterings' => $caterings,
                'form_data' => $formData,
                'seminarNr' => $seminarNr,
                'organizerNr' => $organizerNr,
                'orderNumber' => $orderNumber,
                'seminarSelection' => $seminarSelection,
                'selectedAccommodationNr' => $selectedAccommodationNr,
                'selectedCateringNr' => $selectedCateringNr,
            ]);

            $response['success'] = true;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/edit_seminar_form.tpl');
            $response['title'] = $title;

            $response['debug'] = [
                'accommodations' => $accommodations,
                'caterings' => $caterings,
                'formData' => $formData,
                'seminarSelection' => $seminarSelection,
            ];
        } catch (\Exception $e) {
            $this->View()->assign('errorMessage', $e->getMessage());
            $response['success'] = false;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_register_error.tpl');
        }

        $this->Response()->setHeader('Content-type', 'application/json', true);
        $this->Response()->setBody(json_encode($response));
    }

    public function ajaxUserPersonalDataFormLoadAction(): void
    {
        $title = $this->namespace->get('fvSeminarUserRegisterModalTitle', 'Teilnehmer-Daten eintragen');

        try {
            $isSeminarBuyable = (bool)$this->Request()->getParam('isSeminarBuyable');
            $sArticle = $this->getArticleByNumber((string)$this->View()->getAssign('orderNumber'));
            $totalPrice = $this->seminarPriceService->getTotalPrice(
                (float)$sArticle['price_numeric'],
                (int)$this->View()->getAssign('seminarNr'),
                (int)$this->View()->getAssign('organizerNr')
            );
            $this->View()->assign('fvSeminarTotalPrice', $totalPrice);
            $this->View()->assign('isSeminarBuyable', $isSeminarBuyable);
            $birthday = $this->registerSessionProvider->getValue('birthday');
            $formattedBirthday = '';
            if (!empty($birthday)) {
                $birthdayDate = new DateTime($birthday);
                $formattedBirthday = $birthdayDate->format('Y-m-d');
            }

            $formData = [
                'salutation' => $this->registerSessionProvider->getValue('salutation'),
                'firstname' => $this->registerSessionProvider->getValue('firstname'),
                'lastname' => $this->registerSessionProvider->getValue('lastname'),
                'email' => $this->registerSessionProvider->getValue('email'),
                'phone' => $this->registerSessionProvider->getValue('phone'),
                'birthplace' => $this->registerSessionProvider->getValue('birthplace'),
                'birthday' => $formattedBirthday,
            ];
            $this->View()->assign('form_data', $formData);
            $userData = [];
            if(Shopware()->Modules()->Admin()->sCheckUser()) {
                $userData = Shopware()->Modules()->Admin()->sGetUserData();
            }
            $this->View()->assign('user_data', $userData);

            $response['success'] = true;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_personal_data_form.tpl');
            $response['title'] = $title;
            $response['formData'] = $formData;
        } catch (\Exception $e) {
            $this->View()->assign('errorMessage', $e->getMessage());
            $response['success'] = false;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_register_error.tpl');
        }

        $this->Response()->setHeader('Content-type', 'application/json', true);
        $this->Response()->setBody(json_encode($response));
    }

    public function ajaxUserAccommodationFormLoadAction(): void
    {

        $title = $this->namespace->get('fvSeminarUserAccommodationModalTitle', 'Unterkunft auswählen');
        try {

            $accommodations = $this->seminarConfigFinder->getAccommodationsBySeminarAndOrganizer(
                (int)$this->Request()->getParam('seminarNr'),
                (int)$this->Request()->getParam('organizerNr')
            );
            $this->saveRegisterFormValues();
            $response['success'] = true;
            $response['title'] = $title;

            $sArticle = $this->getArticleByNumber((string)$this->View()->getAssign('orderNumber'));

            $totalPrice = $this->seminarPriceService->getTotalPrice(
                (float)$sArticle['price_numeric'],
                (int)$this->View()->getAssign('seminarNr'),
                (int)$this->View()->getAssign('organizerNr')
            );
            $this->View()->assign('fvSeminarTotalPrice', $totalPrice);

            $this->View()->assign('accommodations', $accommodations);
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_accommodation_form.tpl');

        } catch (\Exception $e) {
            $this->View()->assign('errorMessage', $e->getMessage());
            $response['success'] = false;
            $response['title'] = $title;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_register_error.tpl');
        }

        $this->Response()->setHeader('Content-type', 'application/json', true);
        $this->Response()->setBody(json_encode($response));
    }

    public function ajaxUserCateringFormLoadAction(): void
    {

        $title = $this->namespace->get('fvSeminarUserCateringModalTitle', 'Verpflegung auswählen');
        try {
            $caterings = $this->seminarConfigFinder->getCateringsBySeminarAndOrganizer(
                (int)$this->Request()->getParam('seminarNr'),
                (int)$this->Request()->getParam('organizerNr')
            );
            $this->saveRegisterFormValues();

            $response['success'] = true;
            $response['title'] = $title;

            $sArticle = $this->getArticleByNumber((string)$this->View()->getAssign('orderNumber'));
            $accommodationNr = $this->registerSessionProvider->getValue('accommodationNr');
            $totalPrice = $this->seminarPriceService->getTotalPrice(
                (float)$sArticle['price_numeric'],
                (int)$this->View()->getAssign('seminarNr'),
                (int)$this->View()->getAssign('organizerNr'),
                (int)$accommodationNr
            );
            $this->View()->assign('fvSeminarTotalPrice', $totalPrice);

            $this->View()->assign('caterings', $caterings);
            $this->View()->assign('accommodationNr', $accommodationNr);
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_catering_form.tpl');
        } catch (\Exception $e) {
            $response['title'] = $title;
            $response['success'] = false;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_register_error.tpl');
            $this->View()->assign('errorMessage', $e->getMessage());
        }

        $this->Response()->setHeader('Content-type', 'application/json', true);
        $this->Response()->setBody(json_encode($response));
    }

    public function ajaxCalculateTotalPriceAction(): void
    {
        $sArticle = $this->getArticleByNumber((string)$this->View()->getAssign('orderNumber'));
        try {

            $totalPrice = $this->seminarPriceService->getTotalPrice(
                (float)$sArticle['price_numeric'],
                (int)$this->View()->getAssign('seminarNr'),
                (int)$this->View()->getAssign('organizerNr'),
                $this->Request()->has('accommodationNr') ? (int)$this->Request()->get('accommodationNr') : null,
                $this->Request()->has('cateringNr') ? (int)$this->Request()->get('cateringNr') : null
            );
            $response['success'] = true;
            $response['totalPriceNumeric'] = $totalPrice;
            $response['totalPrice'] = $this->sArticles->sFormatPrice($totalPrice);

        } catch (\Exception $e) {
            $response['success'] = false;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_register_error.tpl');
            $this->View()->assign('errorMessage', $e->getMessage());
        }

        $this->Response()->setHeader('Content-type', 'application/json', true);
        $this->Response()->setBody(json_encode($response));
    }

    public function ajaxUserFinishRegistrationAction(): void
    {
        $title = $this->namespace->get('fvSeminarUserFinishRegistrationModalTitle', 'Erfolgreich registriert');

        try {
            $this->saveRegisterFormValues();
            $response['title'] = $title;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_register_success.tpl');

            $seminarOrderNumber = (string)$this->Request()->getParam('orderNumber');
            $seminarNr = (int)$this->Request()->getParam('seminarNr');
            $organizerNr = (int)$this->Request()->getParam('organizerNr');

            $accommodationNr = $this->registerSessionProvider->getValue('accommodationNr');
            $accommodations = $this->seminarConfigFinder->getAccommodationsBySeminarAndOrganizer(
                $seminarNr,
                $organizerNr
            );

            $cateringNr = $this->registerSessionProvider->getValue('cateringNr');
            $caterings = $this->seminarConfigFinder->getCateringsBySeminarAndOrganizer($seminarNr, $organizerNr);

            $hash = $this->seminarCartService->generateEntryArticleHash();
            $this->registerSessionProvider->saveValue('cartHash', $hash);

            $this->seminarCartService->addToCart(
                $seminarOrderNumber,
                $accommodations->filterByNumber((int)$accommodationNr),
                $caterings->filterByNumber((int)$cateringNr)
            );

            $this->markBasketAsChanged();
        } catch (\Exception $e) {
            $response['success'] = false;
            $response['title'] = $title;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_register_error.tpl');
            $this->View()->assign('errorMessage', $e->getMessage());
        }

        $this->Response()->setHeader('Content-type', 'application/json', true);
        $this->Response()->setBody(json_encode($response));
    }

    public function ajaxUserWaitingListSaveAction(): void
    {
        $title = $this->namespace->get('fvSeminarUserWaitingListModalTitle', 'Warteliste');

        try {
            $shopId = Shopware()->Shop()->getId();
            $this->saveRegisterFormValues();
            $pluginSettings = $this->pluginDataService->getPluginSettingsAsArray($shopId);
            $seminarNr = (int)$this->Request()->getParam('seminarNr');
            $organizerNr = (int)$this->Request()->getParam('organizerNr');
            $clientNr = (int)$pluginSettings[ConstantsProvider::CONFIG_CLIENT_NR];

            $seminar = $this->seminarService->getSeminarByNumberAndOrganizer($seminarNr, $organizerNr, $clientNr);
            if (null === $seminar) {
                throw new RuntimeException(
                    'Seminar with nr. ' . $seminarNr . ' for waiting list not found.'
                );
            }

            $organizer = $this->seminarService->getAddressByNumber($organizerNr, $clientNr);
            if (null === $organizer) {
                throw new RuntimeException(
                    'Organizer with nr. ' . $organizerNr . ' for waiting list not found.'
                );
            }

            $seminarDescription = $this->namespace->get('fvSeminarWaitingListOrganizer', 'Veranstalter');
            $seminarDescription .= ' ' . $organizer->getName() . ', ';
            $seminarDescription .= $this->namespace->get('fvSeminarWaitingListAppointment', 'Termin');
            $seminarDescription .= ' ' . $seminar->getStartDate()->format('d.m.Y');
            if ($seminar->getDurationDays() > 0) {
                $seminarDescription .= ' - ' . $this->namespace->get('fvSeminarOrganizerPanelDuration');
                $seminarDescription .= ' ' . $seminar->getDurationDays();
                $seminarDescription .= ' ' . $this->namespace->get('fvSeminarOrganizerPanelDays');
            }
            if ($seminar->getParticipantsNumber() > 0) {
                $seminarDescription .= ' - (' . $seminar->getParticipantsNumber() . ')';
                $seminarDescription .= ' ' . $this->namespace->get('fvSeminarOrganizerPanelPartecipants');
            }

            $birthday = $this->registerSessionProvider->getValue('birthday');
            $data = [
                'shopId' => $shopId,
                'salutation' => $this->registerSessionProvider->getValue('salutation'),
                'firstname' => $this->registerSessionProvider->getValue('firstname'),
                'lastname' => $this->registerSessionProvider->getValue('lastname'),
                'email' => $this->registerSessionProvider->getValue('email'),
                'phone' => $this->registerSessionProvider->getValue('phone'),
                'birthplace' => $this->registerSessionProvider->getValue('birthplace'),
                'seminar' => $seminar,
                'seminarDescription' => $seminarDescription,
                'snapshot' => $this->buildSeminarSnapshot($seminar, $organizer, $seminarDescription),
                'contacted' => false
            ];

            if (!empty($birthday)) {
                $data['birthday'] = new DateTime($birthday);
            }

            $this->waitingListService->save($data);

            $response['success'] = true;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_waiting_list_success.tpl');
            $response['title'] = $title;
        } catch (\Exception $e) {
            $this->View()->assign('errorMessage', $e->getMessage());
            $response['success'] = false;
            $response['title'] = $title;
            $response['content'] = $this->View()->fetch('frontend/fv_seminar/modal/user_register_error.tpl');
        }

        $this->Response()->setHeader('Content-type', 'application/json', true);
        $this->Response()->setBody(json_encode($response));
    }

    /**
     * Monitoring-Snapshot: alle fuer den Wartelisten-Eintrag relevanten Veranstaltungsdaten
     * zum Anmeldezeitpunkt als JSON (Seminar-Nr., Produkt, Termin, Plaetze, Veranstalter etc.).
     */
    private function buildSeminarSnapshot($seminar, $organizer, string $seminarDescription): array
    {
        $articleName = null;
        try {
            $articleDetail = Shopware()->Models()
                ->getRepository(Shopware\Models\Article\Detail::class)
                ->findOneBy(['number' => $seminar->getArticleNumber()]);
            if ($articleDetail !== null) {
                $articleName = $articleDetail->getArticle()->getName();
            }
        } catch (\Exception $e) {
        }

        return [
            'seminarId' => $seminar->getId(),
            'olSeminarNr' => $seminar->getOlSeminarNr(),
            'articleNumber' => $seminar->getArticleNumber(),
            'articleName' => $articleName,
            'startDate' => $seminar->getStartDate() ? $seminar->getStartDate()->format('Y-m-d H:i:s') : null,
            'durationDays' => $seminar->getDurationDays(),
            'participantsNumber' => $seminar->getParticipantsNumber(),
            'organizerNr' => $seminar->getOlOrganizerAddressNr(),
            'organizerName' => $organizer->getName(),
            'registrationEnd' => $seminar->getRegistrationEnd() ? $seminar->getRegistrationEnd()->format('Y-m-d H:i:s') : null,
            'seminarDescription' => $seminarDescription,
            'savedAt' => (new DateTime())->format('Y-m-d H:i:s'),
        ];
    }

    private function saveRegisterFormValues(): void
    {
        foreach ($this->Request()->getParams() as $key => $value) {
            $this->registerSessionProvider->saveValue($key, $value);
        }
    }

    private function getArticleByNumber(string $number): ?array
    {
        return $this->sArticles->sGetArticleById(0, null, $number);

    }
}
