<?php

declare(strict_types=1);

namespace Fleksja\Tests\Services\Declination;

use Fleksja\Contracts\DeclinationTransformer;
use Fleksja\Enums\GrammaticalCase;
use Fleksja\Services\Declination\DeclinationService;
use Fleksja\Transformers\Declination\NamesDeclinationTransformer;
use Fleksja\Transformers\Declination\SentenceDeclinationTransformer;
use Fleksja\Transformers\Declination\WordDeclinationTransformer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

final class DeclinationServiceTest extends TestCase
{
    /** @param class-string<DeclinationTransformer> $expectedClass */
    #[DataProvider('texts')]
    public function testItSelectsTransformerForText(string $text, string $expectedClass): void
    {
        $service = new DeclinationService(
            new NamesDeclinationTransformer,
            new WordDeclinationTransformer,
            new SentenceDeclinationTransformer,
        );

        $method = new ReflectionMethod($service, 'getTransformer');
        $transformer = $method->invoke($service, $text);

        self::assertInstanceOf(DeclinationTransformer::class, $transformer);
        self::assertInstanceOf($expectedClass, $transformer);
    }

    #[DataProvider('transformations')]
    public function testItTransformsTextWithSelectedTransformer(
        string $text,
        GrammaticalCase $case,
        string $expected,
    ): void {
        $service = new DeclinationService(
            new NamesDeclinationTransformer,
            new WordDeclinationTransformer,
            new SentenceDeclinationTransformer,
        );

        self::assertSame($expected, $service->transform($text, $case));
    }

    /** @return iterable<string, array{string, class-string<DeclinationTransformer>}> */
    public static function texts(): iterable
    {
        yield 'single word' => ['kot', WordDeclinationTransformer::class];
        yield 'single word with punctuation' => ['(kot),', WordDeclinationTransformer::class];
        yield 'empty input' => ['', WordDeclinationTransformer::class];
        yield 'punctuation-only input' => ['...', WordDeclinationTransformer::class];
        yield 'invalid UTF-8' => ["\xFF", WordDeclinationTransformer::class];

        yield 'male full name' => ['Jan Kowalski', NamesDeclinationTransformer::class];
        yield 'female full name' => ['Anna Nowak', NamesDeclinationTransformer::class];
        yield 'lowercase full name' => ['jan kowalski', NamesDeclinationTransformer::class];
        yield 'independent female name' => ['Karmen Kowalska', NamesDeclinationTransformer::class];
        yield 'ambiguous given name' => ['Nikita Kowalski', NamesDeclinationTransformer::class];
        yield 'hyphenated surname' => ['Anna Nowak-Radziejowska', NamesDeclinationTransformer::class];
        yield 'unknown given name with gendered surname' => ['Xawery Kowalski', NamesDeclinationTransformer::class];
        yield 'two given names' => ['Jan Maria Kowalski', NamesDeclinationTransformer::class];

        yield 'nominal phrase' => ['Historia naturalna', SentenceDeclinationTransformer::class];
        yield 'lowercase nominal phrase' => ['historia naturalna', SentenceDeclinationTransformer::class];
        yield 'sentence with predicate' => ['nienawidzę historia naturalna', SentenceDeclinationTransformer::class];
        yield 'sentence beginning with a given name' => ['Jan lubi koty', SentenceDeclinationTransformer::class];
        yield 'coordinated words' => ['kot i pies', SentenceDeclinationTransformer::class];
    }

    /** @return iterable<string, array{string, GrammaticalCase, string}> */
    public static function transformations(): iterable
    {
        yield 'word' => ['kot', GrammaticalCase::Genitive, 'kota'];
        yield 'name' => ['Jan Kowalski', GrammaticalCase::Genitive, 'Jana Kowalskiego'];
        yield 'sentence' => ['nienawidzę historia naturalna', GrammaticalCase::Genitive, 'nienawidzę historii naturalnej'];
    }
}
