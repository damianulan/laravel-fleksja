<?php

declare(strict_types=1);

use Fleksja\Facades\Fleksja;

if (! function_exists('str_genitive')) {
    /**
     * Decline text into the genitive case (kogo? czego?).
     *
     * @param  string  $text  Text to decline.
     * @return string The declined text.
     */
    function str_genitive(string $text): string
    {
        return Fleksja::genitive($text);
    }
}

if (! function_exists('str_dative')) {
    /**
     * Decline text into the dative case (komu? czemu?).
     *
     * @param  string  $text  Text to decline.
     * @return string The declined text.
     */
    function str_dative(string $text): string
    {
        return Fleksja::dative($text);
    }
}

if (! function_exists('str_accusative')) {
    /**
     * Decline text into the accusative case (kogo? co?).
     *
     * @param  string  $text  Text to decline.
     * @return string The declined text.
     */
    function str_accusative(string $text): string
    {
        return Fleksja::accusative($text);
    }
}

if (! function_exists('str_instrumental')) {
    /**
     * Decline text into the instrumental case (z kim? z czym?).
     *
     * @param  string  $text  Text to decline.
     * @return string The declined text.
     */
    function str_instrumental(string $text): string
    {
        return Fleksja::instrumental($text);
    }
}

if (! function_exists('str_locative')) {
    /**
     * Decline text into the locative case (o kim? o czym?).
     *
     * @param  string  $text  Text to decline.
     * @return string The declined text.
     */
    function str_locative(string $text): string
    {
        return Fleksja::locative($text);
    }
}

if (! function_exists('str_vocative')) {
    /**
     * Decline text into the vocative case (o!).
     *
     * @param  string  $text  Text to decline.
     * @return string The declined text.
     */
    function str_vocative(string $text): string
    {
        return Fleksja::vocative($text);
    }
}
