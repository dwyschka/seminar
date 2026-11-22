<?php

declare(strict_types=1);

namespace FvSeminar\Subscriber;

use Enlight\Event\SubscriberInterface;
use Enlight_Template_Manager;

class ControllerPath implements SubscriberInterface
{
    private Enlight_Template_Manager $template;

    public function __construct(Enlight_Template_Manager $template)
    {
        $this->template = $template;
    }

    public static function getSubscribedEvents(): array
    {
        return array(
            'Enlight_Controller_Dispatcher_ControllerPath_Backend_FvSeminarWaitingList' => 'onGetControllerPathBackend',
        );
    }

    public function onGetControllerPathBackend(\Enlight_Event_EventArgs $args): string
    {
        $this->template->addTemplateDir(__DIR__ . '/../Resources/views/');
        return __DIR__ . '/../Controllers/Backend/FvSeminarWaitingList.php';
    }
}
