<?php

declare(strict_types=1);

namespace Fleksja\Abstracts;

use Fleksja\Contracts\DeclinationTransformer;
use Fleksja\Enums\GrammaticalCase;
use Fleksja\Enums\GrammaticalGender;

abstract class AbstractDeclinationTransformer implements DeclinationTransformer
{
    abstract public function transform(string $text, GrammaticalCase $case): string;

    public function genitive(string $text): string
    {
        return $this->transform($text, GrammaticalCase::Genitive);
    }

    public function dative(string $text): string
    {
        return $this->transform($text, GrammaticalCase::Dative);
    }

    public function accusative(string $text): string
    {
        return $this->transform($text, GrammaticalCase::Accusative);
    }

    public function instrumental(string $text): string
    {
        return $this->transform($text, GrammaticalCase::Instrumental);
    }

    public function locative(string $text): string
    {
        return $this->transform($text, GrammaticalCase::Locative);
    }

    public function vocative(string $text): string
    {
        return $this->transform($text, GrammaticalCase::Vocative);
    }

    protected function declineAdjective(
        string $word,
        GrammaticalCase $case,
        GrammaticalGender $gender,
        bool $animate = false,
    ): string {
        return match ($gender) {
            GrammaticalGender::Masculine => $this->declineMasculineAdjective($word, $case, $animate),
            GrammaticalGender::Feminine => $this->declineFeminineAdjective($word, $case),
            GrammaticalGender::Neuter => $this->declineNeuterAdjective($word, $case),
        };
    }

    protected function declineConsonantNoun(
        string $word,
        GrammaticalCase $case,
        bool $animate,
        string $genitiveEnding,
        string $dativeEnding = 'owi',
    ): string {
        $stem = preg_match('/[^aeiouyąęó]ek$/u', $word) === 1
            ? (string) preg_replace('/e([^e]*)k$/u', '$1k', $word)
            : $word;
        $obliqueStem = $this->softenFinalConsonant($stem);
        $hasSoftFinalConsonant = $obliqueStem !== $stem;
        $genitive = $obliqueStem . $genitiveEnding;

        return match ($case) {
            GrammaticalCase::Genitive => $genitive,
            GrammaticalCase::Dative => $obliqueStem . $dativeEnding,
            GrammaticalCase::Accusative => $animate ? $genitive : $word,
            GrammaticalCase::Instrumental => $obliqueStem . (preg_match('/[kg]$/u', $stem) === 1 ? 'iem' : 'em'),
            GrammaticalCase::Locative, GrammaticalCase::Vocative => $hasSoftFinalConsonant
                ? $obliqueStem . 'u'
                : $this->locativeStem($stem),
            default => $word,
        };
    }

    protected function declineANoun(
        string $name,
        GrammaticalCase $case,
        bool $doubleFinalI,
        ?bool $declineVocative = null,
    ): string {
        if (! $this->endsWith($name, 'a')) {
            return $name;
        }

        $stem = mb_substr($name, 0, -1);
        $declineVocative ??= $doubleFinalI;

        return match ($case) {
            GrammaticalCase::Genitive => $this->feminineGenitive($stem, $doubleFinalI),
            GrammaticalCase::Dative, GrammaticalCase::Locative => $this->feminineDative($stem, $doubleFinalI),
            GrammaticalCase::Accusative => $stem . 'ę',
            GrammaticalCase::Instrumental => $stem . 'ą',
            GrammaticalCase::Vocative => $declineVocative ? $stem . 'o' : $name,
            default => $name,
        };
    }

    protected function palatalise(string $stem): string
    {
        $replacements = [
            '/ch$/u' => 'sz', '/g$/u' => 'dz', '/k$/u' => 'c', '/t$/u' => 'ci',
            '/d$/u' => 'dzi', '/r$/u' => 'rz', '/ł$/u' => 'l', '/n$/u' => 'ni',
            '/s$/u' => 'si', '/z$/u' => 'zi', '/w$/u' => 'wi', '/f$/u' => 'fi',
            '/m$/u' => 'mi', '/p$/u' => 'pi', '/b$/u' => 'bi',
        ];

        foreach ($replacements as $pattern => $replacement) {
            if (preg_match($pattern, $stem) === 1) {
                return (string) preg_replace($pattern, $replacement, $stem);
            }
        }

        return $stem;
    }

    protected function softenFinalConsonant(string $stem): string
    {
        $replacements = [
            '/dź$/u' => 'dzi',
            '/ć$/u' => 'ci',
            '/ń$/u' => 'ni',
            '/ś$/u' => 'si',
            '/ź$/u' => 'zi',
        ];

        foreach ($replacements as $pattern => $replacement) {
            if (preg_match($pattern, $stem) === 1) {
                return (string) preg_replace($pattern, $replacement, $stem);
            }
        }

        return $stem;
    }

    protected function hasSoftFinalConsonant(string $word): bool
    {
        return $this->softenFinalConsonant($word) !== $word
            || preg_match('/(?:c|cz|dz|dż|sz|rz|ż)$/u', $word) === 1;
    }

    protected function locativeStem(string $stem): string
    {
        if (preg_match('/(?:c|cz|dz|dż|j|l|rz|sz|ż|ć|dź|ń|ś|ź|k|g|ch)$/u', $stem) === 1) {
            return $stem . 'u';
        }

        return $this->palatalise($stem) . 'e';
    }

    /** @return array{string, string, string} */
    protected function wordAffixes(string $value): array
    {
        $matched = preg_match('/^([^\p{L}]*)([\p{L}\'’]+)([^\p{L}]*)$/u', $value, $matches);

        if ($matched !== 1) {
            return ['', $value, ''];
        }

        return [$matches[1], $matches[2], $matches[3]];
    }

    protected function containsLetter(string $value): bool
    {
        return preg_match('/\p{L}/u', $value) === 1;
    }

    protected function lower(string $value): string
    {
        return mb_strtolower($value);
    }

    protected function upper(string $value): string
    {
        return mb_strtoupper($value);
    }

    protected function endsWith(string $value, string $suffix): bool
    {
        return $suffix === '' || mb_substr($value, -mb_strlen($suffix)) === $suffix;
    }

    protected function copyCase(string $declined, string $source): string
    {
        if ($source === $this->upper($source)) {
            return $this->upper($declined);
        }

        $sourceChars = preg_split('//u', $source, -1, PREG_SPLIT_NO_EMPTY);
        $resultChars = preg_split('//u', $declined, -1, PREG_SPLIT_NO_EMPTY);

        if ($sourceChars !== false && $sourceChars !== [] && $resultChars !== false && $resultChars !== []
            && $sourceChars[0] === $this->upper($sourceChars[0])) {
            $resultChars[0] = $this->upper($resultChars[0]);

            return implode('', $resultChars);
        }

        return $declined;
    }

    private function declineMasculineAdjective(string $word, GrammaticalCase $case, bool $animate): string
    {
        $stem = mb_substr($word, 0, -1);
        $soft = $this->endsWith($word, 'i');
        $genitive = $stem . ($soft ? 'iego' : 'ego');

        return match ($case) {
            GrammaticalCase::Genitive => $genitive,
            GrammaticalCase::Dative => $stem . ($soft ? 'iemu' : 'emu'),
            GrammaticalCase::Accusative => $animate ? $genitive : $word,
            GrammaticalCase::Instrumental, GrammaticalCase::Locative => $stem . ($soft ? 'im' : 'ym'),
            default => $word,
        };
    }

    private function declineFeminineAdjective(string $word, GrammaticalCase $case): string
    {
        $stem = mb_substr($word, 0, -1);
        $genitiveEnding = $this->endsWith($word, 'ka') ? 'iej' : 'ej';

        return match ($case) {
            GrammaticalCase::Genitive, GrammaticalCase::Dative, GrammaticalCase::Locative => $stem . $genitiveEnding,
            GrammaticalCase::Accusative, GrammaticalCase::Instrumental => $stem . 'ą',
            default => $word,
        };
    }

    private function declineNeuterAdjective(string $word, GrammaticalCase $case): string
    {
        $stem = mb_substr($word, 0, -1);
        $iStem = $this->endsWith($stem, 'i');

        return match ($case) {
            GrammaticalCase::Genitive => $stem . 'ego',
            GrammaticalCase::Dative => $stem . 'emu',
            GrammaticalCase::Instrumental, GrammaticalCase::Locative => $stem . ($iStem ? 'm' : 'ym'),
            default => $word,
        };
    }

    private function feminineGenitive(string $stem, bool $doubleFinalI): string
    {
        if ($this->endsWith($stem, 'i')) {
            return $stem . ($doubleFinalI ? 'i' : '');
        }

        return $stem . (preg_match('/(?:g|k|l|j)$/u', $stem) === 1 ? 'i' : 'y');
    }

    private function feminineDative(string $stem, bool $doubleFinalI): string
    {
        if ($this->endsWith($stem, 'i')) {
            return $stem . ($doubleFinalI ? 'i' : '');
        }

        if (preg_match('/(?:j|l)$/u', $stem) === 1) {
            return $stem . 'i';
        }

        if (preg_match('/(?:c|cz|dz|sz|rz|ż)$/u', $stem) === 1) {
            return $stem . 'y';
        }

        return $this->palatalise($stem) . 'e';
    }
}
