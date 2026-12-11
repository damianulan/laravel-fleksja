<?php

declare(strict_types=1);

namespace Fleksja\Enums;

enum GrammaticalCase: string
{
    /** Mianownik – kto? co? */
    case Nominative = 'nominative';

    /** Dopełniacz – kogo? czego? */
    case Genitive = 'genitive';

    /** Celownik – komu? czemu? */
    case Dative = 'dative';

    /** Biernik – kogo? co? */
    case Accusative = 'accusative';

    /** Narzędnik – z kim? z czym? */
    case Instrumental = 'instrumental';

    /** Miejscownik – o kim? o czym? */
    case Locative = 'locative';

    /** Wołacz – o! */
    case Vocative = 'vocative';

    public function caseIndex(): int
    {
        return match ($this) {
            self::Genitive => 0,
            self::Dative => 1,
            self::Accusative => 2,
            self::Instrumental => 3,
            self::Locative => 4,
            self::Vocative => 5,
            self::Nominative => throw new \LogicException('Nominative has no declined form.'),
        };
    }

    /**
     * @return self[]
     */
    public static function workingCases(): array
    {
        return [
            self::Genitive,
            self::Dative,
            self::Accusative,
            self::Instrumental,
            self::Locative,
            self::Vocative
        ];
    }

    /**
     * @return string[]
     */
    public static function workingValues(): array
    {
        return array_map(fn (self $case): string => $case->value, self::workingCases());
    }
}
