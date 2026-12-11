<?php

declare(strict_types=1);

namespace Fleksja\Services\Base;

use Fleksja\Contracts\DeclensionTransformer;
use Fleksja\Services\Declension\DeclensionService;

class GrammarService implements DeclensionTransformer
{
    public function __construct(
        private DeclensionService $declension
    ) {}

    public function genitive(string $text): string
    {
        return $this->declension->transformWithType($text, __FUNCTION__);
    }

    public function dative(string $text): string
    {
        return $this->declension->transformWithType($text, __FUNCTION__);
    }

    public function accusative(string $text): string
    {
        return $this->declension->transformWithType($text, __FUNCTION__);
    }

    public function instrumental(string $text): string
    {
        return $this->declension->transformWithType($text, __FUNCTION__);
    }

    public function locative(string $text): string
    {
        return $this->declension->transformWithType($text, __FUNCTION__);
    }

    public function vocative(string $text): string
    {
        return $this->declension->transformWithType($text, __FUNCTION__);
    }
}
