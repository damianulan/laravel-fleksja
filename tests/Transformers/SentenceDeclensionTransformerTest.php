<?php

declare(strict_types=1);

namespace Fleksja\Tests\Transformers;

use Fleksja\Contracts\DeclensionTransformer;
use Fleksja\Enums\GrammaticalCase;
use Fleksja\Transformers\Declension\SentenceDeclensionTransformer;
use Fleksja\Transformers\Declension\WordDeclensionTransformer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SentenceDeclensionTransformerTest extends TestCase
{
    #[DataProvider('sentences')]
    public function testItDeclinesNominalPhrases(
        string $sentence,
        GrammaticalCase $case,
        string $expected,
    ): void {
        self::assertSame($expected, $this->transformer()->transform($sentence, $case));
    }

    public function testItImplementsDeclensionTransformerContract(): void
    {
        self::assertInstanceOf(DeclensionTransformer::class, $this->transformer());
    }

    /** @return iterable<string, array{string, GrammaticalCase, string}> */
    public static function sentences(): iterable
    {
        yield 'nominative is unchanged' => ['Historia naturalna', GrammaticalCase::Nominative, 'Historia naturalna'];
        yield 'example genitive' => ['Historia naturalna', GrammaticalCase::Genitive, 'Historii naturalnej'];
        yield 'example dative' => ['Historia naturalna', GrammaticalCase::Dative, 'Historii naturalnej'];
        yield 'example accusative' => ['Historia naturalna', GrammaticalCase::Accusative, 'Historię naturalną'];
        yield 'example instrumental' => ['Historia naturalna', GrammaticalCase::Instrumental, 'Historią naturalną'];
        yield 'example locative' => ['Historia naturalna', GrammaticalCase::Locative, 'Historii naturalnej'];
        yield 'example vocative' => ['Historia naturalna', GrammaticalCase::Vocative, 'Historio naturalna'];
        yield 'finite verb before phrase is unchanged' => ['nienawidzę historia naturalna', GrammaticalCase::Genitive, 'nienawidzę historii naturalnej'];
        yield 'capitalised finite verb before phrase is unchanged' => ['Nienawidzę Historia Naturalna', GrammaticalCase::Genitive, 'Nienawidzę Historii Naturalnej'];

        yield 'masculine phrase' => ['dom rodzinny', GrammaticalCase::Genitive, 'domu rodzinnego'];
        yield 'masculine phrase dative' => ['dom rodzinny', GrammaticalCase::Dative, 'domowi rodzinnemu'];
        yield 'inanimate masculine accusative' => ['dom rodzinny', GrammaticalCase::Accusative, 'dom rodzinny'];
        yield 'animate masculine accusative' => ['kot domowy', GrammaticalCase::Accusative, 'kota domowego'];
        yield 'masculine instrumental agreement' => ['kot domowy', GrammaticalCase::Instrumental, 'kotem domowym'];
        yield 'adjective before masculine noun' => ['domowy kot', GrammaticalCase::Genitive, 'domowego kota'];
        yield 'known adjective is not mistaken for head noun' => ['dobra historia', GrammaticalCase::Genitive, 'dobrej historii'];

        yield 'feminine phrase' => ['książka kucharska', GrammaticalCase::Genitive, 'książki kucharskiej'];
        yield 'feminine accusative agreement' => ['książka kucharska', GrammaticalCase::Accusative, 'książkę kucharską'];
        yield 'neuter phrase' => ['okno panoramiczne', GrammaticalCase::Genitive, 'okna panoramicznego'];
        yield 'indeclinable neuter head' => ['muzeum narodowe', GrammaticalCase::Instrumental, 'muzeum narodowym'];

        yield 'two adjectives' => ['dom rodzinny drewniany', GrammaticalCase::Locative, 'domu rodzinnym drewnianym'];
        yield 'known coordinated nouns' => ['kot i pies', GrammaticalCase::Genitive, 'kota i psa'];
        yield 'preposition remains unchanged' => ['dom z ogrodem', GrammaticalCase::Genitive, 'domu z ogrodem'];

        yield 'capitalisation' => ['HISTORIA NATURALNA', GrammaticalCase::Genitive, 'HISTORII NATURALNEJ'];
        yield 'title case' => ['Historia Naturalna', GrammaticalCase::Genitive, 'Historii Naturalnej'];
        yield 'spacing and punctuation' => ['  „Historia   naturalna”. ', GrammaticalCase::Genitive, '  „Historii   naturalnej”. '];
        yield 'empty input' => ['', GrammaticalCase::Genitive, ''];
        yield 'punctuation-only input' => ['...', GrammaticalCase::Genitive, '...'];
        yield 'invalid UTF-8 input' => ["\xFF", GrammaticalCase::Genitive, "\xFF"];
    }

    private function transformer(): SentenceDeclensionTransformer
    {
        return new SentenceDeclensionTransformer(new WordDeclensionTransformer);
    }
}
