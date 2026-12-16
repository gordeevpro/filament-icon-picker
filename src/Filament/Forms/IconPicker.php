<?php

namespace GordeevPro\StarterKit\Filament\Forms;

use Filament\Forms\Components\Concerns\HasPlaceholder;
use Filament\Forms\Components\Field;
use Filament\Support\Components\Attributes\Exposed;
use GordeevPro\StarterKit\Icons\IconCatalog;
use Livewire\Attributes\Renderless;

class IconPicker extends Field
{
    use HasPlaceholder;

    protected string $view = 'gsk-icons::forms.icon-picker';

    protected function setUp(): void
    {
        parent::setUp();

        $this->rule('nullable');
        $this->rule('string');
        $this->rule('max:120');
        $this->rule('regex:/^[a-z0-9-]*$/');
    }

    public function getCurrentIcon(): ?array
    {
        $state = $this->getState();
        $catalog = app(IconCatalog::class);

        return $catalog->exists($state) ? $catalog->describe($state) : null;
    }

    public function getTabs(): array
    {
        return app(IconCatalog::class)->tabs();
    }

    public function getLabels(): array
    {
        return [
            'empty' => $this->getPlaceholder() ?: __('gsk-icons::icons.empty'),
            'found' => __('gsk-icons::icons.found'),
            'hintPopular' => __('gsk-icons::icons.hint_popular'),
            'hintSet' => __('gsk-icons::icons.hint_set'),
            'current' => __('gsk-icons::icons.current'),
            'currentMissing' => __('gsk-icons::icons.current_missing'),
            'none' => __('gsk-icons::icons.none'),
        ];
    }

    #[Exposed]
    #[Renderless]
    public function getIconsForJs(string $tab = IconCatalog::POPULAR, string $search = '', int $page = 1): array
    {
        return app(IconCatalog::class)->page($tab, $search, $page);
    }

    #[Exposed]
    #[Renderless]
    public function describeIconForJs(string $id = ''): ?array
    {
        $catalog = app(IconCatalog::class);

        return $catalog->exists($id) ? $catalog->describe($id) : null;
    }
}
