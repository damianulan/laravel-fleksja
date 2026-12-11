<?php

declare(strict_types=1);

namespace Fleksja\Contracts;

use Fleksja\Enums\GrammaticalCase;

interface DeclinationTransformer
{
    public function transform(string $name, GrammaticalCase $case): string;
}
