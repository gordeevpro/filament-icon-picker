<?php

namespace GordeevPro\StarterKit\Icons;

use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\ServiceProvider;

class IconPickerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(dirname(__DIR__, 2).'/config/icons.php', 'filament-icon-picker');
        $this->app->singleton(IconCatalog::class);
    }

    public function boot(): void
    {
        $root = dirname(__DIR__, 2);
        $this->publishes([$root.'/config/icons.php' => config_path('filament-icon-picker.php')], 'filament-icon-picker-config');
        $this->loadViewsFrom($root.'/resources/views', 'gsk-icons');
        $this->loadTranslationsFrom($root.'/resources/lang', 'gsk-icons');
        FilamentAsset::register([
            Css::make('icon-picker', $root.'/resources/dist/icon-picker.css'),
            Js::make('icon-picker', $root.'/resources/dist/icon-picker.js'),
        ], package: 'gordeevpro/filament-icon-picker');
    }
}
