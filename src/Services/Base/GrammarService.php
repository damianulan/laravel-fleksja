<?php

declare(strict_types=1);

namespace Fleksja\Services\Base;

use Fleksja\Contracts\DeclinationTransformer;
use Fleksja\Services\Declination\DeclinationService;

class GrammarService implements DeclinationTransformer
{
    public function __construct(
        private DeclinationService $declination
    ) {
    }

    public function genitive(string $text): string
    {
        return $this->declination->transformWithType($text, __FUNCTION__);
    }

    public function dative(string $text): string
    {
        return $this->declination->transformWithType($text, __FUNCTION__);
    }

    public function accusative(string $text): string
    {
        return $this->declination->transformWithType($text, __FUNCTION__);
    }

    public function instrumental(string $text): string
    {
        return $this->declination->transformWithType($text, __FUNCTION__);
    }

    public function locative(string $text): string
    {
        return $this->declination->transformWithType($text, __FUNCTION__);
    }

    public function vocative(string $text): string
    {
        return $this->declination->transformWithType($text, __FUNCTION__);
    }
}
