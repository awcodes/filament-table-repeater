<?php

namespace Awcodes\TableRepeater;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class TableRepeaterServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package->name('table-repeater')
            ->hasTranslations();

        // Views/CSS from 3.x are no longer required: rendering uses Filament's
        // native table repeater (fi-fo-table-repeater). Translations remain for
        // any leftover empty-state / legacy strings.
    }
}
