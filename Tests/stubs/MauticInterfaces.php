<?php

declare(strict_types=1);

/**
 * Minimal stubs so unit tests can load classes that implement Mautic
 * integration interfaces without requiring the full Mautic codebase.
 *
 * These are only loaded when the real interfaces/classes are absent.
 */

if (!interface_exists(\Mautic\PluginBundle\Integration\UnifiedIntegrationInterface::class)) {
    interface_exists('never'); // no-op to satisfy static analysers

    eval <<<'PHP'
namespace Mautic\PluginBundle\Integration;
interface UnifiedIntegrationInterface
{
    public function getName(): string;
}
PHP;
}

if (!interface_exists(\Mautic\IntegrationsBundle\Integration\Interfaces\IntegrationInterface::class)) {
    eval <<<'PHP'
namespace Mautic\IntegrationsBundle\Integration\Interfaces;
use Mautic\PluginBundle\Entity\Integration;
use Mautic\PluginBundle\Integration\UnifiedIntegrationInterface;
interface IntegrationInterface extends UnifiedIntegrationInterface
{
    public function getName(): string;
    public function getDisplayName(): string;
    public function hasIntegrationConfiguration(): bool;
    public function getIntegrationConfiguration(): Integration;
    public function setIntegrationConfiguration(Integration $integration);
}
PHP;
}

if (!interface_exists(\Mautic\IntegrationsBundle\Integration\Interfaces\BasicInterface::class)) {
    eval <<<'PHP'
namespace Mautic\IntegrationsBundle\Integration\Interfaces;
use Mautic\PluginBundle\Integration\UnifiedIntegrationInterface;
interface BasicInterface extends UnifiedIntegrationInterface
{
    public function getName(): string;
    public function getIcon(): string;
}
PHP;
}

if (!class_exists(\Mautic\PluginBundle\Entity\Integration::class)) {
    eval <<<'PHP'
namespace Mautic\PluginBundle\Entity;
class Integration
{
    private ?string $name = null;
    private bool $isPublished = false;
    /** @var array<string, mixed> */
    private array $apiKeys = [];
    /** @var array<string, mixed> */
    private array $featureSettings = [];

    public function getName(): ?string { return $this->name; }
    public function setName($name): static { $this->name = (string) $name; return $this; }
    public function getIsPublished(): bool { return $this->isPublished; }
    public function setIsPublished($isPublished): static { $this->isPublished = (bool) $isPublished; return $this; }
    public function isPublished(): bool { return $this->isPublished; }
    /** @return array<string, mixed> */
    public function getApiKeys(): array { return $this->apiKeys; }
    /** @param array<string, mixed> $apiKeys */
    public function setApiKeys($apiKeys): static { $this->apiKeys = (array) $apiKeys; return $this; }
    /** @return array<string, mixed> */
    public function getFeatureSettings(): array { return $this->featureSettings; }
    /** @param array<string, mixed> $featureSettings */
    public function setFeatureSettings($featureSettings): static { $this->featureSettings = (array) $featureSettings; return $this; }
}
PHP;
}
