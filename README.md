# Laravel Fleksja

Laravel Fleksja is a Polish-language declension package for Laravel. It inflects
single words, Polish names, and nominal phrases while preserving capitalization,
spacing, and punctuation.

## Installation

Install the package with Composer:

```bash
composer require damianulan/laravel-fleksja
```

Laravel discovers `FleksjaServiceProvider` automatically, so no manual provider
registration is required.

The package currently has no configurable options. If you still want to publish
its configuration file, run:

```bash
php artisan vendor:publish --tag=fleksja
```

This creates `config/fleksja.php` in your application.

## Usage

Use the `Fleksja` facade and call the method for the required grammatical case:

```php
use Fleksja\Facades\Fleksja;

Fleksja::genitive('kot');       // kota
Fleksja::dative('kot');         // kotu
Fleksja::accusative('kot');     // kota
Fleksja::instrumental('kot');   // kotem
Fleksja::locative('kot');       // kocie
Fleksja::vocative('kot');       // kocie
```

The available methods correspond to the six non-nominative Polish cases:

| Method | Polish case | Question |
| --- | --- | --- |
| `genitive()` | dopełniacz | kogo? czego? |
| `dative()` | celownik | komu? czemu? |
| `accusative()` | biernik | kogo? co? |
| `instrumental()` | narzędnik | z kim? z czym? |
| `locative()` | miejscownik | o kim? o czym? |
| `vocative()` | wołacz | o! |

### Names

Full Polish names are detected and declined together:

```php
Fleksja::genitive('Jan Kowalski');
// Jana Kowalskiego

Fleksja::instrumental('Anna Kowalska');
// Anną Kowalską

Fleksja::genitive('Anna Nowak-Radziejowska');
// Anny Nowak-Radziejowskiej
```

### Phrases and sentences

The package detects the words that should be declined and preserves connecting
words and finite verbs:

```php
Fleksja::genitive('Historia naturalna');
// Historii naturalnej

Fleksja::instrumental('kot domowy');
// kotem domowym

Fleksja::genitive('nienawidzę historia naturalna');
// nienawidzę historii naturalnej
```

### Capitalization and punctuation

Input formatting is retained where possible:

```php
Fleksja::genitive('KOT');
// KOTA

Fleksja::genitive('(kot),');
// (kota),

Fleksja::genitive('  Jan   Kowalski ');
// "  Jana   Kowalskiego "
```

### Dependency injection

You can inject the underlying service instead of using the facade:

```php
namespace App\Http\Controllers;

use Fleksja\Services\Base\GrammarService;

final class InvitationController
{
    public function __construct(
        private readonly GrammarService $fleksja,
    ) {}

    public function show(): string
    {
        return 'Zaproszenie dla ' . $this->fleksja->genitive('Anna Kowalska');
    }
}
```

Laravel resolves `GrammarService` and its dependencies from the service
container.

## Notes and limitations

Polish declension has many irregular forms. Fleksja combines a built-in lexicon
with spelling-based rules, so unfamiliar words or unusual names may not always
produce the expected form. The package currently handles singular forms; it does
not expose plural declension or verb conjugation APIs.

## Testing

Run the test suite with:

```bash
composer test
```

## License

Laravel Fleksja is open-source software licensed under the MIT license.
