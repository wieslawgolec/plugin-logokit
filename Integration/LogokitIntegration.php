<?php

declare(strict_types=1);

namespace MauticPlugin\MauticLogokitBundle\Integration;

use Mautic\IntegrationsBundle\Integration\Interfaces\BasicInterface;
use Mautic\IntegrationsBundle\Integration\Interfaces\IntegrationInterface;
use Mautic\PluginBundle\Entity\Integration;

/**
 * LogoKit integration.
 *
 * Implements the modern IntegrationsBundle interfaces so it can be registered
 * via the mautic.basic_integration tag. The simple setters/getters remain so
 * the class stays unit-testable without a full Mautic container.
 */
class LogokitIntegration implements IntegrationInterface, BasicInterface
{
    public const NAME = 'Logokit';

    private bool $published = false;

    /** @var array<string, string> */
    private array $apiKeys = [
        'apitoken'         => '',
        'publishabletoken' => '',
    ];

    private bool $autoUpdate = false;

    private ?Integration $integrationConfiguration = null;

    public function getName(): string
    {
        return self::NAME;
    }

    public function getDisplayName(): string
    {
        return 'LogoKit (Clearbit replacement)';
    }

    public function getIcon(): string
    {
        return 'plugins/MauticLogokitBundle/Assets/img/logokit.png';
    }

    public function getPriority(): int
    {
        return 1;
    }

    /** @return string[] */
    public function getSupportedFeatures(): array
    {
        return [];
    }

    // --- IntegrationInterface configuration bridge ---

    public function hasIntegrationConfiguration(): bool
    {
        return $this->integrationConfiguration !== null;
    }

    public function getIntegrationConfiguration(): Integration
    {
        if ($this->integrationConfiguration === null) {
            // Fallback so callers never get a fatal when configuration has not been injected yet.
            $this->integrationConfiguration = new Integration();
            $this->integrationConfiguration->setName(self::NAME);
        }

        return $this->integrationConfiguration;
    }

    public function setIntegrationConfiguration(Integration $integration): void
    {
        $this->integrationConfiguration = $integration;
    }

    public function setIntegrationSettings(Integration $integration): void
    {
        $this->setIntegrationConfiguration($integration);
    }

    public function getIntegrationSettings(): ?Integration
    {
        return $this->hasIntegrationConfiguration() ? $this->getIntegrationConfiguration() : null;
    }

    // --- Simple API used by unit tests and internal code ---

    public function isPublished(): bool
    {
        if ($this->hasIntegrationConfiguration()) {
            return (bool) $this->getIntegrationConfiguration()->getIsPublished();
        }

        return $this->published;
    }

    public function setPublished(bool $published): self
    {
        $this->published = $published;

        return $this;
    }

    /** @return array<string, string> */
    public function getApiKeys(): array
    {
        if ($this->hasIntegrationConfiguration()) {
            $keys = $this->getIntegrationConfiguration()->getApiKeys();

            return is_array($keys) ? $keys : [];
        }

        return $this->apiKeys;
    }

    /** @param array<string, string> $keys */
    public function setApiKeys(array $keys): self
    {
        $this->apiKeys = array_merge($this->apiKeys, $keys);

        return $this;
    }

    public function getApiToken(): string
    {
        return (string) ($this->getApiKeys()['apitoken'] ?? '');
    }

    public function getPublishableToken(): string
    {
        return (string) ($this->getApiKeys()['publishabletoken'] ?? '');
    }

    public function shouldAutoUpdate(): bool
    {
        if ($this->hasIntegrationConfiguration()) {
            $settings = $this->getIntegrationConfiguration()->getFeatureSettings();

            return !empty($settings['auto_update']);
        }

        return $this->autoUpdate;
    }

    public function setAutoUpdate(bool $auto): self
    {
        $this->autoUpdate = $auto;

        return $this;
    }

    /** @return array<string, array<string, mixed>> */
    public function getFormSettings(): array
    {
        return [
            'apitoken' => [
                'label'    => 'mautic.plugin.logokit.apitoken',
                'required' => true,
                'type'     => 'password',
            ],
            'publishabletoken' => [
                'label'    => 'mautic.plugin.logokit.publishabletoken',
                'required' => false,
                'type'     => 'text',
            ],
            'auto_update' => [
                'label'    => 'mautic.plugin.logokit.auto_update',
                'required' => false,
                'type'     => 'yesno',
            ],
        ];
    }

    public function isConfigured(): bool
    {
        return $this->getApiToken() !== '';
    }
}
