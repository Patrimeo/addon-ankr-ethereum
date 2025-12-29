<?php

namespace Patrimeo\AddonAnkrEthereum;

use Patrimeo\Contracts\AddonRegistrar;
use Illuminate\Support\ServiceProvider;
use Patrimeo\AddonAnkrEthereum\AnkrEthereumDescriptor;

final class AnkrEthereumServiceProvider extends ServiceProvider
{

    public function boot(AddonRegistrar $addonRegistrar)
    {
        $addonRegistrar->register(new AnkrEthereumDescriptor());
    }
}
