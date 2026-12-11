<?php

declare(strict_types=1);

namespace Fleksja\Facades;

use Fleksja\Services\Base\GrammarService;
use Illuminate\Support\Facades\Facade;

/**
 * @mixin GrammarService
 */
class Fleksja extends Facade
{
    /**
     * Get the registered name of the component.
     */
    public static function getFacadeAccessor(): string
    {
        return GrammarService::class;
    }
}
