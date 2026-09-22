<?php

use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Alignment;

it('stores headers', function () {
    $header = Header::make('Name');

    $field = TableRepeater::make('table_repeater')
        ->headers([$header])
        ->schema([
            TextInput::make('name'),
        ]);

    expect($field->getHeaders())
        ->toBeArray()
        ->toContain($header);
});

it('maps headers to native table columns', function () {
    $field = TableRepeater::make('table_repeater')
        ->headers([
            Header::make('name')->width('150px')->markAsRequired(),
            Header::make('role')->align(Alignment::Center),
        ])
        ->schema([
            TextInput::make('name'),
            TextInput::make('role'),
        ]);

    expect($field->isTable())->toBeTrue();

    $columns = $field->getTableColumns();

    expect($columns)->toHaveCount(2)
        ->and($columns[0])->toBeInstanceOf(TableColumn::class)
        ->and($columns[0]->getLabel())->toEqual('Name')
        ->and($columns[0]->getWidth())->toEqual('150px')
        ->and($columns[0]->isMarkedAsRequired())->toBeTrue()
        ->and($columns[1]->getAlignment())->toEqual(Alignment::Center);
});

it('can hide header labels via renderHeader(false)', function () {
    $field = TableRepeater::make('table_repeater')
        ->headers([Header::make('Name')])
        ->renderHeader(false)
        ->schema([
            TextInput::make('name'),
        ]);

    expect($field->shouldRenderHeader())->toBeFalse()
        ->and($field->getTableColumns()[0]->isHeaderLabelHidden())->toBeTrue();
});

it('maps streamlined to compact', function () {
    $field = TableRepeater::make('table_repeater')
        ->headers([Header::make('Name')])
        ->streamlined()
        ->schema([
            TextInput::make('name'),
        ]);

    expect($field->isStreamlined())->toBeTrue()
        ->and($field->isCompact())->toBeTrue();
});

it('shows field labels when requested', function () {
    $field = TableRepeater::make('table_repeater')
        ->showLabels()
        ->headers([Header::make('Name')])
        ->schema([
            TextInput::make('name'),
        ]);

    expect($field->shouldShowLabels())->toBeTrue();
});
