@props(['product', 'draggable' => false])
@php
    use App\Enums\Trend;
    use function Filament\Support\get_color_css_variables;

    /** @var \App\Models\Product $product */
    /** @var \App\Dto\PriceCacheDto|null $latestPrice */
    $latestPrice = $product->getPriceCache()->first();
@endphp
<div
    style="{{ get_color_css_variables(Trend::getColor($product->trend), shades: [400, 500, 600]) }}"
    {{ $attributes->merge(['class' => 'flex items-center gap-3 px-2 py-1.5 bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-white/5']) }}
>
    <img
        src="{{ $product->primary_image }}"
        alt="{{ $product->title }}"
        onerror="this.onerror=null;this.src='/images/placeholder.png';"
        loading="lazy"
        @class(['w-10 h-10 shrink-0 rounded-md object-contain', 'cursor-grab' => $draggable])
        @if ($draggable) x-sortable-handle @endif
    />
    <a href="{{ $product->view_url }}" class="flex flex-1 items-center gap-3 min-w-0">
        <span class="flex-1 min-w-0">
            <span class="block truncate text-sm font-medium text-gray-950 dark:text-white" title="{{ $product->title }}">{{ $product->title }}</span>
            @if ($latestPrice)
                <span class="block truncate text-xs text-gray-500 dark:text-gray-400">{{ '@'.$latestPrice->getStoreName() }}</span>
            @endif
        </span>
        <x-sparkline :product="$product" class="hidden sm:block text-custom-500 dark:text-custom-400" />
        <span class="text-right whitespace-nowrap">
            @if ($latestPrice?->hasVisiblePrice() && ! $latestPrice->isUnavailable())
                <span class="flex items-center gap-1 text-base font-semibold text-custom-600 dark:text-custom-400">
                    <x-filament::icon :icon="Trend::getIcon($product->trend)" class="h-4 w-4" />
                    {{ $latestPrice->getUnitPriceFormatted() }}
                </span>
                @if ($latestPrice->hasPriceFactor())
                    <span class="block text-xs text-gray-500 dark:text-gray-400">{{ __('per :unit', ['unit' => $latestPrice->getUnitOfMeasure()]) }}</span>
                @endif
            @else
                <span class="text-sm font-semibold text-gray-500 dark:text-gray-400">{{ __('Unavailable') }}</span>
            @endif
        </span>
    </a>
</div>
