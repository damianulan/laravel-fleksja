<?php

declare(strict_types=1);

namespace Fleksja\Transformers\Declension;

use Fleksja\Abstracts\AbstractDeclensionTransformer;
use Fleksja\Enums\GrammaticalCase;
use Fleksja\Enums\GrammaticalGender;

final class WordDeclensionTransformer extends AbstractDeclensionTransformer
{
    /**
     * Lexemes whose gender, animacy or oblique stem cannot be inferred from spelling.
     * Forms: G, D, A, I, L, V.
     *
     * @var array<string, array{string, string, string, string, string, string}>
     */
    private const array WORDS = [
        // Masculine animate nouns.
        'brat' => ['brata', 'bratu', 'brata', 'bratem', 'bracie', 'bracie'],
        'chłopiec' => ['chłopca', 'chłopcu', 'chłopca', 'chłopcem', 'chłopcu', 'chłopcze'],
        'człowiek' => ['człowieka', 'człowiekowi', 'człowieka', 'człowiekiem', 'człowieku', 'człowieku'],
        'kot' => ['kota', 'kotu', 'kota', 'kotem', 'kocie', 'kocie'],
        'koń' => ['konia', 'koniowi', 'konia', 'koniem', 'koniu', 'koniu'],
        'lekarz' => ['lekarza', 'lekarzowi', 'lekarza', 'lekarzem', 'lekarzu', 'lekarzu'],
        'mężczyzna' => ['mężczyzny', 'mężczyźnie', 'mężczyznę', 'mężczyzną', 'mężczyźnie', 'mężczyzno'],
        'niedźwiedź' => ['niedźwiedzia', 'niedźwiedziowi', 'niedźwiedzia', 'niedźwiedziem', 'niedźwiedziu', 'niedźwiedziu'],
        'ojciec' => ['ojca', 'ojcu', 'ojca', 'ojcem', 'ojcu', 'ojcze'],
        'pan' => ['pana', 'panu', 'pana', 'panem', 'panu', 'panie'],
        'pies' => ['psa', 'psu', 'psa', 'psem', 'psie', 'psie'],
        'ptak' => ['ptaka', 'ptakowi', 'ptaka', 'ptakiem', 'ptaku', 'ptaku'],
        'student' => ['studenta', 'studentowi', 'studenta', 'studentem', 'studencie', 'studencie'],

        // Masculine inanimate nouns.
        'dom' => ['domu', 'domowi', 'dom', 'domem', 'domu', 'domu'],
        'klucz' => ['klucza', 'kluczowi', 'klucz', 'kluczem', 'kluczu', 'kluczu'],
        'komputer' => ['komputera', 'komputerowi', 'komputer', 'komputerem', 'komputerze', 'komputerze'],
        'kraj' => ['kraju', 'krajowi', 'kraj', 'krajem', 'kraju', 'kraju'],
        'kubek' => ['kubka', 'kubkowi', 'kubek', 'kubkiem', 'kubku', 'kubku'],
        'las' => ['lasu', 'lasowi', 'las', 'lasem', 'lesie', 'lesie'],
        'nóż' => ['noża', 'nożowi', 'nóż', 'nożem', 'nożu', 'nożu'],
        'pokój' => ['pokoju', 'pokojowi', 'pokój', 'pokojem', 'pokoju', 'pokoju'],
        'rok' => ['roku', 'rokowi', 'rok', 'rokiem', 'roku', 'roku'],
        'samochód' => ['samochodu', 'samochodowi', 'samochód', 'samochodem', 'samochodzie', 'samochodzie'],
        'stół' => ['stołu', 'stołowi', 'stół', 'stołem', 'stole', 'stole'],
        'telefon' => ['telefonu', 'telefonowi', 'telefon', 'telefonem', 'telefonie', 'telefonie'],
        'zamek' => ['zamku', 'zamkowi', 'zamek', 'zamkiem', 'zamku', 'zamku'],

        // Feminine nouns not following the productive -a paradigm.
        'dłoń' => ['dłoni', 'dłoni', 'dłoń', 'dłonią', 'dłoni', 'dłoni'],
        'kość' => ['kości', 'kości', 'kość', 'kością', 'kości', 'kości'],
        'krew' => ['krwi', 'krwi', 'krew', 'krwią', 'krwi', 'krwi'],
        'miłość' => ['miłości', 'miłości', 'miłość', 'miłością', 'miłości', 'miłości'],
        'mysz' => ['myszy', 'myszy', 'mysz', 'myszą', 'myszy', 'myszy'],
        'noc' => ['nocy', 'nocy', 'noc', 'nocą', 'nocy', 'nocy'],
        'nadzieja' => ['nadziei', 'nadziei', 'nadzieję', 'nadzieją', 'nadziei', 'nadziejo'],
        'noga' => ['nogi', 'nodze', 'nogę', 'nogą', 'nodze', 'nogo'],
        'ręka' => ['ręki', 'ręce', 'rękę', 'ręką', 'ręce', 'ręko'],
        'rzecz' => ['rzeczy', 'rzeczy', 'rzecz', 'rzeczą', 'rzeczy', 'rzeczy'],
        'twarz' => ['twarzy', 'twarzy', 'twarz', 'twarzą', 'twarzy', 'twarzy'],
        'wieś' => ['wsi', 'wsi', 'wieś', 'wsią', 'wsi', 'wsi'],
        'historia' => ['historii', 'historii', 'historię', 'historią', 'historii', 'historio'],

        // Neuter nouns with an irregular stem.
        'imię' => ['imienia', 'imieniu', 'imię', 'imieniem', 'imieniu', 'imię'],
        'krzesło' => ['krzesła', 'krzesłu', 'krzesło', 'krzesłem', 'krześle', 'krzesło'],
        'miasto' => ['miasta', 'miastu', 'miasto', 'miastem', 'mieście', 'miasto'],
        'radio' => ['radia', 'radiu', 'radio', 'radiem', 'radiu', 'radio'],
        'światło' => ['światła', 'światłu', 'światło', 'światłem', 'świetle', 'światło'],
        'zwierzę' => ['zwierzęcia', 'zwierzęciu', 'zwierzę', 'zwierzęciem', 'zwierzęciu', 'zwierzę'],

        // Common adjectives; their -a/-e forms overlap noun endings.
        'dobra' => ['dobrej', 'dobrej', 'dobrą', 'dobrą', 'dobrej', 'dobra'],
        'dobre' => ['dobrego', 'dobremu', 'dobre', 'dobrym', 'dobrym', 'dobre'],
        'duża' => ['dużej', 'dużej', 'dużą', 'dużą', 'dużej', 'duża'],
        'duże' => ['dużego', 'dużemu', 'duże', 'dużym', 'dużym', 'duże'],
        'mała' => ['małej', 'małej', 'małą', 'małą', 'małej', 'mała'],
        'małe' => ['małego', 'małemu', 'małe', 'małym', 'małym', 'małe'],
        'nowa' => ['nowej', 'nowej', 'nową', 'nową', 'nowej', 'nowa'],
        'nowe' => ['nowego', 'nowemu', 'nowe', 'nowym', 'nowym', 'nowe'],
        'stara' => ['starej', 'starej', 'starą', 'starą', 'starej', 'stara'],
        'stare' => ['starego', 'staremu', 'stare', 'starym', 'starym', 'stare'],

        // Other irregular words.
        'pani' => ['pani', 'pani', 'panią', 'panią', 'pani', 'pani'],
        'sędzia' => ['sędziego', 'sędziemu', 'sędziego', 'sędzią', 'sędzim', 'sędzio'],
    ];

    /** @var list<string> */
    private const array INDECLINABLE_WORDS = [
        'akwarium', 'centrum', 'forum', 'gimnazjum', 'hobby', 'jury', 'kakao', 'kiwi',
        'laboratorium', 'liceum', 'maksimum', 'menu', 'minimum', 'muzeum', 'referendum',
        'salami', 'spaghetti', 'stadium', 'tabu',
    ];

    /** @var list<string> */
    private const array ADJECTIVE_WORDS = [
        'dobra', 'dobre', 'duża', 'duże', 'mała', 'małe', 'nowa', 'nowe', 'stara', 'stare',
    ];

    /** @var list<string> */
    private const array FEMININE_WORDS = [
        'dłoń', 'historia', 'kość', 'krew', 'miłość', 'mysz', 'noc', 'nadzieja',
        'noga', 'ręka', 'rzecz', 'twarz', 'wieś',
    ];

    /** @var list<string> */
    private const array MASCULINE_A_WORDS = ['kierowca', 'kolega', 'mężczyzna', 'poeta', 'sędzia', 'tata'];

    /** @var list<string> */
    private const array NEUTER_WORDS = [
        'imię', 'krzesło', 'miasto', 'radio', 'światło', 'zwierzę',
    ];

    /** @var list<string> */
    private const array ANIMATE_WORDS = [
        'brat', 'chłopiec', 'człowiek', 'kierowca', 'kolega', 'kot', 'koń', 'lekarz',
        'mężczyzna', 'niedźwiedź', 'ojciec', 'pan', 'pies', 'poeta', 'ptak', 'sędzia',
        'student', 'tata',
    ];

    public function transform(string $text, GrammaticalCase $case): string
    {
        if ($case === GrammaticalCase::Nominative || trim($text) === '' || ! $this->containsLetter($text)) {
            return $text;
        }

        if (preg_match('/\s/u', trim($text)) === 1) {
            return $text;
        }

        [$prefix, $core, $suffix] = $this->wordAffixes($text);
        $name = $this->lower($core);

        if (isset(self::WORDS[$name])) {
            $declined = self::WORDS[$name][$case->caseIndex()];
        } elseif ($this->isIndeclinable($name)) {
            $declined = $name;
        } else {
            $declined = $this->declineRegularWord($name, $case);
        }

        return $prefix . $this->copyCase($declined, $core) . $suffix;
    }

    public function detectGender(string $word): GrammaticalGender
    {
        [, $core] = $this->wordAffixes($word);
        $word = $this->lower($core);

        if (in_array($word, self::MASCULINE_A_WORDS, true)) {
            return GrammaticalGender::Masculine;
        }

        if (in_array($word, self::FEMININE_WORDS, true) || $this->endsWith($word, 'a')) {
            return GrammaticalGender::Feminine;
        }

        if (in_array($word, self::NEUTER_WORDS, true)
            || $this->endsWith($word, 'o')
            || $this->endsWith($word, 'e')
            || $this->endsWith($word, 'ę')
            || in_array($word, self::INDECLINABLE_WORDS, true)) {
            return GrammaticalGender::Neuter;
        }

        return GrammaticalGender::Masculine;
    }

    public function isAnimate(string $word): bool
    {
        [, $core] = $this->wordAffixes($word);

        return in_array($this->lower($core), self::ANIMATE_WORDS, true);
    }

    public function hasLexeme(string $word): bool
    {
        [, $core] = $this->wordAffixes($word);
        $word = $this->lower($core);

        return isset(self::WORDS[$word]) || in_array($word, self::INDECLINABLE_WORDS, true);
    }

    public function isKnownNoun(string $word): bool
    {
        [, $core] = $this->wordAffixes($word);
        $word = $this->lower($core);

        return (isset(self::WORDS[$word]) && ! in_array($word, self::ADJECTIVE_WORDS, true))
            || in_array($word, self::INDECLINABLE_WORDS, true);
    }

    private function isIndeclinable(string $word): bool
    {
        return in_array($word, self::INDECLINABLE_WORDS, true);
    }

    private function declineRegularWord(string $word, GrammaticalCase $case): string
    {
        if ($this->endsWith($word, 'a')) {
            return $this->declineANoun($word, $case, false, true);
        }

        if ($this->endsWith($word, 'o')) {
            return $this->declineNeuterO($word, $case);
        }

        if ($this->endsWith($word, 'e')) {
            return $this->declineNeuterE($word, $case);
        }

        if ($this->endsWith($word, 'i') || $this->endsWith($word, 'y')) {
            return $this->declineAdjective($word, $case, GrammaticalGender::Masculine);
        }

        if ($this->endsWith($word, 'ę')) {
            return $word;
        }

        return $this->declineInanimateConsonantNoun($word, $case);
    }

    private function declineNeuterO(string $word, GrammaticalCase $case): string
    {
        $stem = mb_substr($word, 0, -1);

        return match ($case) {
            GrammaticalCase::Genitive => $stem . 'a',
            GrammaticalCase::Dative => $stem . 'u',
            GrammaticalCase::Accusative, GrammaticalCase::Vocative => $word,
            GrammaticalCase::Instrumental => $stem . (preg_match('/[kg]$/u', $stem) === 1 ? 'iem' : 'em'),
            GrammaticalCase::Locative => $this->locativeStem($stem),
            default => $word,
        };
    }

    private function declineNeuterE(string $word, GrammaticalCase $case): string
    {
        $stem = mb_substr($word, 0, -1);

        return match ($case) {
            GrammaticalCase::Genitive => $stem . 'a',
            GrammaticalCase::Dative, GrammaticalCase::Locative => $stem . 'u',
            GrammaticalCase::Accusative, GrammaticalCase::Vocative => $word,
            GrammaticalCase::Instrumental => $stem . 'em',
            default => $word,
        };
    }

    private function declineInanimateConsonantNoun(string $word, GrammaticalCase $case): string
    {
        $genitiveEnding = $this->hasSoftFinalConsonant($word) ? 'a' : 'u';

        return $this->declineConsonantNoun($word, $case, false, $genitiveEnding);
    }
}
