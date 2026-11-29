<?php

namespace App\View\Components;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * A tiny server-rendered SVG line of the daily lowest price, for places where
 * a full chart would be too heavy (eg the compact dashboard list).
 */
class Sparkline extends Component
{
    public ?string $points = null;

    public function __construct(
        public Product $product,
        public int $width = 80,
        public int $height = 24,
        public int $days = 90,
    ) {
        // The aggregate keeps the order in which dates first appear across the
        // product's URLs, so put the days in calendar order first.
        $dailyLows = $product->getAggregateRange()['min'] ?? [];
        ksort($dailyLows);

        $this->points = self::buildPoints(array_values($dailyLows), $width, $height, $days);
    }

    /**
     * Scale the last $days values into SVG polyline points. Returns null when
     * there are fewer than two values, as a single point says nothing.
     *
     * @param  array<int, float|int>  $values
     */
    public static function buildPoints(array $values, int $width, int $height, int $days = 90): ?string
    {
        $values = array_slice(array_values(array_filter($values, fn ($value): bool => $value > 0)), -$days);

        if (count($values) < 2) {
            return null;
        }

        $min = min($values);
        $range = max($values) - $min;
        $step = $width / (count($values) - 1);
        $padding = 2;

        return collect($values)
            ->map(function ($value, int $index) use ($min, $range, $step, $height, $padding): string {
                $y = $range > 0
                    ? $padding + ($height - 2 * $padding) * (1 - ($value - $min) / $range)
                    : $height / 2;

                return round($index * $step, 1).','.round($y, 1);
            })
            ->implode(' ');
    }

    public function render(): View|Closure|string
    {
        return view('components.sparkline');
    }
}
