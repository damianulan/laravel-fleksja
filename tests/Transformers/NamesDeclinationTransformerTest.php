<?php

declare(strict_types=1);

namespace Fleksja\Tests\Transformers;

use Fleksja\Enums\GrammaticalCase;
use Fleksja\Transformers\Declination\NamesDeclinationTransformer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NamesDeclinationTransformerTest extends TestCase
{
    #[DataProvider('names')]
    public function testItDeclinesFullPolishNames(
        string $name,
        GrammaticalCase $case,
        string $expected,
    ): void {
        self::assertSame($expected, (new NamesDeclinationTransformer)->transform($name, $case));
    }

    /** @return iterable<string, array{string, GrammaticalCase, string}> */
    public static function names(): iterable
    {
        yield 'nominative is unchanged' => ['Jan Kowalski', GrammaticalCase::Nominative, 'Jan Kowalski'];
        yield 'male adjective genitive' => ['Jan Kowalski', GrammaticalCase::Genitive, 'Jana Kowalskiego'];
        yield 'male adjective dative' => ['Jan Kowalski', GrammaticalCase::Dative, 'Janowi Kowalskiemu'];
        yield 'male adjective instrumental' => ['Jan Kowalski', GrammaticalCase::Instrumental, 'Janem Kowalskim'];
        yield 'female adjective genitive' => ['Anna Kowalska', GrammaticalCase::Genitive, 'Anny Kowalskiej'];
        yield 'female adjective accusative' => ['Anna Kowalska', GrammaticalCase::Accusative, 'Annę Kowalską'];
        yield 'female adjective instrumental' => ['Anna Kowalska', GrammaticalCase::Instrumental, 'Anną Kowalską'];
        yield 'male consonant surname' => ['Piotr Nowak', GrammaticalCase::Instrumental, 'Piotrem Nowakiem'];
        yield 'female consonant surname is indeclinable' => ['Maria Nowak', GrammaticalCase::Instrumental, 'Marią Nowak'];
        yield 'noun surname borne by man' => ['Tomasz Wrona', GrammaticalCase::Dative, 'Tomaszowi Wronie'];
        yield 'noun surname borne by woman' => ['Katarzyna Wrona', GrammaticalCase::Genitive, 'Katarzyny Wrony'];
        yield 'soft noun surname' => ['Anna Kulesza', GrammaticalCase::Dative, 'Annie Kuleszy'];
        yield 'nia surname does not duplicate i' => ['Anna Kania', GrammaticalCase::Genitive, 'Anny Kani'];
        yield 'ia given name duplicates i' => ['Sylwia Nowak', GrammaticalCase::Genitive, 'Sylwii Nowak'];
        yield 'hard o surname' => ['Jan Kościuszko', GrammaticalCase::Locative, 'Janie Kościuszce'];
        yield 'soft o surname' => ['Jan Pazio', GrammaticalCase::Genitive, 'Jana Pazia'];
        yield 'soft o dictionary exception' => ['Jan Bieńko', GrammaticalCase::Instrumental, 'Janem Bieńkiem'];
        yield 'dź genitive uses dzi stem' => ['Jan Niedźwiedź', GrammaticalCase::Genitive, 'Jana Niedźwiedzia'];
        yield 'dź dative uses dzi stem' => ['Jan Niedźwiedź', GrammaticalCase::Dative, 'Janowi Niedźwiedziowi'];
        yield 'dź accusative uses dzi stem' => ['Jan Niedźwiedź', GrammaticalCase::Accusative, 'Jana Niedźwiedzia'];
        yield 'dź instrumental uses dzi stem' => ['Jan Niedźwiedź', GrammaticalCase::Instrumental, 'Janem Niedźwiedziem'];
        yield 'dź locative uses dzi stem' => ['Jan Niedźwiedź', GrammaticalCase::Locative, 'Janie Niedźwiedziu'];
        yield 'dź vocative uses dzi stem' => ['Jan Niedźwiedź', GrammaticalCase::Vocative, 'Janie Niedźwiedziu'];
        yield 'ć ending uses ci stem' => ['Jan Zięć', GrammaticalCase::Genitive, 'Jana Zięcia'];
        yield 'ń ending uses ni stem' => ['Jan Leń', GrammaticalCase::Locative, 'Janie Leniu'];
        yield 'ś ending uses si stem' => ['Jan Ryś', GrammaticalCase::Instrumental, 'Janem Rysiem'];
        yield 'ź ending uses zi stem' => ['Jan Kuź', GrammaticalCase::Dative, 'Janowi Kuziowi'];
        yield 'fleeting e' => ['Jacek Pasek', GrammaticalCase::Genitive, 'Jacka Paska'];
        yield 'vowel alternation exception' => ['Marek Mróz', GrammaticalCase::Locative, 'Marku Mrozie'];
        yield 'hyphenated female surname' => ['Anna Nowak-Radziejowska', GrammaticalCase::Genitive, 'Anny Nowak-Radziejowskiej'];
        yield 'spacing is preserved' => ['  Jan   Kowalski ', GrammaticalCase::Genitive, '  Jana   Kowalskiego '];
        yield 'capitalisation is preserved' => ['JAN KOWALSKI', GrammaticalCase::Genitive, 'JANA KOWALSKIEGO'];
        yield 'lower case is preserved' => ['jan kowalski', GrammaticalCase::Genitive, 'jana kowalskiego'];
        yield 'empty input is unchanged' => ['', GrammaticalCase::Dative, ''];
        yield 'Beatrycze is feminine but indeclinable' => ['Beatrycze Kowalska', GrammaticalCase::Genitive, 'Beatrycze Kowalskiej'];
        yield 'Karmen is feminine but indeclinable' => ['Karmen Kowalska', GrammaticalCase::Instrumental, 'Karmen Kowalską'];
        yield 'Karmen with a neutral surname' => ['Karmen Nowak', GrammaticalCase::Genitive, 'Karmen Nowak'];
        yield 'Miriam with a noun surname' => ['Miriam Wrona', GrammaticalCase::Dative, 'Miriam Wronie'];
        yield 'Nel is feminine but indeclinable' => ['Nel Nowak', GrammaticalCase::Instrumental, 'Nel Nowak'];
        yield 'ambiguous name with male surname' => ['Nikita Kowalski', GrammaticalCase::Genitive, 'Nikity Kowalskiego'];
        yield 'ambiguous name with female surname' => ['Nikita Kowalska', GrammaticalCase::Genitive, 'Nikity Kowalskiej'];
        yield 'ambiguous name without a gendered surname defaults male' => ['Sasza Nowak', GrammaticalCase::Genitive, 'Saszy Nowaka'];
        yield 'unknown non-a female name inferred from surname' => ['Michelle Kowalska', GrammaticalCase::Genitive, 'Michelle Kowalskiej'];
        yield 'second given name' => ['Jan Maria Kowalski', GrammaticalCase::Genitive, 'Jana Marii Kowalskiego'];
        yield 'second given name outside dictionary' => ['Anna Wiktoria Kowalska', GrammaticalCase::Genitive, 'Anny Wiktorii Kowalskiej'];
        yield 'surname particle is not declined as a middle name' => ['Jan van Kowalski', GrammaticalCase::Genitive, 'Jana van Kowalskiego'];
        yield 'j after a vowel' => ['Maja Nowak', GrammaticalCase::Genitive, 'Mai Nowak'];
        yield 'exceptional vocative' => ['Maja Nowak', GrammaticalCase::Vocative, 'Maju Nowak'];
        yield 'fleeting vowel in a given name' => ['Kacper Nowak', GrammaticalCase::Locative, 'Kacprze Nowaku'];
        yield 'fleeting vowel in a surname' => ['Jan Świder', GrammaticalCase::Instrumental, 'Janem Świdrem'];
        yield 'female adjectival surname exception' => ['Anna Słodka', GrammaticalCase::Genitive, 'Anny Słodkiej'];
        yield 'trailing punctuation' => ['Jan Kowalski,', GrammaticalCase::Genitive, 'Jana Kowalskiego,'];
        yield 'surrounding punctuation' => ['(Anna) Kowalska', GrammaticalCase::Genitive, '(Anny) Kowalskiej'];
        yield 'punctuation-only input' => ['...', GrammaticalCase::Genitive, '...'];
        yield 'invalid UTF-8 input' => ["\xFF", GrammaticalCase::Genitive, "\xFF"];
    }
}
