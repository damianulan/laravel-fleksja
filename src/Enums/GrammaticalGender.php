<?php

declare(strict_types=1);

namespace Fleksja\Enums;

enum GrammaticalGender: string
{
    /** Rodzaj męski. */
    case Masculine = 'masculine';

    /** Rodzaj żeński. */
    case Feminine = 'feminine';

    /** Rodzaj nijaki. */
    case Neuter = 'neuter';
}
