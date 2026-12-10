<?php

declare(strict_types=1);

// Standalone test bootstrap (no full Mautic required).
// mautic/core-lib is not on public Packagist; CI removes it and installs only
// the packages needed for unit tests (doctrine/dbal, phpunit, symfony/*).

require dirname(__DIR__) . '/vendor/autoload.php';

// Provide stub interfaces/classes so LogokitIntegration can implement the
// modern IntegrationsBundle interfaces during unit tests.
require __DIR__ . '/stubs/UnifiedIntegrationInterface.php';
require __DIR__ . '/stubs/Integration.php';
require __DIR__ . '/stubs/IntegrationInterface.php';
require __DIR__ . '/stubs/BasicInterface.php';
