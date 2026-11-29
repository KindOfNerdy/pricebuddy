@if ($points)
    <svg
        width="{{ $width }}"
        height="{{ $height }}"
        viewBox="0 0 {{ $width }} {{ $height }}"
        fill="none"
        aria-hidden="true"
        {{ $attributes->merge(['class' => 'shrink-0']) }}
    >
        <polyline points="{{ $points }}" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke" />
    </svg>
@endif
