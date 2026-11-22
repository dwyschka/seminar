<?php

declare(strict_types=1);

namespace FvSeminar\Subscriber;

use Enlight\Event\SubscriberInterface;
use FvSeminar\Components\Article\ArticleHelper;
use FvSeminar\Services\Seminar\SeminarConfigFinder;
use FvSeminar\Structs\Seminar\Config\SeminarConfigStruct;
use Enlight_Controller_ActionEventArgs;

class Detail implements SubscriberInterface
{
    private ArticleHelper $articleHelper;
    private SeminarConfigFinder $seminarConfigFinder;

    public function __construct(ArticleHelper $articleHelper, SeminarConfigFinder $seminarConfigFinder)
    {
        $this->articleHelper = $articleHelper;
        $this->seminarConfigFinder = $seminarConfigFinder;
    }

    public static function getSubscribedEvents(): array
    {
        return array(
            'Enlight_Controller_Action_PostDispatchSecure_Frontend_Detail' => 'addEntryArticleConfig',
        );
    }

    public function addEntryArticleConfig(Enlight_Controller_ActionEventArgs $args): void
    {
        $view = $args->getSubject()->View();
        $actionName = strtolower($args->getRequest()->getActionName());
        if ($actionName !== 'index') {
            return;
        }

        $product = $view->getAssign('sArticle');
        $orderNumber = (string) $product['ordernumber'];
        $articleDetail = $this->articleHelper->getArticleDetail($orderNumber);

        if (null === $articleDetail) {
            return;
        }

        if (!$this->articleHelper->isEntryArticle($articleDetail)) {
            return;
        }

        $seminarConfig = $this->seminarConfigFinder->getConfigByNumber($orderNumber);
        if (null === $seminarConfig) {
            return;
        }

        $view->assign(SeminarConfigStruct::EXTENSION_NAME, $seminarConfig);
    }
}
