<?php

declare(strict_types=1);

namespace Fleksja\Tests;

use Fleksja\Facades\Fleksja;
use Fleksja\Services\Base\GrammarService;
use Fleksja\Services\Declension\DeclensionService;
use Fleksja\Transformers\Declension\NamesDeclensionTransformer;
use Fleksja\Transformers\Declension\SentenceDeclensionTransformer;
use Fleksja\Transformers\Declension\WordDeclensionTransformer;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class HelpersTest extends TestCase
{
    #[DataProvider('helpers')]
    public function testItDeclinesTextUsingHelper(
        string $function,
        string $text,
        string $expected,
    ): void {
        self::assertTrue(function_exists($function));
        self::assertSame($expected, $function($text));
    }

    /** @return iterable<string, array{string, string, string}> */
    public static function helpers(): iterable
    {
        yield 'genitive' => ['str_genitive', 'kot', 'kota'];
        yield 'dative' => ['str_dative', 'kot', 'kotu'];
        yield 'accusative' => ['str_accusative', 'kot', 'kota'];
        yield 'instrumental' => ['str_instrumental', 'kot', 'kotem'];
        yield 'locative' => ['str_locative', 'kot', 'kocie'];
        yield 'vocative' => ['str_vocative', 'kot', 'kocie'];
    }

    protected function setUp(): void
    {
        parent::setUp();

        $word = new WordDeclensionTransformer;
        $grammar = new GrammarService(new DeclensionService(
            new NamesDeclensionTransformer,
            $word,
            new SentenceDeclensionTransformer($word),
        ));
        $container = new Container;
        $container->instance(GrammarService::class, $grammar);

        Facade::setFacadeApplication($container);
    }

    protected function tearDown(): void
    {
        Fleksja::clearResolvedInstance(GrammarService::class);
        Facade::setFacadeApplication(null);

        parent::tearDown();
    }
}
