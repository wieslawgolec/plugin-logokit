<?php

declare(strict_types=1);

namespace Mautic\IntegrationsBundle\Integration\Interfaces;

use Mautic\PluginBundle\Integration\UnifiedIntegrationInterface;

if (!interface_exists(BasicInterface::class, false)) {
    interface BasicInterface extends UnifiedIntegrationInterface
    {
        public function getName(): string;

        public function getIcon(): string;
    }
}
