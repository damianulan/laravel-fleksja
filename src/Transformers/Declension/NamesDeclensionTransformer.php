<?php

declare(strict_types=1);

namespace Fleksja\Transformers\Declension;

use Fleksja\Abstracts\AbstractDeclensionTransformer;
use Fleksja\Enums\GrammaticalCase;

final class NamesDeclensionTransformer extends AbstractDeclensionTransformer
{
    /**
     * Irregular and common given names. Forms: G, D, A, I, L, V.
     *
     * @var array<string, array{string, string, string, string, string, string}>
     */
    private const array GIVEN_NAMES = [
        'agnieszka' => ['agnieszki', 'agnieszce', 'agnieszkę', 'agnieszką', 'agnieszce', 'agnieszko'],
        'aleksandra' => ['aleksandry', 'aleksandrze', 'aleksandrę', 'aleksandrą', 'aleksandrze', 'aleksandro'],
        'alicja' => ['alicji', 'alicji', 'alicję', 'alicją', 'alicji', 'alicjo'],
        'ania' => ['ani', 'ani', 'anię', 'anią', 'ani', 'aniu'],
        'anna' => ['anny', 'annie', 'annę', 'anną', 'annie', 'anno'],
        'asia' => ['asi', 'asi', 'asię', 'asią', 'asi', 'asiu'],
        'barbara' => ['barbary', 'barbarze', 'barbarę', 'barbarą', 'barbarze', 'barbaro'],
        'basia' => ['basi', 'basi', 'basię', 'basią', 'basi', 'basiu'],
        'beata' => ['beaty', 'beacie', 'beatę', 'beatą', 'beacie', 'beato'],
        'dominika' => ['dominiki', 'dominice', 'dominikę', 'dominiką', 'dominice', 'dominiko'],
        'dorota' => ['doroty', 'dorocie', 'dorotę', 'dorotą', 'dorocie', 'doroto'],
        'elżbieta' => ['elżbiety', 'elżbiecie', 'elżbietę', 'elżbietą', 'elżbiecie', 'elżbieto'],
        'ewa' => ['ewy', 'ewie', 'ewę', 'ewą', 'ewie', 'ewo'],
        'gaja' => ['gai', 'gai', 'gaję', 'gają', 'gai', 'gaju'],
        'gosia' => ['gosi', 'gosi', 'gosię', 'gosią', 'gosi', 'gosiu'],
        'jadwiga' => ['jadwigi', 'jadwidze', 'jadwigę', 'jadwigą', 'jadwidze', 'jadwigo'],
        'joanna' => ['joanny', 'joannie', 'joannę', 'joanną', 'joannie', 'joanno'],
        'julia' => ['julii', 'julii', 'julię', 'julią', 'julii', 'julio'],
        'karolina' => ['karoliny', 'karolinie', 'karolinę', 'karoliną', 'karolinie', 'karolino'],
        'kaja' => ['kai', 'kai', 'kaję', 'kają', 'kai', 'kaju'],
        'kasia' => ['kasi', 'kasi', 'kasię', 'kasią', 'kasi', 'kasiu'],
        'katarzyna' => ['katarzyny', 'katarzynie', 'katarzynę', 'katarzyną', 'katarzynie', 'katarzyno'],
        'magdalena' => ['magdaleny', 'magdalenie', 'magdalenę', 'magdaleną', 'magdalenie', 'magdaleno'],
        'maja' => ['mai', 'mai', 'maję', 'mają', 'mai', 'maju'],
        'małgosia' => ['małgosi', 'małgosi', 'małgosię', 'małgosią', 'małgosi', 'małgosiu'],
        'małgorzata' => ['małgorzaty', 'małgorzacie', 'małgorzatę', 'małgorzatą', 'małgorzacie', 'małgorzato'],
        'maria' => ['marii', 'marii', 'marię', 'marią', 'marii', 'mario'],
        'marta' => ['marty', 'marcie', 'martę', 'martą', 'marcie', 'marto'],
        'monika' => ['moniki', 'monice', 'monikę', 'moniką', 'monice', 'moniko'],
        'natalia' => ['natalii', 'natalii', 'natalię', 'natalią', 'natalii', 'natalio'],
        'nadzieja' => ['nadziei', 'nadziei', 'nadzieję', 'nadzieją', 'nadziei', 'nadziejo'],
        'olga' => ['olgi', 'oldze', 'olgę', 'olgą', 'oldze', 'olgo'],
        'ola' => ['oli', 'oli', 'olę', 'olą', 'oli', 'olu'],
        'patrycja' => ['patrycji', 'patrycji', 'patrycję', 'patrycją', 'patrycji', 'patrycjo'],
        'teresa' => ['teresy', 'teresie', 'teresę', 'teresą', 'teresie', 'tereso'],
        'urszula' => ['urszuli', 'urszuli', 'urszulę', 'urszulą', 'urszuli', 'urszulo'],
        'zofia' => ['zofii', 'zofii', 'zofię', 'zofią', 'zofii', 'zofio'],
        'zosia' => ['zosi', 'zosi', 'zosię', 'zosią', 'zosi', 'zosiu'],

        'adam' => ['adama', 'adamowi', 'adama', 'adamem', 'adamie', 'adamie'],
        'aleksander' => ['aleksandra', 'aleksandrowi', 'aleksandra', 'aleksandrem', 'aleksandrze', 'aleksandrze'],
        'andrzej' => ['andrzeja', 'andrzejowi', 'andrzeja', 'andrzejem', 'andrzeju', 'andrzeju'],
        'antoni' => ['antoniego', 'antoniemu', 'antoniego', 'antonim', 'antonim', 'antoni'],
        'artur' => ['artura', 'arturowi', 'artura', 'arturem', 'arturze', 'arturze'],
        'kacper' => ['kacpra', 'kacprowi', 'kacpra', 'kacprem', 'kacprze', 'kacprze'],
        'dariusz' => ['dariusza', 'dariuszowi', 'dariusza', 'dariuszem', 'dariuszu', 'dariuszu'],
        'damian' => ['damiana', 'damianowi', 'damiana', 'damianem', 'damianie', 'damianie'],
        'grzegorz' => ['grzegorza', 'grzegorzowi', 'grzegorza', 'grzegorzem', 'grzegorzu', 'grzegorzu'],
        'ignacy' => ['ignacego', 'ignacemu', 'ignacego', 'ignacym', 'ignacym', 'ignacy'],
        'jacek' => ['jacka', 'jackowi', 'jacka', 'jackiem', 'jacku', 'jacku'],
        'jakub' => ['jakuba', 'jakubowi', 'jakuba', 'jakubem', 'jakubie', 'jakubie'],
        'jan' => ['jana', 'janowi', 'jana', 'janem', 'janie', 'janie'],
        'jerzy' => ['jerzego', 'jerzemu', 'jerzego', 'jerzym', 'jerzym', 'jerzy'],
        'karol' => ['karola', 'karolowi', 'karola', 'karolem', 'karolu', 'karolu'],
        'krzysztof' => ['krzysztofa', 'krzysztofowi', 'krzysztofa', 'krzysztofem', 'krzysztofie', 'krzysztofie'],
        'kuba' => ['kuby', 'kubie', 'kubę', 'kubą', 'kubie', 'kubo'],
        'łukasz' => ['łukasza', 'łukaszowi', 'łukasza', 'łukaszem', 'łukaszu', 'łukaszu'],
        'maciej' => ['macieja', 'maciejowi', 'macieja', 'maciejem', 'macieju', 'macieju'],
        'marek' => ['marka', 'markowi', 'marka', 'markiem', 'marku', 'marku'],
        'marcin' => ['marcina', 'marcinowi', 'marcina', 'marcinem', 'marcinie', 'marcinie'],
        'mateusz' => ['mateusza', 'mateuszowi', 'mateusza', 'mateuszem', 'mateuszu', 'mateuszu'],
        'michał' => ['michała', 'michałowi', 'michała', 'michałem', 'michale', 'michale'],
        'mieszko' => ['mieszka', 'mieszkowi', 'mieszka', 'mieszkiem', 'mieszku', 'mieszku'],
        'mikołaj' => ['mikołaja', 'mikołajowi', 'mikołaja', 'mikołajem', 'mikołaju', 'mikołaju'],
        'paweł' => ['pawła', 'pawłowi', 'pawła', 'pawłem', 'pawle', 'pawle'],
        'piotr' => ['piotra', 'piotrowi', 'piotra', 'piotrem', 'piotrze', 'piotrze'],
        'rafał' => ['rafała', 'rafałowi', 'rafała', 'rafałem', 'rafale', 'rafale'],
        'robert' => ['roberta', 'robertowi', 'roberta', 'robertem', 'robercie', 'robercie'],
        'stanisław' => ['stanisława', 'stanisławowi', 'stanisława', 'stanisławem', 'stanisławie', 'stanisławie'],
        'szymon' => ['szymona', 'szymonowi', 'szymona', 'szymonem', 'szymonie', 'szymonie'],
        'tadeusz' => ['tadeusza', 'tadeuszowi', 'tadeusza', 'tadeuszem', 'tadeuszu', 'tadeuszu'],
        'tomasz' => ['tomasza', 'tomaszowi', 'tomasza', 'tomaszem', 'tomaszu', 'tomaszu'],
        'wojciech' => ['wojciecha', 'wojciechowi', 'wojciecha', 'wojciechem', 'wojciechu', 'wojciechu'],
        'zbigniew' => ['zbigniewa', 'zbigniewowi', 'zbigniewa', 'zbigniewem', 'zbigniewie', 'zbigniewie'],
    ];

    /** @var list<string> */
    private const array MALE_NAMES_ENDING_A = ['barnaba', 'bonawentura', 'jarema', 'kosma', 'kuba', 'misza'];

    /** @var list<string> */
    private const array INDECLINABLE_FEMALE_NAMES = [
        'abigail', 'astrid', 'beatrycze', 'carmen', 'chloe', 'chloé', 'daisy', 'dolores',
        'doris', 'edith', 'emily', 'heidi', 'ines', 'inés', 'inez', 'ingrid', 'isabel',
        'karmen', 'karin', 'lili', 'liv', 'margot', 'marie', 'mercedes', 'miriam',
        'naomi', 'nel', 'nelly', 'nicole', 'noemi', 'pilar', 'rut', 'sarah', 'zoe', 'zoé',
    ];

    /** @var list<string> */
    private const array AMBIGUOUS_GIVEN_NAMES = ['nikita', 'sasza'];

    /** @var list<string> */
    private const array ADJECTIVAL_FEMALE_SURNAMES = [
        'cudna', 'dolna', 'drobna', 'dymna', 'górna', 'jasna', 'krótka', 'lekka',
        'leśna', 'nadolna', 'niska', 'polna', 'równa', 'słodka', 'wierna', 'wielka',
        'wolna', 'wysoka', 'zielona', 'zimna',
    ];

    /** @var array<string, array{string, string, string, string, string, string}> */
    private const array SURNAME_EXCEPTIONS = [
        'bieńko' => ['bieńka', 'bieńkowi', 'bieńka', 'bieńkiem', 'bieńku', 'bieńko'],
        'kopeć' => ['kopcia', 'kopciowi', 'kopcia', 'kopciem', 'kopciu', 'kopciu'],
        'mróz' => ['mroza', 'mrozowi', 'mroza', 'mrozem', 'mrozie', 'mrozie'],
        'orzeł' => ['orła', 'orłowi', 'orła', 'orłem', 'orle', 'orle'],
        'stępień' => ['stępnia', 'stępniowi', 'stępnia', 'stępniem', 'stępniu', 'stępniu'],
        'świder' => ['świdra', 'świdrowi', 'świdra', 'świdrem', 'świdrze', 'świdrze'],
        'wedel' => ['wedla', 'wedlowi', 'wedla', 'wedlem', 'wedlu', 'wedlu'],
        'wróbel' => ['wróbla', 'wróblowi', 'wróbla', 'wróblem', 'wróblu', 'wróblu'],
    ];

    public function transform(string $text, GrammaticalCase $case): string
    {
        if ($case === GrammaticalCase::Nominative || trim($text) === '') {
            return $text;
        }

        $parts = preg_split('/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return $text;
        }

        $first = $this->firstWordIndex($parts);
        if ($first === null) {
            return $text;
        }

        $female = $this->isFemale($parts, $first);
        $last = $this->lastWordIndex($parts);
        $parts[$first] = $this->declineGivenNameToken($parts[$first], $case, $female);

        foreach ($parts as $index => $part) {
            if ($index > $first && trim($part) !== '') {
                $middleName = $last !== null && $index < $last && ! $this->isSurnameParticle($part);
                $parts[$index] = ($middleName || $this->isKnownGivenName($part))
                    ? $this->declineGivenNameToken($part, $case, $female)
                    : $this->declineCompoundSurname($part, $case, $female);
            }
        }

        return implode('', $parts);
    }

    public function supports(string $text): bool
    {
        $parts = preg_split('/\s+/u', trim($text));

        if ($parts === false || count($parts) < 2) {
            return false;
        }

        [, $givenName] = $this->wordAffixes($parts[0]);
        $givenName = $this->lower($givenName);

        if (! $this->isKnownGivenNameValue($givenName)) {
            [, $surname] = $this->wordAffixes($parts[array_key_last($parts)]);

            return count($parts) === 2
                && preg_match('/(?:ski|cki|dzki|ska|cka|dzka)$/u', $this->lower($surname)) === 1;
        }

        if (count($parts) === 2) {
            return true;
        }

        foreach (array_slice($parts, 1, -1) as $middlePart) {
            [, $middleName] = $this->wordAffixes($middlePart);
            $middleName = $this->lower($middleName);

            if (! $this->isKnownGivenNameValue($middleName)
                && ! in_array($middleName, ['da', 'de', 'del', 'di', 'van', 'von'], true)) {
                return false;
            }
        }

        return true;
    }

    private function isKnownGivenNameValue(string $name): bool
    {
        return isset(self::GIVEN_NAMES[$name])
            || in_array($name, self::MALE_NAMES_ENDING_A, true)
            || in_array($name, self::INDECLINABLE_FEMALE_NAMES, true)
            || in_array($name, self::AMBIGUOUS_GIVEN_NAMES, true);
    }

    /** @param list<string> $parts */
    private function firstWordIndex(array $parts): ?int
    {
        foreach ($parts as $index => $part) {
            if ($this->containsLetter($part)) {
                return $index;
            }
        }

        return null;
    }

    /** @param list<string> $parts */
    private function lastWordIndex(array $parts): ?int
    {
        foreach (array_reverse($parts, true) as $index => $part) {
            if ($this->containsLetter($part)) {
                return $index;
            }
        }

        return null;
    }

    /** @param list<string> $parts */
    private function isFemale(array $parts, int $firstNameIndex): bool
    {
        [, $givenName] = $this->wordAffixes($parts[$firstNameIndex]);
        $name = $this->lower($givenName);

        if (in_array($name, self::MALE_NAMES_ENDING_A, true)) {
            return false;
        }

        if (in_array($name, self::INDECLINABLE_FEMALE_NAMES, true)) {
            return true;
        }

        $surnameHint = $this->surnameGenderHint($parts, $firstNameIndex);

        if (in_array($name, self::AMBIGUOUS_GIVEN_NAMES, true)) {
            return $surnameHint ?? false;
        }

        if ($this->endsWith($name, 'a')) {
            return true;
        }

        return $surnameHint ?? false;
    }

    /** @param list<string> $parts */
    private function surnameGenderHint(array $parts, int $firstNameIndex): ?bool
    {
        foreach (array_reverse($parts, true) as $index => $part) {
            if ($index <= $firstNameIndex || trim($part) === '') {
                continue;
            }

            [, $core] = $this->wordAffixes($part);
            $surname = $this->lower($core);

            if (preg_match('/(?:ska|cka|dzka)$/u', $surname) === 1) {
                return true;
            }

            if (preg_match('/(?:ski|cki|dzki)$/u', $surname) === 1) {
                return false;
            }
        }

        return null;
    }

    private function isKnownGivenName(string $token): bool
    {
        [, $core] = $this->wordAffixes($token);
        $name = $this->lower($core);

        return isset(self::GIVEN_NAMES[$name])
            || in_array($name, self::INDECLINABLE_FEMALE_NAMES, true)
            || in_array($name, self::MALE_NAMES_ENDING_A, true)
            || in_array($name, self::AMBIGUOUS_GIVEN_NAMES, true);
    }

    private function isSurnameParticle(string $token): bool
    {
        [, $core] = $this->wordAffixes($token);

        return in_array($this->lower($core), ['da', 'de', 'del', 'di', 'van', 'von'], true);
    }

    private function declineGivenNameToken(string $token, GrammaticalCase $case, bool $female): string
    {
        [$prefix, $name, $suffix] = $this->wordAffixes($token);

        return $prefix . $this->declineGivenName($name, $case, $female) . $suffix;
    }

    private function declineGivenName(string $name, GrammaticalCase $case, bool $female): string
    {
        $lower = $this->lower($name);
        if (in_array($lower, self::INDECLINABLE_FEMALE_NAMES, true)) {
            return $name;
        }

        if (isset(self::GIVEN_NAMES[$lower])) {
            return $this->copyCase(self::GIVEN_NAMES[$lower][$case->caseIndex()], $name);
        }

        $declined = $female
            ? $this->declineANoun($lower, $case, true)
            : $this->declineUnknownMaleName($lower, $case);

        return $this->copyCase($declined, $name);
    }

    private function declineUnknownMaleName(string $name, GrammaticalCase $case): string
    {
        if ($this->endsWith($name, 'a')) {
            return $this->declineANoun($name, $case, true);
        }

        if ($this->endsWith($name, 'o')) {
            $stem = mb_substr($name, 0, -1);

            return match ($case) {
                GrammaticalCase::Genitive, GrammaticalCase::Accusative => $stem . 'a',
                GrammaticalCase::Dative => $stem . 'owi',
                GrammaticalCase::Instrumental => $stem . 'iem',
                GrammaticalCase::Locative, GrammaticalCase::Vocative => $stem . 'u',
                default => $name,
            };
        }

        if ($this->endsWith($name, 'i') || $this->endsWith($name, 'y')) {
            $stem = mb_substr($name, 0, -1);

            return match ($case) {
                GrammaticalCase::Genitive, GrammaticalCase::Accusative => $stem . 'ego',
                GrammaticalCase::Dative => $stem . 'emu',
                GrammaticalCase::Instrumental, GrammaticalCase::Locative => $stem . 'ym',
                default => $name,
            };
        }

        return $this->declineConsonant($name, $case);
    }

    private function declineCompoundSurname(string $surname, GrammaticalCase $case, bool $female): string
    {
        if (! $this->containsLetter($surname)) {
            return $surname;
        }

        $parts = preg_split('/(-)/u', $surname, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return $surname;
        }

        foreach ($parts as $index => $part) {
            if ($part === '' || $part === '-' || in_array($this->lower($part), ['da', 'de', 'del', 'di', 'van', 'von'], true)) {
                continue;
            }

            [$prefix, $name, $suffix] = $this->wordAffixes($part);
            $declined = $female
                ? $this->declineFemaleSurname($name, $case)
                : $this->declineMaleSurname($name, $case);
            $parts[$index] = $prefix . $declined . $suffix;
        }

        return implode('', $parts);
    }

    private function declineFemaleSurname(string $surname, GrammaticalCase $case): string
    {
        $name = $this->lower($surname);
        if (! $this->endsWith($name, 'a')) {
            return $surname;
        }

        $adjectival = preg_match('/(?:ska|cka|dzka|owa)$/u', $name) === 1
            || in_array($name, self::ADJECTIVAL_FEMALE_SURNAMES, true);

        if ($adjectival) {
            $stem = mb_substr($name, 0, -1);
            $genitiveEnding = $this->endsWith($name, 'ka') ? 'iej' : 'ej';
            $declined = match ($case) {
                GrammaticalCase::Genitive, GrammaticalCase::Dative, GrammaticalCase::Locative => $stem . $genitiveEnding,
                GrammaticalCase::Accusative, GrammaticalCase::Instrumental => $stem . 'ą',
                default => $name,
            };
        } else {
            $declined = $this->declineANoun($name, $case, false);
        }

        return $this->copyCase($declined, $surname);
    }

    private function declineMaleSurname(string $surname, GrammaticalCase $case): string
    {
        $name = $this->lower($surname);
        if (isset(self::SURNAME_EXCEPTIONS[$name])) {
            return $this->copyCase(self::SURNAME_EXCEPTIONS[$name][$case->caseIndex()], $surname);
        }

        if (preg_match('/(?:ski|cki|dzki)$/u', $name) === 1) {
            $stem = mb_substr($name, 0, -1);
            $declined = match ($case) {
                GrammaticalCase::Genitive, GrammaticalCase::Accusative => $stem . 'iego',
                GrammaticalCase::Dative => $stem . 'iemu',
                GrammaticalCase::Instrumental, GrammaticalCase::Locative => $stem . 'im',
                default => $name,
            };

            return $this->copyCase($declined, $surname);
        }

        if ($this->endsWith($name, 'i') || $this->endsWith($name, 'y')) {
            $stem = mb_substr($name, 0, -1);
            $soft = $this->endsWith($name, 'i');
            $declined = match ($case) {
                GrammaticalCase::Genitive, GrammaticalCase::Accusative => $stem . ($soft ? 'iego' : 'ego'),
                GrammaticalCase::Dative => $stem . ($soft ? 'iemu' : 'emu'),
                GrammaticalCase::Instrumental, GrammaticalCase::Locative => $stem . ($soft ? 'im' : 'ym'),
                default => $name,
            };

            return $this->copyCase($declined, $surname);
        }

        if ($this->endsWith($name, 'e')) {
            $stem = mb_substr($name, 0, -1);
            $declined = match ($case) {
                GrammaticalCase::Genitive, GrammaticalCase::Accusative => $stem . 'ego',
                GrammaticalCase::Dative => $stem . 'emu',
                GrammaticalCase::Instrumental, GrammaticalCase::Locative => $stem . 'em',
                default => $name,
            };

            return $this->copyCase($declined, $surname);
        }

        if ($this->endsWith($name, 'a')) {
            return $this->copyCase($this->declineANoun($name, $case, false), $surname);
        }

        if ($this->endsWith($name, 'o')) {
            return $this->copyCase($this->declineOSurname($name, $case), $surname);
        }

        if ($this->endsWith($name, 'u')) {
            return $surname;
        }

        return $this->copyCase($this->declineConsonant($name, $case), $surname);
    }

    private function declineOSurname(string $name, GrammaticalCase $case): string
    {
        $stem = mb_substr($name, 0, -1);
        $soft = preg_match('/(?:ci|dzi|ji|li|ni|si|zi|ć|dź|j|l|ń|ś|ź)$/u', $stem) === 1;

        if ($case === GrammaticalCase::Vocative) {
            return $name;
        }

        if ($soft) {
            return match ($case) {
                GrammaticalCase::Genitive, GrammaticalCase::Accusative => $stem . 'a',
                GrammaticalCase::Dative => $stem . 'owi',
                GrammaticalCase::Instrumental => $stem . 'em',
                GrammaticalCase::Locative => $stem . 'u',
                default => $name,
            };
        }

        return $this->declineANoun($stem . 'a', $case, false);
    }

    private function declineConsonant(string $name, GrammaticalCase $case): string
    {
        return $this->declineConsonantNoun($name, $case, true, 'a');
    }
}
