<?php

declare(strict_types=1);

namespace Fleksja\Tests\Transformers;

use Fleksja\Contracts\DeclinationTransformer;
use Fleksja\Enums\GrammaticalCase;
use Fleksja\Transformers\Declination\WordDeclinationTransformer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class WordDeclinationTransformerTest extends TestCase
{
    #[DataProvider('words')]
    public function testItDeclinesSingleWords(
        string $word,
        GrammaticalCase $case,
        string $expected,
    ): void {
        self::assertSame($expected, (new WordDeclinationTransformer)->transform($word, $case));
    }

    public function testItImplementsDeclinationTransformerContract(): void
    {
        self::assertInstanceOf(DeclinationTransformer::class, new WordDeclinationTransformer);
    }

    public function testTransformUsesTextAsNamedParameter(): void
    {
        self::assertSame(
            'kota',
            (new WordDeclinationTransformer)->transform(text: 'kot', case: GrammaticalCase::Genitive),
        );
    }

    /** @return iterable<string, array{string, GrammaticalCase, string}> */
    public static function words(): iterable
    {
        yield 'nominative' => ['kot', GrammaticalCase::Nominative, 'kot'];
        yield 'animate masculine genitive' => ['kot', GrammaticalCase::Genitive, 'kota'];
        yield 'animate masculine dative exception' => ['kot', GrammaticalCase::Dative, 'kotu'];
        yield 'animate masculine accusative' => ['kot', GrammaticalCase::Accusative, 'kota'];
        yield 'animate masculine locative' => ['kot', GrammaticalCase::Locative, 'kocie'];
        yield 'irregular animate stem' => ['pies', GrammaticalCase::Instrumental, 'psem'];
        yield 'soft consonant' => ['niedźwiedź', GrammaticalCase::Genitive, 'niedźwiedzia'];
        yield 'masculine a noun' => ['mężczyzna', GrammaticalCase::Dative, 'mężczyźnie'];

        yield 'inanimate accusative differs from genitive' => ['dom', GrammaticalCase::Accusative, 'dom'];
        yield 'inanimate u genitive' => ['dom', GrammaticalCase::Genitive, 'domu'];
        yield 'inanimate a genitive' => ['komputer', GrammaticalCase::Genitive, 'komputera'];
        yield 'fleeting e with u genitive' => ['zamek', GrammaticalCase::Genitive, 'zamku'];
        yield 'fleeting e with a genitive' => ['kubek', GrammaticalCase::Genitive, 'kubka'];
        yield 'vowel alternation' => ['stół', GrammaticalCase::Instrumental, 'stołem'];
        yield 'regular um word remains declinable' => ['szum', GrammaticalCase::Locative, 'szumie'];

        yield 'regular feminine a noun genitive' => ['kobieta', GrammaticalCase::Genitive, 'kobiety'];
        yield 'regular feminine a noun dative' => ['kobieta', GrammaticalCase::Dative, 'kobiecie'];
        yield 'regular feminine a noun accusative' => ['kobieta', GrammaticalCase::Accusative, 'kobietę'];
        yield 'regular feminine a noun vocative' => ['kobieta', GrammaticalCase::Vocative, 'kobieto'];
        yield 'feminine c stem' => ['praca', GrammaticalCase::Locative, 'pracy'];
        yield 'feminine ia stem does not duplicate i' => ['ziemia', GrammaticalCase::Genitive, 'ziemi'];
        yield 'irregular feminine noun' => ['ręka', GrammaticalCase::Dative, 'ręce'];
        yield 'feminine consonant noun' => ['noc', GrammaticalCase::Instrumental, 'nocą'];

        yield 'regular neuter o noun genitive' => ['okno', GrammaticalCase::Genitive, 'okna'];
        yield 'regular neuter o noun instrumental' => ['jabłko', GrammaticalCase::Instrumental, 'jabłkiem'];
        yield 'regular neuter o noun locative' => ['okno', GrammaticalCase::Locative, 'oknie'];
        yield 'regular neuter e noun' => ['morze', GrammaticalCase::Dative, 'morzu'];
        yield 'regular neuter ce noun' => ['serce', GrammaticalCase::Locative, 'sercu'];
        yield 'irregular neuter e-ogonek noun' => ['imię', GrammaticalCase::Genitive, 'imienia'];
        yield 'neuter stem alternation' => ['miasto', GrammaticalCase::Locative, 'mieście'];

        yield 'masculine adjective' => ['dobry', GrammaticalCase::Genitive, 'dobrego'];
        yield 'soft masculine adjective' => ['polski', GrammaticalCase::Dative, 'polskiemu'];
        yield 'feminine adjective' => ['dobra', GrammaticalCase::Genitive, 'dobrej'];
        yield 'neuter adjective' => ['dobre', GrammaticalCase::Instrumental, 'dobrym'];
        yield 'irregular hybrid declension' => ['sędzia', GrammaticalCase::Locative, 'sędzim'];

        yield 'indeclinable word' => ['muzeum', GrammaticalCase::Instrumental, 'muzeum'];
        yield 'another indeclinable word' => ['menu', GrammaticalCase::Genitive, 'menu'];
        yield 'capitalisation' => ['KOT', GrammaticalCase::Genitive, 'KOTA'];
        yield 'title case' => ['Kot', GrammaticalCase::Genitive, 'Kota'];
        yield 'punctuation' => ['(kot),', GrammaticalCase::Genitive, '(kota),'];
        yield 'surrounding whitespace' => ['  kot ', GrammaticalCase::Genitive, '  kota '];
        yield 'multiple words are outside transformer scope' => ['mały kot', GrammaticalCase::Genitive, 'mały kot'];
        yield 'punctuation-only input' => ['...', GrammaticalCase::Genitive, '...'];
        yield 'empty input' => ['', GrammaticalCase::Genitive, ''];
        yield 'invalid UTF-8' => ["\xFF", GrammaticalCase::Genitive, "\xFF"];
    }
}
