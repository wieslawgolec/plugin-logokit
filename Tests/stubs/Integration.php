<?php

declare(strict_types=1);

namespace Mautic\PluginBundle\Entity;

if (!class_exists(Integration::class, false)) {
    class Integration
    {
        private ?string $name = null;
        private bool $isPublished = false;

        /** @var array<string, mixed> */
        private array $apiKeys = [];

        /** @var array<string, mixed> */
        private array $featureSettings = [];

        public function getName(): ?string
        {
            return $this->name;
        }

        public function setName($name): static
        {
            $this->name = (string) $name;

            return $this;
        }

        public function getIsPublished(): bool
        {
            return $this->isPublished;
        }

        public function setIsPublished($isPublished): static
        {
            $this->isPublished = (bool) $isPublished;

            return $this;
        }

        public function isPublished(): bool
        {
            return $this->isPublished;
        }

        /** @return array<string, mixed> */
        public function getApiKeys(): array
        {
            return $this->apiKeys;
        }

        /** @param array<string, mixed> $apiKeys */
        public function setApiKeys($apiKeys): static
        {
            $this->apiKeys = (array) $apiKeys;

            return $this;
        }

        /** @return array<string, mixed> */
        public function getFeatureSettings(): array
        {
            return $this->featureSettings;
        }

        /** @param array<string, mixed> $featureSettings */
        public function setFeatureSettings($featureSettings): static
        {
            $this->featureSettings = (array) $featureSettings;

            return $this;
        }
    }
}
