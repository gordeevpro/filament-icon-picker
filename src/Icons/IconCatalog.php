<?php

namespace GordeevPro\StarterKit\Icons;

use BladeUI\Icons\Factory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class IconCatalog
{
    public const POPULAR = 'popular';

    protected ?array $sets = null;

    protected array $ids = [];

    protected array $lookup = [];

    protected ?array $russianNames = null;

    public function __construct(protected Factory $factory) {}

    public function sets(): array
    {
        if ($this->sets !== null) {
            return $this->sets;
        }

        $registered = $this->factory->all();
        $sets = [];

        foreach ((array) config('filament-gsk-core.icons.sets', config('filament-icon-picker.sets', [])) as $name) {
            if (is_string($name) && isset($registered[$name])) {
                $sets[$name] = $registered[$name];
            }
        }

        return $this->sets = $sets;
    }

    public function ids(string $set): array
    {
        if (isset($this->ids[$set])) {
            return $this->ids[$set];
        }

        $definition = $this->sets()[$set] ?? null;

        if ($definition === null) {
            return [];
        }

        $cacheKey = 'starter-kit:icons:'.$set.':'.$this->signature($definition);
        $ids = Cache::rememberForever($cacheKey, fn (): array => $this->scan($set, $definition));

        if (! is_array($ids)) {
            Cache::forget($cacheKey);
            $ids = $this->scan($set, $definition);
        }

        $this->lookup[$set] = array_flip($ids);

        return $this->ids[$set] = $ids;
    }

    public function exists(mixed $id): bool
    {
        if (! is_string($id) || $id === '') {
            return false;
        }

        $set = $this->setOf($id);

        if ($set === null) {
            return false;
        }

        $this->ids($set);

        return isset($this->lookup[$set][$id]);
    }

    public function popular(): array
    {
        return array_values(array_filter(
            (array) config('filament-gsk-core.icons.popular', config('filament-icon-picker.popular', [])),
            fn (mixed $id): bool => $this->exists($id),
        ));
    }

    public function tabs(): array
    {
        $tabs = [['id' => self::POPULAR, 'label' => __('gsk-icons::icons.tabs.popular'), 'count' => count($this->popular())]];

        foreach (array_keys($this->sets()) as $set) {
            $tabs[] = ['id' => $set, 'label' => Str::headline($set), 'count' => count($this->ids($set))];
        }

        return $tabs;
    }

    public function page(string $tab, string $search, int $page): array
    {
        $perPage = max(1, (int) config('filament-gsk-core.icons.per_page', config('filament-icon-picker.per_page', 96)));
        $search = Str::limit(trim($search), 100, '');
        $page = min(max(1, $page), 1000);

        $ids = match (true) {
            $search !== '' => $this->search($search),
            $tab === self::POPULAR => $this->popular(),
            default => $this->ids($tab),
        };

        return [
            'items' => array_map(fn (string $id): array => $this->describe($id), array_slice($ids, ($page - 1) * $perPage, $perPage)),
            'total' => count($ids),
            'hasMore' => $page * $perPage < count($ids),
        ];
    }

    public function search(string $query): array
    {
        $needle = Str::lower(trim($query));

        if ($needle === '') {
            return [];
        }

        $names = $this->russianNames();
        $exact = [];
        $starts = [];
        $contains = [];

        foreach (array_keys($this->sets()) as $set) {
            foreach ($this->ids($set) as $id) {
                $base = $this->baseName($id, $set);
                $words = str_replace('-', ' ', $base);
                $label = Str::lower($names[$set][$base] ?? '');

                if ($label === $needle || $words === $needle) {
                    $exact[] = $id;
                } elseif (($label !== '' && str_starts_with($label, $needle)) || str_starts_with($words, $needle)) {
                    $starts[] = $id;
                } elseif (str_contains(' '.$label, ' '.$needle) || str_contains($id, $needle)) {
                    $contains[] = $id;
                }
            }
        }

        return [...$exact, ...$starts, ...$contains];
    }

    public function describe(string $id): array
    {
        return ['id' => $id, 'label' => $this->label($id), 'svg' => $this->svg($id)];
    }

    public function label(string $id): string
    {
        $set = $this->setOf($id);
        $base = $this->baseName($id, $set);

        if (app()->getLocale() === 'ru' && $set !== null && filled($this->russianNames()[$set][$base] ?? null)) {
            return $this->russianNames()[$set][$base];
        }

        return Str::ucfirst(str_replace('-', ' ', $base));
    }

    public function svg(string $id): string
    {
        return svg($id, 'size-6', ['aria-hidden' => 'true'])->toHtml();
    }

    protected function setOf(string $id): ?string
    {
        foreach ($this->sets() as $name => $definition) {
            if (str_starts_with($id, $definition['prefix'].'-')) {
                return $name;
            }
        }

        return null;
    }

    protected function baseName(string $id, ?string $set): string
    {
        $definition = $set === null ? null : ($this->sets()[$set] ?? null);
        $name = $definition === null ? $id : Str::after($id, $definition['prefix'].'-');

        if ($set === 'heroicons' && preg_match('/^[osmc]-(.+)$/', $name, $match) === 1) {
            return $match[1];
        }

        return $name;
    }

    protected function scan(string $set, array $definition): array
    {
        $prefix = $definition['prefix'].'-';
        $ids = [];

        foreach ((array) $definition['paths'] as $path) {
            foreach (glob(rtrim($path, '/').'/*.svg') ?: [] as $file) {
                $ids[] = $prefix.basename($file, '.svg');
            }
        }

        $ids = array_values(array_unique($ids));
        $ranks = array_map(fn (string $id): int => $this->variantRank($id, $set, $prefix), $ids);
        array_multisort($ranks, SORT_NUMERIC, $ids, SORT_STRING);

        return $ids;
    }

    protected function signature(array $definition): string
    {
        $parts = [];

        foreach ((array) $definition['paths'] as $path) {
            $parts[] = $path.'@'.(@filemtime($path) ?: 0);
        }

        return md5(implode('|', $parts));
    }

    protected function variantRank(string $id, string $set, string $prefix): int
    {
        if ($set !== 'heroicons') {
            return 0;
        }

        $variant = Str::before(substr($id, strlen($prefix)), '-');

        return ['o' => 0, 's' => 1, 'm' => 2, 'c' => 3][$variant] ?? 4;
    }

    protected function russianNames(): array
    {
        return $this->russianNames ??= (array) require __DIR__.'/../../resources/icon-names/ru.php';
    }
}
