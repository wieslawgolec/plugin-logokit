<?php

declare(strict_types=1);

namespace Mautic\PluginBundle\Integration;

interface UnifiedIntegrationInterface
{
    public function getName(): string;
}
