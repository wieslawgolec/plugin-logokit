<?php

declare(strict_types=1);

namespace MauticPlugin\MauticLogokitBundle\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Injects "Lookup with LogoKit" buttons on Contact / Company list & detail views.
 *
 * Constructor arguments are intentionally loosely typed so the class remains
 * unit-testable without a full Mautic container.
 */
class ButtonSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private object $integrationHelper,
        private object $translator,
        private object $router,
    ) {
    }

    /** @return array<string, array{0: string, 1: int}> */
    public static function getSubscribedEvents(): array
    {
        $eventName = class_exists(\Mautic\CoreBundle\CoreEvents::class)
            ? \Mautic\CoreBundle\CoreEvents::VIEW_INJECT_CUSTOM_BUTTONS
            : 'mautic.core_on_view_inject_custom_buttons';

        return [
            $eventName => ['injectViewButtons', 0],
        ];
    }

    public function injectViewButtons(object $event): void
    {
        if (!method_exists($event, 'getRoute') || !method_exists($event, 'addButton')) {
            return;
        }

        $route = $event->getRoute();
        if (!is_string($route)) {
            return;
        }

        if (!str_starts_with($route, 'mautic_contact_') && !str_starts_with($route, 'mautic_company_')) {
            return;
        }

        $isBatch = str_contains($route, 'index') || str_contains($route, 'list');
        $button  = $this->buildLookupButton($isBatch);

        if ($button !== null) {
            $event->addButton($button);
        }
    }

    /**
     * Public helper used by unit tests and optionally by other callers.
     *
     * @return list<array<string, mixed>>
     */
    public function getAvailableButtons(string $route): array
    {
        $buttons = [];

        if (str_starts_with($route, 'mautic_contact_') || str_starts_with($route, 'mautic_company_')) {
            $btn = $this->buildLookupButton(
                str_contains($route, 'index') || str_contains($route, 'list')
            );
            if ($btn !== null) {
                $buttons[] = $btn;
            }
        }

        return $buttons;
    }

    /** @return array<string, mixed>|null */
    private function buildLookupButton(bool $isBatch = false): ?array
    {
        if (!method_exists($this->integrationHelper, 'getIntegrationObject')) {
            return null;
        }

        $integration = $this->integrationHelper->getIntegrationObject('Logokit');
        if ($integration === false || !method_exists($integration, 'isPublished') || !$integration->isPublished()) {
            return null;
        }

        $action  = $isBatch ? 'batchLookup' : 'lookup';
        $caption = method_exists($this->translator, 'trans')
            ? $this->translator->trans('mautic.plugin.logokit.button.caption')
            : 'Lookup with LogoKit';

        $href = method_exists($this->router, 'generate')
            ? $this->router->generate('mautic_plugin_logokit_action', ['objectAction' => $action])
            : '/s/logokit/' . $action;

        return [
            'attr' => [
                'class'       => 'btn btn-ghost btn-sm btn-nospin',
                'data-toggle' => 'ajaxmodal',
                'data-target' => '#MauticSharedModal',
                'data-header' => $caption,
                'href'        => $href,
            ],
            'btnText'   => $caption,
            'iconClass' => 'ri-search-line',
            'priority'  => 0,
        ];
    }
}
