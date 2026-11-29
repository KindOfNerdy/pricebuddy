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
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <div
                role="group"
                aria-label="{{ __('View') }}"
                class="inline-flex gap-1 p-0.5 rounded-lg bg-white dark:bg-gray-900 shadow-sm ring-1 ring-gray-950/10 dark:ring-white/20"
            >
                @foreach ([
                    DashboardLayoutService::VIEW_CARDS => ['label' => __('Cards'), 'icon' => 'heroicon-m-squares-2x2'],
                    DashboardLayoutService::VIEW_LIST => ['label' => __('List'), 'icon' => 'heroicon-m-bars-3'],
                    DashboardLayoutService::VIEW_GALLERY => ['label' => __('Gallery'), 'icon' => 'heroicon-m-photo'],
                ] as $mode => $option)
                    <button
                        type="button"
                        wire:click="setViewMode('{{ $mode }}')"
                        aria-pressed="{{ $mode === $viewMode ? 'true' : 'false' }}"
                        @class([
                            'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-sm font-medium outline-none focus-visible:ring-2 focus-visible:ring-primary-600',
                            'bg-gray-100 dark:bg-white/10 text-primary-600 dark:text-primary-400' => $mode === $viewMode,
                            'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' => $mode !== $viewMode,
                        ])
                    >
                        <x-filament::icon :icon="$option['icon']" class="h-4 w-4" />
                        {{ $option['label'] }}
                    </button>
                @endforeach
            </div>

            <div class="flex items-center gap-1">
                <x-filament::icon-button
                    icon="heroicon-m-chevron-double-down"
                    color="gray"
                    :label="__('Expand all')"
                    :tooltip="__('Expand all')"
                    wire:click="expandAllCategories"
                />
                <x-filament::icon-button
                    icon="heroicon-m-chevron-double-up"
                    color="gray"
                    :label="__('Collapse all')"
                    :tooltip="__('Collapse all')"
                    wire:click="collapseAllCategories"
                />
            </div>
        </div>

        <div
            x-sortable
            x-on:end.stop="$wire.reorderCategories($event.target.sortable.toArray())"
        >
            @foreach ($groups as $group)
                {{-- Each tag group sits in its own frame, so a group reads as one unit whether it is open or collapsed. --}}
                <div
                    class="mb-4 p-3 rounded-xl bg-gray-50 dark:bg-gray-900/30 ring-1 ring-gray-950/5 dark:ring-white/10"
                    wire:key="cat-{{ $group['signature'] }}"
                    data-category-signature="{{ $group['signature'] }}"
                    x-sortable-item="{{ $group['signature'] }}"
                >
                    {{-- The whole title row toggles the group; the name stays the drag handle and the chevron is the keyboard control. --}}
                    <h3
                        wire:click="toggleCategoryCollapse('{{ $group['signature'] }}')"
                        @class([
                            'fi-header-heading flex gap-2 items-center text-lg font-bold tracking-tight text-gray-950 dark:text-white cursor-pointer',
                            'mb-3' => ! $group['collapsed'],
                        ])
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
                            'fi-wi-stats-overview-stats-ctn grid gap-6 md:grid-cols-2 2xl:grid-cols-3' => $viewMode === DashboardLayoutService::VIEW_CARDS,
                            'grid gap-2 lg:grid-cols-2' => $viewMode === DashboardLayoutService::VIEW_LIST,
                            'grid gap-3' => $viewMode === DashboardLayoutService::VIEW_GALLERY,
                            'hidden' => $group['collapsed'],
                        ])
                        data-category-signature="{{ $group['signature'] }}"
                        @if ($viewMode === DashboardLayoutService::VIEW_GALLERY) style="grid-template-columns: repeat(auto-fill, minmax(9rem, 1fr))" @endif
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
                                    @elseif ($viewMode === DashboardLayoutService::VIEW_GALLERY)
                                        <x-product-tile :product="$product" :draggable="true" />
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
