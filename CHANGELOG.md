# Changelog

All notable changes to `filament-table-repeater` will be documented in this file.

## 5.0.0 - 2026-09-22

### Added

- Filament **v5** compatibility branch (`5.x`).
- Compatibility bridge: `TableRepeater` + `Header` map onto native `Repeater::table()` / `TableColumn`.
- `streamlined()` aliases Filament's `compact()` table mode.

### Changed

- Require `filament/forms` `^5.0` and PHP `^8.2`.
- Rendering uses Filament core table repeater markup (`fi-fo-table-repeater`); custom plugin CSS/views are no longer required.
- `stackAt()` accepts `Filament\Support\Enums\Width` (MaxWidth removed in Filament v5); value kept for BC only.
- `extraActions()` uses `Filament\Actions\Action` and `Filament\Support\Enums\Size`.

### Deprecated

- The package remains deprecated in favour of the native Filament table repeater. This major exists only as an upgrade bridge for existing Awcodes API consumers.

## 3.1.5 - 2026-01-06

See previous releases on the `3.x` branch.
