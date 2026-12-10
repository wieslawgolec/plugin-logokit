<?php

declare(strict_types=1);

// Standalone test bootstrap (no full Mautic required).
// mautic/core-lib is not on public Packagist; CI removes it and installs only
// the packages needed for unit tests (doctrine/dbal, phpunit, symfony/*).

require dirname(__DIR__) . '/vendor/autoload.php';

// Provide stub interfaces/classes so LogokitIntegration can implement the
// modern IntegrationsBundle interfaces during unit tests.
if (!interface_exists(\Mautic\PluginBundle\Integration\UnifiedIntegrationInterface::class)) {
    require __DIR__ . '/stubs/UnifiedIntegrationInterface.php';
}
if (!class_exists(\Mautic\PluginBundle\Entity\Integration::class)) {
    require __DIR__ . '/stubs/Integration.php';
}
if (!interface_exists(\Mautic\IntegrationsBundle\Integration\Interfaces\IntegrationInterface::class)) {
    require __DIR__ . '/stubs/IntegrationInterface.php';
}
if (!interface_exists(\Mautic\IntegrationsBundle\Integration\Interfaces\BasicInterface::class)) {
    require __DIR__ . '/stubs/BasicInterface.php';
}
