<?php

namespace Eminos\StatamicFavicons;

use Eminos\StatamicFavicons\Tags\Favicons;
use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    protected $tags = [
        Favicons::class,
    ];

    public function register(): void
    {
        parent::register();

        Favicons::register();
    }

    public function bootAddon(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/statamic-favicons.php', 'statamic-favicons');

        $this->publishes([
            __DIR__.'/../config/statamic-favicons.php' => config_path('statamic-favicons.php'),
        ], 'statamic-favicons-config');
    }
}
