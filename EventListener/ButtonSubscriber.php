<?php

declare(strict_types=1);

namespace MauticPlugin\MauticLogokitBundle\EventListener;

use Mautic\CoreBundle\CoreEvents;
use Mautic\CoreBundle\Event\CustomButtonEvent;
use Mautic\PluginBundle\Helper\IntegrationHelper;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class ButtonSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private IntegrationHelper $integrationHelper,
        private TranslatorInterface $translator,
        private RouterInterface $router,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CoreEvents::VIEW_INJECT_CUSTOM_BUTTONS => ['injectViewButtons', 0],
        ];
    }

    public function injectViewButtons(CustomButtonEvent $event): void
    {
        $route = $event->getRoute();

        if (!str_starts_with($route, 'mautic_contact_') && !str_starts_with($route, 'mautic_company_')) {
            return;
        }

        $isBatch = str_contains($route, 'index') || str_contains($route, 'list');

        $button = $this->buildLookupButton($isBatch);
        if ($button !== null) {
            $event->addButton($button);
        }
    }

    /** @return array<string, mixed>|null */
    private function buildLookupButton(bool $isBatch = false): ?array
    {
        $integration = $this->integrationHelper->getIntegrationObject('Logokit');
        if ($integration === false || !$integration->isPublished()) {
            return null;
        }

        $action  = $isBatch ? 'batchLookup' : 'lookup';
        $caption = $this->translator->trans('mautic.plugin.logokit.button.caption');

        return [
            'attr' => [
                'class'       => 'btn btn-ghost btn-sm btn-nospin',
                'data-toggle' => 'ajaxmodal',
                'data-target' => '#MauticSharedModal',
                'data-header' => $caption,
                'href'        => $this->router->generate('mautic_plugin_logokit_action', [
                    'objectAction' => $action,
                ]),
            ],
            'btnText'   => $caption,
            'iconClass' => 'ri-search-line',
            'priority'  => 0,
        ];
    }
}
