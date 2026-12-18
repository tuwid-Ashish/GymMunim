<?php

use App\Providers\AppServiceProvider;
use App\Providers\DemoServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\FilamentDefaultsServiceProvider;
use App\Providers\GymThemeServiceProvider;

return [
    AppServiceProvider::class,
    FilamentDefaultsServiceProvider::class,
    AdminPanelProvider::class,
    DemoServiceProvider::class,
    GymThemeServiceProvider::class,
];
