<?php

declare(strict_types=1);

namespace Fleksja;

use Fleksja\Services\Base\GrammarService;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;


final class FleksjaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/fleksja.php', 'fleksja');

        $this->app->singleton(GrammarService::class);
    }

    public function boot(Router $router): void
    {
        $this->publishes([
            __DIR__ . '/../config/fleksja.php' => config_path('fleksja.php'),
        ], 'fleksja');
    }
}
