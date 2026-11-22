<?php

declare(strict_types=1);

use FvSeminar\Services\Account\AccountService;
use FvSeminar\Util\PluginDataService;
use Monolog\Logger;
use FvSeminar\Services\Seminar\SeminarCartService;
use FvSeminar\Setup\ConstantsProvider;
use FvSeminar\Components\Utils\FileHelper;

// @codingStandardsIgnoreLine
class Shopware_Controllers_Frontend_FvSeminarAccount extends Enlight_Controller_Action
{
    private const ALLOWED_DOWNLOAD_TYPES = [
        'pdf', 'xls', 'xlt', 'xlsx', 'docx', 'doc', 'zip', 'step', 'png', 'jpeg', 'jpg'
    ];

    private AccountService $accountService;
    private Logger $pluginLogger;
    private SeminarCartService $seminarCartService;
    private PluginDataService $pluginDataService;
    private FileHelper $fileHelper;
    private ?string $customerNumber = null;

    public function preDispatch(): void
    {
        $session = $this->container->get('session');
        if (!$session->has('sUserId')) {
            $this->forward('index', 'register', 'frontend', $this->getForwardParameters());

            return;
        }

        $sAdmin = Shopware()->Modules()->Admin();
        $customerData = $sAdmin->sGetUserData();
        if (empty($customerData)) {
            $this->forward('index', 'register', 'frontend', $this->getForwardParameters());

            return;
        }

        $this->View()->setScope(Smarty::SCOPE_PARENT);

        $this->response->headers->addCacheControlDirective('no-store');
        $this->response->headers->addCacheControlDirective('no-cache');

        $this->accountService = $this->container->get(AccountService::class);
        $this->seminarCartService = $this->container->get(SeminarCartService::class);
        $this->pluginLogger = $this->container->get('pluginlogger');
        $this->pluginDataService = $this->container->get(PluginDataService::class);
        $this->fileHelper = $this->container->get(FileHelper::class);
        $this->customerNumber = (string) $customerData['additional']['user']['customernumber'];

        $this->View()->assign('sUserData', $customerData);
        $this->View()->assign(
            'userInfo',
            $this->container->get('shopware_account.store_front_greeting_service')->fetch()
        );
        $this->View()->assign('sUserLoggedIn', $sAdmin->sCheckUser());
        $this->View()->assign('sAction', $this->request->getActionName());
    }

    public function seminarsAction(): void
    {

        try {
            $destinationPage = (int)$this->Request()->get('sPage');
            $orderData = $this->accountService->getOrderedSeminars($destinationPage);

            $this->View()->assign('orders', $orderData['orderData']);
            $this->View()->assign('sNumberPages', $orderData['numberOfPages']);
            $this->View()->assign('sPages', $orderData['pages']);
        } catch (Exception $exception) {
            $this->pluginLogger->error('SeminarAccount', [
                'message' => $exception->getMessage()
            ]);
        }
    }

    public function accountDownloadsAction(): void
    {
        $downloads = [];

        try {
            $pluginSettings = $this->pluginDataService->getPluginSettingsAsArray(Shopware()->Shop()->getId());
            $customerFolderPath = (string) $pluginSettings[ConstantsProvider::CONFIG_CUSTOMER_DOWNLOAD_PATH];
            $downloads = $this->getDownloads($customerFolderPath, $this->customerNumber . '_');
        } catch (Exception $exception) {
            $this->pluginLogger->error('SeminarDownloads', [
                'message' => $exception->getMessage()
            ]);
        }

        $this->View()->assign('fvSeminarDownloads', $downloads);
    }
    

    public function seminarDownloadsAction(): void
    {
        $downloads = [];
        $bundleHash = (string) $this->Request()->getParam('bundleHash');

        try {
            $bundleConfiguration = $this->seminarCartService->getBundleConfigurationByOrderHash($bundleHash);
            if (empty($bundleConfiguration)) {
                return;
            }

            $entryArticle = $this->seminarCartService->getEntryArticleFromBundle($bundleConfiguration);
            if (empty($entryArticle)) {
                return;
            }

            $selection = json_decode((string) $entryArticle[ConstantsProvider::S_ORDER_ATTRIBUTES_SELECTION], true);
            if (!isset($selection['seminarNr'])) {
                return;
            }

            $seminarNr = (string) $selection['seminarNr'];
            if (empty($seminarNr)) {
                return;
            }

            $pluginSettings = $this->pluginDataService->getPluginSettingsAsArray(Shopware()->Shop()->getId());

            $customerFolderPath = (string) $pluginSettings[ConstantsProvider::CONFIG_CUSTOMER_DOWNLOAD_PATH];
            $seminarFolderPath = (string) $pluginSettings[ConstantsProvider::CONFIG_SEMINAR_DOWNLOAD_PATH];

            $downloads = $this->getDownloads($seminarFolderPath, $seminarNr . '_');
            $customerDownloads = $this->getDownloads($customerFolderPath, $this->customerNumber . '_' . $seminarNr . '_');

            $downloads = array_merge($downloads, $customerDownloads);

        } catch (Exception $exception) {
            $this->pluginLogger->error('SeminarDownloads', [
                'message' => $exception->getMessage()
            ]);
        }

        $this->View()->assign('fvSeminarDownloads', $downloads);
    }

    public function getDownloadAction(): void
    {
        try {
            $fileRealPath = $this->urlSafeB64Decode((string) $this->Request()->getParam('file', ''));
            if (empty($fileRealPath)) {
                return;
            }

            $filePathInfo = pathinfo($fileRealPath);
            if (!is_array($filePathInfo) || empty($filePathInfo)) {
                return;
            }

            $filename = (string) $filePathInfo['basename'];
            $mimeType = mime_content_type($fileRealPath);
            $fileSize = filesize($fileRealPath);

            header("Content-Type: $mimeType");
            header("Content-Length: $fileSize");
            header("Content-Disposition: attachment; filename=$filename");
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');

            readfile($fileRealPath);
            exit;
        } catch (Exception $exception) {
            $this->pluginLogger->error('getDownload', [
                'message' => $exception->getMessage()
            ]);
        }
    }

    private function getDownloads(string $folderPath, string $filenameStartWith): array
    {
        $downloads = [];

        if (empty($folderPath)) {
            return [];
        }

        if (str_ends_with($folderPath, "/")) {
            $folderPath = substr($folderPath, 0, -1);
        }

        $folderRealpath = realpath($folderPath);

        if (!$folderRealpath) {
            return [];
        }

        if (!is_dir($folderRealpath)) {
            return [];
        }

        $files = $this->fileHelper->dirToArray($folderRealpath);

        if (count($files) === 0) {
            return [];
        }

        foreach ($files as $file) {
            $fileRealPath = $folderRealpath . '/' . $file;
            if (!file_exists($fileRealPath)) {
                continue;
            }

            $filePathInfo = pathinfo($fileRealPath);
            $filename = (string) $filePathInfo['filename'];

            if (!$this->filenameMatches($filename, $filenameStartWith)) {
                continue;
            }

            $extension = strtolower((string) $filePathInfo['extension']);
            if (!in_array($extension, self::ALLOWED_DOWNLOAD_TYPES)) {
                continue;
            }

            $downloads[] = [
                'basename'     => $filePathInfo['basename'],
                'fileRealPath' => $this->urlSafeB64Encode($fileRealPath),
                'filesize'     => $this->fileHelper->getHumanFilesize(filesize($fileRealPath)),
            ];
        }

        return $downloads;
    }

    private function filenameMatches(string $filename, string $pattern): bool
    {
        if (str_starts_with($filename, $pattern)) {
            return true;
        }

        // Regex-Versuch: nur wenn der String ein gültiges Regex-Delimiter-Zeichen enthält
        if (@preg_match($pattern, $filename) === 1) {
            return true;
        }

        return false;
    }

    private function getForwardParameters(): array
    {
        if (!$this->Request()->getParam('sTarget') && !$this->Request()->getParam('sTargetAction')) {
            return [
                'sTarget' => $this->Request()->getControllerName(),
                'sTargetAction' => $this->Request()->getActionName(),
            ];
        }

        return [
            'sTarget' => $this->Request()->getParam('sTarget'),
            'sTargetAction' => $this->Request()->getParam('sTargetAction'),
        ];
    }

    private static function urlSafeB64Decode($input): string
    {
        $remainder = \strlen($input) % 4;
        if ($remainder) {
            $padlen = 4 - $remainder;
            $input .= \str_repeat('=', $padlen);
        }
        return \base64_decode(\strtr($input, '-_', '+/'));
    }

    private static function urlSafeB64Encode($input): string
    {
        return \str_replace('=', '', \strtr(\base64_encode($input), '+/', '-_'));
    }
}
