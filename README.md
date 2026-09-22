# Table Repeater Plugin

[![Latest Version on Packagist](https://img.shields.io/packagist/v/awcodes/filament-table-repeater.svg?style=flat-square)](https://packagist.org/packages/awcodes/filament-table-repeater)
[![Total Downloads](https://img.shields.io/packagist/dt/awcodes/filament-table-repeater.svg?style=flat-square)](https://packagist.org/packages/awcodes/filament-table-repeater)

> [!Warning]
> This package remains **deprecated** as a standalone UI implementation. As of Filament v4, table repeaters ship in core. The `5.x` branch is a **compatibility bridge**: it keeps the Awcodes `TableRepeater` / `Header` API and maps it onto Filament’s native `Repeater::table()` + `TableColumn`.

## Filament v5 (`5.x`)

Prefer the native API when possible:

```php
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;

Repeater::make('members')
    ->table([
        TableColumn::make('Name'),
        TableColumn::make('Role'),
    ])
    ->compact()
    ->schema([
        // ...
    ]);
```

See the [Filament v5 Repeater docs](https://filamentphp.com/docs/5.x/forms/repeater#table-repeaters).

### Why this bridge?

Apps that still call `Awcodes\TableRepeater\Components\TableRepeater` and `Header::make()` can upgrade to Filament v5 without rewriting every form. Internally:

| Awcodes API | Filament v5 native |
| --- | --- |
| `headers([Header::make(...)])` | `table([TableColumn::make(...)])` |
| `streamlined()` | `compact()` |
| Custom Blade / theme CSS | Core `fi-fo-table-repeater` markup |
| `stackAt()` | Stored for BC; stacking is handled by Filament |

### Installation (5.x)

```bash
composer require awcodes/filament-table-repeater:^5.0
```

No custom theme import is required for Filament v5 when using this bridge.

### Usage (unchanged API)

```php
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Filament\Support\Enums\Alignment;

TableRepeater::make('users')
    ->headers([
        Header::make('name')->width('150px')->markAsRequired(),
        Header::make('email')->align(Alignment::Center),
    ])
    ->schema([
        // fields matching header order
    ])
    ->streamlined() // alias of compact()
    ->columnSpan('full');
```

#### Headers

```php
TableRepeater::make('users')
    ->headers([
        Header::make('name'),
        Header::make('email'),
    ]);
```

- `Header::make('name')->align(Alignment::Center)`
- `Header::make('name')->width('150px')`
- `Header::make('name')->markAsRequired()`
- `->renderHeader(false)` — keeps accessible labels via `hiddenHeaderLabel()` on native columns

#### Labels

Field labels are hidden by default (table headers replace them). Use `->showLabels()` to show them.

#### Empty label / stackAt / extraActions

- `emptyLabel()` is retained for API compatibility (native empty UI differs).
- `stackAt()` is retained for API compatibility; responsive behaviour comes from Filament.
- `extraActions()` still registers footer actions next to Add (same idea as before).

## Migration to native Repeater

When you no longer need the Awcodes class names:

1. Replace `TableRepeater::make()` with `Repeater::make()->table([...])`.
2. Replace each `Header::make($name)` with `TableColumn::make($label)`.
3. Replace `streamlined()` with `compact()`.
4. Remove this package from `composer.json`.

## Filament v3

Use the `3.x` branch / `^3.0` releases for Filament v3 (original custom view + theme CSS).

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](.github/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Adam Weston](https://github.com/awcodes)
- [John Rivera](https://github.com/Johnrivera7) (Filament v5 compatibility bridge)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
