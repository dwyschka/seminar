<?php

declare(strict_types=1);

namespace FvSeminar;

use FvSeminar\Bootstrap\SetUp;
use Shopware\Components\Plugin;
use Shopware\Components\Plugin\Context\ActivateContext;
use Shopware\Components\Plugin\Context\DeactivateContext;
use Shopware\Components\Plugin\Context\InstallContext;
use Shopware\Components\Plugin\Context\UninstallContext;
use Shopware\Components\Plugin\Context\UpdateContext;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class FvSeminar extends Plugin
{
    public function install(InstallContext $context): void
    {
        parent::install($context);
        $this->getSetup()->install($context);
    }

    public function uninstall(UninstallContext $context): void
    {
        parent::uninstall($context);
        $this->getSetup()->uninstall($context);
    }

    public function update(UpdateContext $context): void
    {
        parent::update($context);
        $this->getSetup()->update($context);
    }

    public function activate(ActivateContext $context): void
    {
        parent::activate($context);
        $context->scheduleClearCache(InstallContext::CACHE_LIST_ALL);
    }

    public function deactivate(DeactivateContext $context): void
    {
        parent::deactivate($context);
        $context->scheduleClearCache(InstallContext::CACHE_LIST_ALL);
    }

    public function build(ContainerBuilder $container): void
    {
        $container->setParameter('fv_seminar.plugin_dir', $this->getPath());
        parent::build($container);
    }

    private function getSetup(): SetUp
    {
        return new Setup(
            $this,
            $this->container->get('shopware_attribute.crud_service'),
            $this->container->get('models'),
            $this->container->get('db'),
            $this->container->get('dbal_connection'),
            $this->container->get('kernel')->getLogDir()
        );
    }
}
