<?php

declare(strict_types=1);

namespace Fleksja\Transformers\Declination\Declination;

use Fleksja\Abstracts\AbstractDeclinationTransformer;
use Fleksja\Enums\GrammaticalCase;
use Fleksja\Enums\GrammaticalGender;

final class SentenceDeclinationTransformer extends AbstractDeclinationTransformer
{
    /** @var list<string> */
    private const UNINFLECTED_TOKENS = [
        'a', 'albo', 'ale', 'ani', 'bez', 'bo', 'czy', 'dla', 'do', 'i', 'lub', 'na',
        'nad', 'o', 'od', 'oraz', 'po', 'pod', 'przed', 'przez', 'u', 'w', 'we', 'z', 'za', 'ze',
    ];

    /** @var list<string> */
    private const COMMON_FINITE_VERBS = [
        'badam', 'badamy', 'czytam', 'czytamy', 'jest', 'kocham', 'kochamy', 'lubię',
        'lubimy', 'mam', 'mamy', 'nienawidzę', 'nienawidzimy', 'oglądam', 'oglądamy',
        'opisuję', 'opisujemy', 'podziwiam', 'podziwiamy', 'poznaję', 'poznajemy',
        'są', 'widzę', 'widzimy', 'znam', 'znamy',
    ];

    public function __construct(
        private readonly WordDeclinationTransformer $words
    ) {}

    public function transform(string $text, GrammaticalCase $case): string
    {
        if ($case === GrammaticalCase::Nominative || trim($text) === '' || ! $this->containsLetter($text)) {
            return $text;
        }

        $parts = preg_split('/([\p{L}\'’]+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($parts === false) {
            return $text;
        }

        $headIndex = $this->findHeadIndex($parts);

        if ($headIndex === null) {
            return $text;
        }

        $head = $parts[$headIndex];
        $gender = $this->words->detectGender($head);
        $animate = $this->words->isAnimate($head);
        $parts[$headIndex] = $this->words->transform($head, $case);

        foreach ($parts as $index => $part) {
            if ($index === $headIndex || ! $this->containsLetter($part)) {
                continue;
            }

            $lower = $this->lower($part);

            if (in_array($lower, self::UNINFLECTED_TOKENS, true)) {
                continue;
            }

            if ($this->looksLikeAgreeingAdjective($lower, $gender)) {
                $declined = $this->declineAdjective($lower, $case, $gender, $animate);
                $parts[$index] = $this->copyCase($declined, $part);

                continue;
            }

            if ($this->words->isKnownNoun($part)) {
                $parts[$index] = $this->words->transform($part, $case);
            }
        }

        return implode('', $parts);
    }

    /** @param list<string> $parts */
    private function findHeadIndex(array $parts): ?int
    {
        // A known noun is a stronger signal than its position. This lets us skip
        // predicates in strings such as "nienawidzę historia naturalna".
        foreach ($parts as $index => $part) {
            if ($this->containsLetter($part) && $this->words->isKnownNoun($part)) {
                return $index;
            }
        }

        // For regular nouns outside the dictionary, use the first token which
        // does not look like a function word or a finite verb.
        foreach ($parts as $index => $part) {
            if (! $this->containsLetter($part)) {
                continue;
            }

            $lower = $this->lower($part);

            if (! in_array($lower, self::UNINFLECTED_TOKENS, true) && ! $this->looksLikeFiniteVerb($lower)) {
                return $index;
            }
        }

        return null;
    }

    private function looksLikeFiniteVerb(string $word): bool
    {
        if (in_array($word, self::COMMON_FINITE_VERBS, true)) {
            return true;
        }

        // First-person singular verbs commonly end in -ę. Known nouns such as
        // "imię" and "zwierzę" have already been selected in the first pass.
        return $this->endsWith($word, 'ę');
    }

    private function looksLikeAgreeingAdjective(string $word, GrammaticalGender $gender): bool
    {
        return match ($gender) {
            GrammaticalGender::Masculine => $this->endsWith($word, 'y') || $this->endsWith($word, 'i'),
            GrammaticalGender::Feminine => $this->endsWith($word, 'a'),
            GrammaticalGender::Neuter => $this->endsWith($word, 'e'),
        };
    }
}
