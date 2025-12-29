<?php

namespace Patrimeo\AddonAnkrEthereum;

use Composer\InstalledVersions;
use Patrimeo\Contracts\AddonDescriptor;
use Patrimeo\Contracts\Enums\Capability;
use Patrimeo\AddonAnkrEthereum\AnkrEthereumService;

final class AnkrEthereumDescriptor implements AddonDescriptor
{
    public function getKey(): string
    {
        return 'ankr-ethereum';
    }

    public function getCapability(): Capability
    {
        return Capability::ASSET_BALANCE;
    }

    public function getLabel(): string
    {
        return 'Ankr Ethereum';
    }

    public function getServiceClass(): string
    {
        return AnkrEthereumService::class;
    }

    public function getVersion(): string
    {
        return InstalledVersions::getPrettyVersion(
            'patrimeo/addon-ankr-ethereum'
        ) ?? 'dev';
    }

    public function getDefaultSettings(): array
    {
        return ['ankrApiKey' => null];
    }
}
