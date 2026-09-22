<?php

use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Awcodes\TableRepeater\Tests\Fixtures\Livewire as LivewireForm;
use function Pest\Livewire\livewire;

it('renders table repeater field', function () {
    livewire(LivewireForm::class)
        ->assertFormFieldExists('table_repeater')
        ->assertSee('fi-fo-table-repeater');
});

it('can hide header labels', function () {
    livewire(DisabledHeaderRow::class)
        ->assertFormFieldExists('table_repeater');

    $field = TableRepeater::make('table_repeater')
        ->renderHeader(false)
        ->headers(LivewireForm::getRepeaterHeaders())
        ->schema(LivewireForm::getRepeaterFormSchema());

    expect($field->getTableColumns()[0]->isHeaderLabelHidden())->toBeTrue();
});

it('can have 0 items by default', function () {
    livewire(DefaultItemsForm::class)
        ->assertFormFieldExists('table_repeater');
});

it('can show labels', function () {
    $field = TableRepeater::make('table_repeater')
        ->showLabels()
        ->headers(LivewireForm::getRepeaterHeaders())
        ->schema(LivewireForm::getRepeaterFormSchema());

    expect($field->shouldShowLabels())->toBeTrue();
});

class DisabledHeaderRow extends LivewireForm
{
    public static function getFullFormSchema(): array
    {
        return [
            TableRepeater::make('table_repeater')
                ->renderHeader(false)
                ->headers(static::getRepeaterHeaders())
                ->schema(static::getRepeaterFormSchema()),
        ];
    }
}

class DefaultItemsForm extends LivewireForm
{
    public static function getFullFormSchema(): array
    {
        return [
            TableRepeater::make('table_repeater')
                ->defaultItems(0)
                ->headers(static::getRepeaterHeaders())
                ->schema(static::getRepeaterFormSchema()),
        ];
    }
}
