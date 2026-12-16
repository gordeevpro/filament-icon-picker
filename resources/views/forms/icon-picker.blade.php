@php
    $statePath = $getStatePath();
    $current = $getCurrentIcon();
    $isDisabled = $isDisabled();
    $fieldId = $getId();
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div
        wire:ignore
        wire:key="{{ $this->getId() }}.{{ $statePath }}.icon-picker"
        x-data="starterKitIconPicker({
            state: $wire.{{ $applyStateBindingModifiers("\$entangle('{$statePath}')") }},
            key: @js($getKey()),
            current: @js($current),
            tabs: @js($getTabs()),
            labels: @js($getLabels()),
        })"
        x-on:keydown.escape="if (open) { $event.stopPropagation(); $event.preventDefault(); close() }"
        class="flex flex-col gap-2"
        data-icon-picker="{{ $getName() }}"
    >
        <button
            id="{{ $fieldId }}"
            type="button"
            x-ref="trigger"
            x-on:click="toggle()"
            x-bind:aria-expanded="open ? 'true' : 'false'"
            aria-haspopup="dialog"
            data-icon-picker-trigger
            @disabled($isDisabled)
            x-bind:class="open ? 'border-primary-600 dark:border-primary-500' : 'border-gray-950/10 dark:border-white/20'"
            class="flex min-h-11 w-full items-center gap-2.5 rounded-lg border bg-white px-3 text-start text-sm text-gray-950 shadow-xs transition outline-none focus-visible:ring-2 focus-visible:ring-primary-600 disabled:cursor-not-allowed disabled:opacity-70 dark:bg-white/5 dark:text-white"
        >
            <template x-if="current">
                <span class="flex min-w-0 flex-1 items-center gap-2.5">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-md bg-primary-50 text-primary-600 dark:bg-primary-400/10 dark:text-primary-400 [&>svg]:size-[18px]" x-html="current.svg"></span>
                    <span class="flex min-w-0 flex-1 items-baseline gap-2">
                        <span class="truncate" x-text="current.label"></span>
                        <span class="truncate text-xs text-gray-500 dark:text-gray-400" x-text="current.id"></span>
                    </span>
                </span>
            </template>
            <template x-if="! current && state">
                <span class="flex min-w-0 flex-1 items-center gap-2.5" data-icon-picker-missing>
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-md bg-warning-50 text-warning-600 dark:bg-warning-400/10 dark:text-warning-400">
                        <x-filament::icon icon="heroicon-o-exclamation-triangle" class="size-[18px]" />
                    </span>
                    <span class="flex min-w-0 flex-1 items-baseline gap-2">
                        <span class="truncate">{{ __('gsk-icons::icons.missing') }}</span>
                        <span class="truncate text-xs text-gray-500 dark:text-gray-400" x-text="state"></span>
                    </span>
                </span>
            </template>
            <template x-if="! state">
                <span class="flex min-w-0 flex-1 items-center gap-2.5">
                    <span class="size-7 shrink-0 rounded-md border border-dashed border-gray-300 dark:border-white/20"></span>
                    <span class="truncate text-gray-500 dark:text-gray-400" x-text="labels.empty"></span>
                </span>
            </template>
            <x-filament::icon
                icon="heroicon-m-chevron-down"
                class="size-4 shrink-0 text-gray-500 transition dark:text-gray-400"
                x-bind:class="open ? 'rotate-180' : ''"
            />
        </button>

        <p x-show="! current && state" x-cloak class="text-sm text-warning-700 dark:text-warning-400">{{ __('gsk-icons::icons.missing_hint') }}</p>

        <div
            x-show="open"
            x-cloak
            role="dialog"
            aria-label="{{ __('gsk-icons::icons.dialog') }}"
            data-icon-picker-panel
            class="flex flex-col gap-3 rounded-xl border border-gray-950/10 bg-white p-3 shadow-lg dark:border-white/10 dark:bg-gray-900"
        >
            <div class="relative flex items-center">
                <x-filament::icon icon="heroicon-m-magnifying-glass" class="pointer-events-none absolute start-3 size-4 text-gray-500 dark:text-gray-400" />
                <label for="{{ $fieldId }}-search" class="sr-only">{{ __('gsk-icons::icons.search_label') }}</label>
                <input
                    id="{{ $fieldId }}-search"
                    type="search"
                    x-ref="search"
                    x-model="search"
                    x-on:input.debounce.250ms="reload()"
                    autocomplete="off"
                    placeholder="{{ __('gsk-icons::icons.search') }}"
                    data-icon-picker-search
                    class="h-10 w-full rounded-lg border border-gray-950/10 bg-white ps-9 pe-3 text-sm text-gray-950 placeholder:text-gray-500 focus:border-primary-600 focus:ring-1 focus:ring-primary-600 focus:outline-none dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-gray-400"
                />
            </div>

            <div
                x-show="! searching"
                role="tablist"
                aria-label="{{ __('gsk-icons::icons.set_tabs') }}"
                class="grid gap-1 rounded-lg bg-gray-100 p-1 dark:bg-white/5"
                x-bind:style="'grid-template-columns: repeat(' + tabs.length + ', minmax(0, 1fr))'"
            >
                <template x-for="item in tabs" x-bind:key="item.id">
                    <button
                        type="button"
                        role="tab"
                        x-on:click="selectTab(item.id)"
                        x-bind:aria-selected="tab === item.id ? 'true' : 'false'"
                        x-bind:data-icon-tab="item.id"
                        x-bind:class="tab === item.id ? 'bg-white text-gray-950 shadow-xs dark:bg-white/10 dark:text-white' : 'text-gray-500 hover:text-gray-950 dark:text-gray-400 dark:hover:text-white'"
                        class="flex min-h-9 items-center justify-center gap-1.5 rounded-md px-2 text-sm font-medium transition outline-none focus-visible:ring-2 focus-visible:ring-primary-600"
                    >
                        <span x-text="item.label"></span>
                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400" x-text="formatNumber(item.count)"></span>
                    </button>
                </template>
            </div>

            <p x-show="searching && items.length > 0" class="text-sm text-gray-500 dark:text-gray-400" x-text="labels.found.replace(':count', formatNumber(total))"></p>

            <div
                x-ref="grid"
                x-show="items.length > 0"
                x-on:scroll.passive="onScroll($event)"
                role="listbox"
                aria-label="{{ __('gsk-icons::icons.dialog') }}"
                data-icon-picker-grid
                class="grid max-h-72 grid-cols-[repeat(auto-fill,minmax(2.75rem,1fr))] gap-1 overflow-y-auto p-0.5"
            >
                <template x-for="item in items" x-bind:key="item.id">
                    <button
                        type="button"
                        role="option"
                        x-on:click="pick(item)"
                        x-bind:aria-selected="item.id === state ? 'true' : 'false'"
                        x-bind:aria-label="item.label + ' · ' + item.id"
                        x-bind:title="item.label + ' · ' + item.id"
                        x-bind:data-icon-option="item.id"
                        x-bind:class="item.id === state ? 'border-primary-600 bg-primary-50 text-primary-600 dark:border-primary-400 dark:bg-primary-400/10 dark:text-primary-400' : 'border-transparent text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/5'"
                        class="flex h-11 items-center justify-center rounded-lg border-[1.5px] transition outline-none focus-visible:ring-2 focus-visible:ring-primary-600 [&>svg]:size-[22px]"
                        x-html="item.svg"
                    ></button>
                </template>
            </div>

            <p x-show="loading" class="text-sm text-gray-500 dark:text-gray-400">{{ __('gsk-icons::icons.loading') }}</p>

            <div x-show="! loading && items.length === 0 && searching" class="flex flex-col items-center gap-1 rounded-lg bg-gray-50 px-3 py-6 text-center dark:bg-white/5">
                <p class="text-sm text-gray-950 dark:text-white">{{ __('gsk-icons::icons.nothing') }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('gsk-icons::icons.nothing_hint') }}</p>
            </div>

            <p x-show="! searching && items.length > 0" class="text-xs text-gray-500 dark:text-gray-400" x-text="hint"></p>

            <div class="flex flex-wrap items-center gap-3 border-t border-gray-950/10 pt-3 dark:border-white/10">
                <span class="min-w-0 flex-1 text-sm text-gray-500 dark:text-gray-400" x-text="footer"></span>
                <button
                    type="button"
                    x-show="state"
                    x-on:click="clear()"
                    data-icon-picker-clear
                    class="min-h-9 rounded-lg border border-gray-950/10 px-3 text-sm text-gray-950 transition outline-none hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-primary-600 dark:border-white/10 dark:text-white dark:hover:bg-white/5"
                >{{ __('gsk-icons::icons.clear') }}</button>
                <button
                    type="button"
                    x-on:click="close()"
                    data-icon-picker-done
                    class="min-h-9 rounded-lg bg-primary-600 px-3.5 text-sm font-medium text-white transition outline-none hover:bg-primary-500 focus-visible:ring-2 focus-visible:ring-primary-600 focus-visible:ring-offset-2 dark:bg-primary-500 dark:hover:bg-primary-400 dark:focus-visible:ring-offset-gray-900"
                >{{ __('gsk-icons::icons.done') }}</button>
            </div>
        </div>
    </div>
</x-dynamic-component>
