<?php

declare(strict_types=1);

namespace MauticPlugin\MauticLogokitBundle\EventListener;

use Mautic\LeadBundle\Event\LeadEvent;
use Mautic\LeadBundle\LeadEvents;
use Mautic\PluginBundle\Helper\IntegrationHelper;
use MauticPlugin\MauticLogokitBundle\Helper\LookupHelper;
use MauticPlugin\MauticLogokitBundle\Integration\LogokitIntegration;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Optionally auto-enriches contacts on create/update when auto_update is enabled.
 */
class LeadSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LookupHelper $lookupHelper,
        private ?IntegrationHelper $integrationHelper = null,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::LEAD_POST_SAVE => ['onLeadSave', 0],
        ];
    }

    public function onLeadSave(LeadEvent $event): void
    {
        $lead = $event->getLead();
        if ($lead === null || method_exists($lead, 'isAnonymous') && $lead->isAnonymous()) {
            return;
        }

        $integration = $this->getLogokitIntegration();
        if ($integration === null || !$integration->isPublished() || !$integration->shouldAutoUpdate()) {
            return;
        }

        $fields = $this->extractContactFields($lead);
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
        if ($this->integrationHelper === null) {
            return null;
        }

        $integration = $this->integrationHelper->getIntegrationObject(LogokitIntegration::NAME);

        return $integration instanceof LogokitIntegration ? $integration : null;
    }

    /**
     * @param object $lead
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
     * @param object $lead
     * @param array<string, mixed> $enrichment
     */
    private function applyEnrichment(object $lead, array $enrichment): void
    {
        $mapped = $this->lookupHelper->toMauticContactFields($enrichment);

        foreach ($mapped as $field => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            // Prefer setFieldValue if available (Mautic Lead entity)
            if (method_exists($lead, 'setFieldValue')) {
                $lead->setFieldValue($field, $value);
            }
        }

        // Optionally persist if the lead model is available later
        // For now we only mutate the in-memory entity; the caller (or a follow-up listener)
        // is responsible for saving if needed.
    }
}
