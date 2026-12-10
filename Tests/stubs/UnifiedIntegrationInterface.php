<?php

declare(strict_types=1);

namespace Mautic\PluginBundle\Integration;

if (!interface_exists(UnifiedIntegrationInterface::class, false)) {
    interface UnifiedIntegrationInterface
    {
        public function getName(): string;
    }
}
