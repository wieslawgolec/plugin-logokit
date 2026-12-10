<?php

declare(strict_types=1);

namespace MauticPlugin\MauticLogokitBundle\EventListener;

use MauticPlugin\MauticLogokitBundle\Helper\LookupHelper;
use MauticPlugin\MauticLogokitBundle\Integration\LogokitIntegration;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Optionally auto-enriches contacts on create/update when auto_update is enabled.
 *
 * Constructor arguments are intentionally loosely typed so the class remains
 * unit-testable without a full Mautic container.
 */
class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LookupHelper $lookupHelper,
        private ?object $integrationHelper = null,
    ) {
    }

    /** @return array<string, array{0: string, 1: int}> */
    public static function getSubscribedEvents(): array
    {
        $eventName = class_exists(\Mautic\LeadBundle\LeadEvents::class)
            ? \Mautic\LeadBundle\LeadEvents::LEAD_POST_SAVE
            : 'mautic.lead_post_save';

        return [
            $eventName => ['onLeadSave', 0],
        ];
    }

    public function onLeadSave(object $event): void
    {
        if (!method_exists($event, 'getLead')) {
            return;
        }

        $lead = $event->getLead();
        if ($lead === null) {
            return;
        }

        if (method_exists($lead, 'isAnonymous') && $lead->isAnonymous()) {
            return;
        }

        $integration = $this->getLogokitIntegration();
        if ($integration === null || !$integration->isPublished() || !$integration->shouldAutoUpdate()) {
            return;
        }

        $fields     = $this->extractContactFields($lead);
        $enrichment = $this->enrichIfNeeded($fields, true);

        if ($enrichment === null) {
            return;
        }

        $this->applyEnrichment($lead, $enrichment);
    }

    /**
     * @param array{email?: string, company?: string, website?: string} $fields
     * @return array<string, mixed>|null
     */
    public function enrichIfNeeded(array $fields, bool $autoUpdateEnabled): ?array
    {
        if (!$autoUpdateEnabled) {
            return null;
        }

        if (empty($fields['email']) && empty($fields['website']) && empty($fields['company'])) {
            return null;
        }

        return $this->lookupHelper->lookupContact($fields);
    }

    private function getLogokitIntegration(): ?LogokitIntegration
    {
        if ($this->integrationHelper === null || !method_exists($this->integrationHelper, 'getIntegrationObject')) {
            return null;
        }

        $integration = $this->integrationHelper->getIntegrationObject(LogokitIntegration::NAME);

        return $integration instanceof LogokitIntegration ? $integration : null;
    }

    /**
     * @return array{email?: string, company?: string, website?: string}
     */
    private function extractContactFields(object $lead): array
    {
        $fields = [];

        if (method_exists($lead, 'getEmail')) {
            $email = $lead->getEmail();
            if (is_string($email) && $email !== '') {
                $fields['email'] = $email;
            }
        }

        if (method_exists($lead, 'getFieldValue')) {
            $website = $lead->getFieldValue('website');
            if (is_string($website) && $website !== '') {
                $fields['website'] = $website;
            }

            $company = $lead->getFieldValue('company');
            if (is_string($company) && $company !== '') {
                $fields['company'] = $company;
            }
        }

        return $fields;
    }

    /**
     * @param array<string, mixed> $enrichment
     */
    private function applyEnrichment(object $lead, array $enrichment): void
    {
        $mapped = $this->lookupHelper->toMauticContactFields($enrichment);

        foreach ($mapped as $field => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            if (method_exists($lead, 'setFieldValue')) {
                $lead->setFieldValue($field, $value);
            }
        }
    }
}
