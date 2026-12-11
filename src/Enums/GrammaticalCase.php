<?php

declare(strict_types=1);

namespace Fleksja\Enums;

enum GrammaticalCase: string
{
    case Nominative = 'nominative';
    case Genitive = 'genitive';
    case Dative = 'dative';
    case Accusative = 'accusative';
    case Instrumental = 'instrumental';
    case Locative = 'locative';
    case Vocative = 'vocative';
}
