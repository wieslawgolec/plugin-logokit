<?php

declare(strict_types=1);

namespace MauticPlugin\MauticLogokitBundle\EventListener;

use Mautic\LeadBundle\LeadEvents;
use MauticPlugin\MauticLogokitBundle\Helper\LookupHelper;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Optionally auto-enriches contacts on create/update when auto_update is enabled.
 */
class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LookupHelper $lookupHelper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::LEAD_POST_SAVE => ['onLeadSave', 0],
        ];
    }

    public function onLeadSave(/* \Mautic\LeadBundle\Event\LeadEvent $event */): void
    {
        // Implement auto-enrich logic here if needed.
        // Check plugin settings for auto_update, then call $this->lookupHelper->lookupContact(...).
    }
}
