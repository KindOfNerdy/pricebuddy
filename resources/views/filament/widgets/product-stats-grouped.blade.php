@php
    use App\Filament\Widgets\NoProductsFound;
    use App\Services\Dashboard\DashboardLayoutService;
@endphp
<x-filament-widgets::widget>
    @foreach ($sections as $section)
        @continue (! $section['visible'])
        @if ($section['key'] === 'stat_bar')
            @include('filament.widgets.dashboard.stat-bar', ['stats' => $sectionData['stat_bar']])
        @elseif ($section['key'] === 'buy_now')
            @include('filament.widgets.dashboard.product-section', ['sectionKey' => 'buy_now', 'heading' => "What's good to buy now", 'icon' => 'heroicon-s-bolt', 'products' => $sectionData['buy_now']])
        @elseif ($section['key'] === 'recently_dropped')
            @include('filament.widgets.dashboard.product-section', ['sectionKey' => 'recently_dropped', 'heading' => 'Recently dropped', 'icon' => 'heroicon-s-arrow-trending-down', 'products' => $sectionData['recently_dropped']])
        @elseif ($section['key'] === 'needs_attention')
            @include('filament.widgets.dashboard.product-section', ['sectionKey' => 'needs_attention', 'heading' => 'Needs attention', 'icon' => 'heroicon-s-exclamation-triangle', 'products' => $sectionData['needs_attention']])
        @endif
    @endforeach

    @if (empty($groups))
        @livewire(NoProductsFound::class)
    @else
        <div class="mb-4 flex flex-wrap items-center justify-end gap-2">
            <x-filament::button size="xs" color="gray" icon="heroicon-m-chevron-double-down" wire:click="expandAllCategories">
                {{ __('Expand all') }}
            </x-filament::button>
            <x-filament::button size="xs" color="gray" icon="heroicon-m-chevron-double-up" wire:click="collapseAllCategories">
                {{ __('Collapse all') }}
            </x-filament::button>
            @if ($viewMode === DashboardLayoutService::VIEW_LIST)
                <x-filament::button size="xs" color="gray" icon="heroicon-m-squares-2x2" wire:click="setViewMode('{{ DashboardLayoutService::VIEW_CARDS }}')">
                    {{ __('Show as cards') }}
                </x-filament::button>
            @else
                <x-filament::button size="xs" color="gray" icon="heroicon-m-bars-3" wire:click="setViewMode('{{ DashboardLayoutService::VIEW_LIST }}')">
                    {{ __('Show as list') }}
                </x-filament::button>
            @endif
        </div>

        <div
            x-sortable
            x-on:end.stop="$wire.reorderCategories($event.target.sortable.toArray())"
        >
            @foreach ($groups as $group)
                <div
                    class="mb-8"
                    wire:key="cat-{{ $group['signature'] }}"
                    data-category-signature="{{ $group['signature'] }}"
                    x-sortable-item="{{ $group['signature'] }}"
                >
                    <h3
                        class="fi-header-heading mb-4 flex gap-2 items-center text-xl md:text-2xl font-bold tracking-tight text-gray-950 dark:text-white"
                    >
                        <span
                            x-sortable-handle
                            class="flex gap-2 items-center cursor-ns-resize"
                        >
                            <x-filament::icon icon="heroicon-s-tag" class="h-5 w-5 text-gray-400 dark:text-gray-600" />
                            {{ $group['heading'] }}
                        </span>
                        <x-filament::badge color="gray" size="sm">{{ $group['count'] }}</x-filament::badge>
                        @if ($group['lowest_price'])
                            <span class="text-sm font-normal text-gray-500 dark:text-gray-400">{{ __('from :price', ['price' => $group['lowest_price']]) }}</span>
                        @endif
                        <button
                            type="button"
                            wire:click="toggleCategoryCollapse('{{ $group['signature'] }}')"
                            class="ml-auto text-gray-400"
                            aria-expanded="{{ $group['collapsed'] ? 'false' : 'true' }}"
                            aria-controls="cat-grid-{{ $group['signature'] }}"
                            aria-label="{{ ($group['collapsed'] ? __('Expand') : __('Collapse')).' '.$group['heading'] }}"
                        >
                            <x-filament::icon :icon="$group['collapsed'] ? 'heroicon-s-chevron-right' : 'heroicon-s-chevron-down'" class="h-5 w-5" />
                        </button>
                    </h3>

                    <div
                        id="cat-grid-{{ $group['signature'] }}"
                        @class([
                            'fi-wi-stats-overview-stats-ctn grid gap-6 md:grid-cols-2 2xl:grid-cols-3' => $viewMode !== DashboardLayoutService::VIEW_LIST,
                            'rounded-xl overflow-hidden divide-y divide-gray-100 dark:divide-white/5 ring-1 ring-gray-950/5 dark:ring-white/10' => $viewMode === DashboardLayoutService::VIEW_LIST,
                            'hidden' => $group['collapsed'],
                        ])
                        data-category-signature="{{ $group['signature'] }}"
                        x-sortable
                        x-sortable-group="products"
                        x-on:end.stop="$event.from === $event.to ? $wire.reorderProducts($event.to.sortable.toArray()) : $wire.moveProductToCategory($event.item.getAttribute('x-sortable-item'), $event.to.getAttribute('data-category-signature'), $event.to.sortable.toArray())"
                    >
                        {{-- Collapsed groups skip their products entirely, so a mostly collapsed dashboard stays light. --}}
                        @unless ($group['collapsed'])
                            @foreach ($group['products'] as $product)
                                <div
                                    wire:key="prod-{{ $viewMode }}-{{ $product->id }}"
                                    data-product-id="{{ $product->id }}"
                                    x-sortable-item="{{ $product->id }}"
                                >
                                    @if ($viewMode === DashboardLayoutService::VIEW_LIST)
                                        <x-product-row :product="$product" :draggable="true" />
                                    @else
                                        <x-product-card :product="$product" :draggable="true" />
                                    @endif
                                </div>
                            @endforeach
                        @endunless
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-filament-widgets::widget>
