![Icon Picker for Filament by Gordeev.Pro](docs/cover.jpg)

# Icon Picker for Filament

Choose a Tabler or Heroicons icon directly in a Filament form. Search in English or Russian, preview the result and save a single identifier such as **tabler-home**.

**Filament 5** · Laravel 13 · PHP 8.4+ · Apache-2.0 · [Русская инструкция](README.ru.md)

| Light mode | Dark mode |
| --- | --- |
| [![Popular icons in light mode](docs/popular.jpg)](docs/popular.jpg) | [![Popular icons in dark mode](docs/night.jpg)](docs/night.jpg) |

## Installation

Install the package via Composer and publish the Filament assets:

~~~sh
composer require gordeevpro/filament-icon-picker
php artisan filament:assets
~~~

Laravel discovers the service provider automatically. The package ships its own scoped CSS and JavaScript. No custom theme, Node build, panel plugin registration or Starter Kit installation is required. Run the asset command again after updates.

## Add a field

~~~php
use GordeevPro\StarterKit\Filament\Forms\IconPicker;

IconPicker::make('icon')
    ->label('Menu icon')
    ->placeholder('Choose an icon');
~~~

Add a nullable string column if your model does not already have one. Include the attribute in the model's mass assignment configuration.

~~~php
$table->string('icon', 120)->nullable();
~~~

## Search across sets

Start with 48 popular icons or open a full set. Search works across both collections, regardless of the active tab. Try **home** or **mail**. The first page contains up to 96 results. Scroll for more.

| Search in light mode | Search in dark mode |
| --- | --- |
| [![Home search in light mode](docs/search-en.jpg)](docs/search-en.jpg) | [![Mail search in dark mode](docs/search-dark.jpg)](docs/search-dark.jpg) |

Pick an icon to update the field. Press Escape to close the picker. Use **Remove icon** to clear the value, then save the form. A missing icon is flagged so editors can replace it.

[View the mobile layout](docs/phone.jpg)

## Display the saved icon

Check the identifier against the configured catalog before rendering it. The model stores a string, never SVG markup.

~~~blade
@if (app(\GordeevPro\StarterKit\Icons\IconCatalog::class)->exists($item->icon))
    <x-filament::icon :icon="$item->icon" />
@endif
~~~

## Configuration

Publish the optional configuration file to customize the sets, page size and popular selection.

~~~sh
php artisan vendor:publish --tag=filament-icon-picker-config
~~~

Edit **config/filament-icon-picker.php**. This example replaces the default popular list with three icons.

~~~php
return [
    'sets' => ['tabler', 'heroicons'],
    'per_page' => 96,
    'popular' => ['tabler-home', 'tabler-mail', 'heroicon-o-star'],
];
~~~

## Compatibility

Tested on a standalone panel with Filament 5.11.4, Laravel 13.43.0 and PHP 8.4.1. The interface includes English, Russian and Simplified Chinese translations. Russian keyword matching uses the supplied dictionary.

## Support

This package is open source and free to use under the Apache 2.0 license. If it saves your team time in production, you can support ongoing maintenance and compatibility releases on Boosty:

[![Support on Boosty](https://img.shields.io/badge/Support_on-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Apache-2.0 license](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
