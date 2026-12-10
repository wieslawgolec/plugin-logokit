<?php

declare(strict_types=1);

namespace Mautic\IntegrationsBundle\Integration\Interfaces;

use Mautic\PluginBundle\Entity\Integration;
use Mautic\PluginBundle\Integration\UnifiedIntegrationInterface;

if (!interface_exists(IntegrationInterface::class, false)) {
    interface IntegrationInterface extends UnifiedIntegrationInterface
    {
        public function getName(): string;

        public function getDisplayName(): string;

        public function hasIntegrationConfiguration(): bool;

        public function getIntegrationConfiguration(): Integration;

        public function setIntegrationConfiguration(Integration $integration);
    }
}
