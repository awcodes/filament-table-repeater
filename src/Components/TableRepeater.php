<?php

namespace Awcodes\TableRepeater\Components;

use Awcodes\TableRepeater\Header;
use Closure;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Schemas\Schema;

/**
 * Filament v5 compatibility layer.
 *
 * Preserves the Awcodes TableRepeater API while rendering through Filament's
 * native Repeater table mode (Repeater::table() + TableColumn).
 */
class TableRepeater extends Repeater
{
    use Concerns\CanBeStreamlined;
    use Concerns\HasBreakPoints;
    use Concerns\HasEmptyLabel;
    use Concerns\HasExtraActions;
    use Concerns\HasHeader;

    protected bool | Closure | null $showLabels = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->registerActions([
            fn (TableRepeater $component): array => $component->getExtraActions(),
        ]);

        // Ensure table columns stay in sync when headers are evaluated lazily.
        $this->table(fn (TableRepeater $component): array => $component->headersToTableColumns());
    }

    /**
     * @param  array<Header> | Closure  $headers
     */
    public function headers(array | Closure $headers): static
    {
        $this->headers = $headers;

        $this->table(fn (TableRepeater $component): array => $component->headersToTableColumns());

        return $this;
    }

    /**
     * @return array<TableColumn>
     */
    public function headersToTableColumns(): array
    {
        $hideHeaderLabels = ! $this->shouldRenderHeader();

        return array_map(
            function (Header | TableColumn $header) use ($hideHeaderLabels): TableColumn {
                if ($header instanceof TableColumn) {
                    if ($hideHeaderLabels) {
                        $header->hiddenHeaderLabel();
                    }

                    return $header;
                }

                $width = $header->getWidth();
                $alignment = $header->getAlignment();

                $column = TableColumn::make($header->getLabel())
                    ->alignment($alignment)
                    ->markAsRequired($header->isRequired());

                if ($width !== 'auto' && filled($width)) {
                    $column->width($width);
                }

                if ($hideHeaderLabels) {
                    $column->hiddenHeaderLabel();
                }

                return $column;
            },
            $this->getHeaders(),
        );
    }

    public function schema(array | Schema | Closure $components): static
    {
        return parent::schema(function (TableRepeater $component) use ($components): array {
            $resolved = $component->evaluate($components) ?? [];

            if ($resolved instanceof Schema) {
                $resolved = $resolved->getComponents();
            }

            if ($component->shouldShowLabels()) {
                return $resolved;
            }

            foreach ($resolved as $child) {
                if (
                    method_exists($child, 'hiddenLabel') &&
                    ! $child instanceof Placeholder
                ) {
                    $child->hiddenLabel();
                }
            }

            return $resolved;
        });
    }

    public function showLabels(bool | Closure | null $condition = true): static
    {
        $this->showLabels = $condition;

        return $this;
    }

    public function shouldShowLabels(): bool
    {
        return $this->evaluate($this->showLabels) ?? false;
    }

    public function streamlined(bool | Closure $condition = true): static
    {
        $this->streamlined = $condition;

        // Map legacy streamlined() to Filament's compact table repeater.
        $this->compact($condition);

        return $this;
    }
}
