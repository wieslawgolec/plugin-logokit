<?php

declare(strict_types=1);

namespace MauticPlugin\MauticLogokitBundle\Integration\Support;

use Mautic\IntegrationsBundle\Integration\Interfaces\ConfigFormAuthInterface;
use Mautic\IntegrationsBundle\Integration\Interfaces\ConfigFormFeatureSettingsInterface;
use Mautic\IntegrationsBundle\Integration\Interfaces\ConfigFormInterface;
use MauticPlugin\MauticLogokitBundle\Form\Type\ConfigAuthType;
use MauticPlugin\MauticLogokitBundle\Form\Type\ConfigFeaturesType;
use MauticPlugin\MauticLogokitBundle\Integration\LogokitIntegration;

/**
 * Provides the configuration UI for the LogoKit integration.
 * Tagged with mautic.config_integration so it appears under /s/integrations/config/Logokit.
 */
class ConfigSupport extends LogokitIntegration implements ConfigFormInterface, ConfigFormAuthInterface, ConfigFormFeatureSettingsInterface
{
    public function getConfigFormName(): ?string
    {
        return null;
    }

    public function getConfigFormContentTemplate(): ?string
    {
        return null;
    }

    public function getAuthConfigFormName(): string
    {
        return ConfigAuthType::class;
    }

    public function getFeatureSettingsConfigFormName(): string
    {
        return ConfigFeaturesType::class;
    }
}
