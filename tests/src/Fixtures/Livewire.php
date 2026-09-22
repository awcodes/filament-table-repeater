<?php

namespace Awcodes\TableRepeater\Tests\Fixtures;

use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Awcodes\TableRepeater\Tests\Models\Page;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Livewire extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public static function make(): static
    {
        return new static;
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->model(Page::class)
            ->components(static::getFullFormSchema());
    }

    public function render(): View
    {
        return view('fixtures.form');
    }

    public static function getFullFormSchema(): array
    {
        return [
            TableRepeater::make('table_repeater')
                ->headers(static::getRepeaterHeaders())
                ->schema(static::getRepeaterFormSchema()),
        ];
    }

    public static function getRepeaterHeaders(): array
    {
        return [
            Header::make('name'),
        ];
    }

    public static function getRepeaterFormSchema(): array
    {
        return [
            TextInput::make('name'),
        ];
    }
}
