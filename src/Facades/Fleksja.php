<?php

declare(strict_types=1);

namespace Fleksja\Facades;

use Illuminate\Support\Facades\Facade;

class Fleksja extends Facade
{
    /**
     * Get the registered name of the component.
     */
    public static function getFacadeAccessor(): string
    {
        return 'fleksja';
    }
}
