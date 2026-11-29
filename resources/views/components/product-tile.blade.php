@props(['product', 'draggable' => false])
@php
    use App\Enums\Trend;
    use function Filament\Support\get_color_css_variables;

    /** @var \App\Models\Product $product */
    /** @var \App\Dto\PriceCacheDto|null $latestPrice */
    $latestPrice = $product->getPriceCache()->first();
@endphp
{{-- A lighter take on the product card: image, short name and price, with the price line as the coloured strip. --}}
<a
    href="{{ $product->view_url }}"
    title="{{ $product->title }}"
    style="{{ get_color_css_variables(Trend::getColor($product->trend), shades: [400, 500, 600]) }}"
    {{ $attributes->class('flex h-full flex-col overflow-hidden rounded-xl bg-white dark:bg-gray-900 ring-1 ring-gray-950/5 dark:ring-white/10 hover:bg-gray-50 dark:hover:bg-white/5') }}
>
    <div class="p-2">
        <img
            src="{{ $product->primary_image }}"
            alt="{{ $product->title }}"
            onerror="this.onerror=null;this.src='/images/placeholder.png';"
            loading="lazy"
            style="aspect-ratio: 1 / 1"
            @class(['w-full rounded-md bg-white p-1 object-contain', 'cursor-grab' => $draggable])
            @if ($draggable) x-sortable-handle @endif
        />
    </div>
    <div class="flex flex-1 flex-col justify-between px-2 pb-2">
        <span class="mb-1 line-clamp-2 leading-tight text-xs font-medium text-gray-500 dark:text-gray-400">{{ $product->title }}</span>
        @if ($latestPrice?->hasVisiblePrice() && ! $latestPrice->isUnavailable())
            <span class="text-xl font-semibold leading-none tabular-nums">{{ $latestPrice->getUnitPriceFormatted() }}</span>
            @if ($latestPrice->hasPriceFactor())
                <span class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('per :unit', ['unit' => $latestPrice->getUnitOfMeasure()]) }}</span>
            @endif
        @else
            <span class="text-sm font-semibold text-gray-500 dark:text-gray-400">{{ __('Unavailable') }}</span>
        @endif
    </div>
    <div class="bg-custom-400/10 text-custom-500 dark:text-custom-400">
        <x-sparkline :product="$product" :width="120" :height="20" class="w-full" preserveAspectRatio="none" />
    </div>
</a>
