<?php

declare(strict_types=1);

namespace Fleksja\Contracts;

interface DeclinationTransformer
{
    /**
     * Declines the given text into the genitive case (kogo? czego?).
     */
    public function genitive(string $text): string;

    /**
     * Declines the given text into the dative case (komu? czemu?).
     */
    public function dative(string $text): string;

    /**
     * Declines the given text into the accusative case (kogo? co?).
     */
    public function accusative(string $text): string;

    /**
     * Declines the given text into the instrumental case (z kim? z czym?).
     */
    public function instrumental(string $text): string;

    /**
     * Declines the given text into the locative case (o kim? o czym?).
     */
    public function locative(string $text): string;

    /**
     * Declines the given text into the vocative case (o!).
     */
    public function vocative(string $text): string;
}
