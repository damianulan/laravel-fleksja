<?php

declare(strict_types=1);

namespace Fleksja\Tests\Services\Declension;

use Fleksja\Contracts\DeclensionTransformer;
use Fleksja\Enums\GrammaticalCase;
use Fleksja\Services\Declension\DeclensionService;
use Fleksja\Transformers\Declension\NamesDeclensionTransformer;
use Fleksja\Transformers\Declension\SentenceDeclensionTransformer;
use Fleksja\Transformers\Declension\WordDeclensionTransformer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

final class DeclensionServiceTest extends TestCase
{
    /** @param class-string<DeclensionTransformer> $expectedClass */
    #[DataProvider('texts')]
    public function testItSelectsTransformerForText(string $text, string $expectedClass): void
    {
        $service = $this->service();

        $method = new ReflectionMethod($service, 'getTransformer');
        $transformer = $method->invoke($service, $text);

        self::assertInstanceOf(DeclensionTransformer::class, $transformer);
        self::assertInstanceOf($expectedClass, $transformer);
    }

    #[DataProvider('transformations')]
    public function testItTransformsTextWithSelectedTransformer(
        string $text,
        GrammaticalCase $case,
        string $expected,
    ): void {
        self::assertSame($expected, $this->service()->transformWithType($text, $case->value));
    }

    /** @return iterable<string, array{string, class-string<DeclensionTransformer>}> */
    public static function texts(): iterable
    {
        yield 'single word' => ['kot', WordDeclensionTransformer::class];
        yield 'single word with punctuation' => ['(kot),', WordDeclensionTransformer::class];
        yield 'empty input' => ['', WordDeclensionTransformer::class];
        yield 'punctuation-only input' => ['...', WordDeclensionTransformer::class];
        yield 'invalid UTF-8' => ["\xFF", WordDeclensionTransformer::class];

        yield 'male full name' => ['Jan Kowalski', NamesDeclensionTransformer::class];
        yield 'female full name' => ['Anna Nowak', NamesDeclensionTransformer::class];
        yield 'lowercase full name' => ['jan kowalski', NamesDeclensionTransformer::class];
        yield 'independent female name' => ['Karmen Kowalska', NamesDeclensionTransformer::class];
        yield 'ambiguous given name' => ['Nikita Kowalski', NamesDeclensionTransformer::class];
        yield 'hyphenated surname' => ['Anna Nowak-Radziejowska', NamesDeclensionTransformer::class];
        yield 'unknown given name with gendered surname' => ['Xawery Kowalski', NamesDeclensionTransformer::class];
        yield 'two given names' => ['Jan Maria Kowalski', NamesDeclensionTransformer::class];

        yield 'nominal phrase' => ['Historia naturalna', SentenceDeclensionTransformer::class];
        yield 'lowercase nominal phrase' => ['historia naturalna', SentenceDeclensionTransformer::class];
        yield 'sentence with predicate' => ['nienawidzę historia naturalna', SentenceDeclensionTransformer::class];
        yield 'sentence beginning with a given name' => ['Jan lubi koty', SentenceDeclensionTransformer::class];
        yield 'coordinated words' => ['kot i pies', SentenceDeclensionTransformer::class];
    }

    /** @return iterable<string, array{string, GrammaticalCase, string}> */
    public static function transformations(): iterable
    {
        yield 'word' => ['kot', GrammaticalCase::Genitive, 'kota'];
        yield 'name' => ['Jan Kowalski', GrammaticalCase::Genitive, 'Jana Kowalskiego'];
        yield 'sentence' => ['nienawidzę historia naturalna', GrammaticalCase::Genitive, 'nienawidzę historii naturalnej'];
    }

    private function service(): DeclensionService
    {
        $word = new WordDeclensionTransformer;

        return new DeclensionService(
            new NamesDeclensionTransformer,
            $word,
            new SentenceDeclensionTransformer($word),
        );
    }
}
