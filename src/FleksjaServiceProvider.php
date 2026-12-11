<?php

declare(strict_types=1);

namespace Fleksja;

use Fleksja\Services\Base\GrammarService;
use Illuminate\Support\ServiceProvider;

final class FleksjaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(GrammarService::class);
    }

    public function boot(): void
    {
        //
    }
}
