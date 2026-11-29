<?php

namespace Tests\Feature\View;

use App\Models\Product;
use App\View\Components\Sparkline;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SparklineComponentTest extends TestCase
{
    use RefreshDatabase;

    public function test_days_are_plotted_in_calendar_order(): void
    {
        // The cheaper URL starts a day later, so the aggregate sees 28, 29, then 27.
        $product = Product::factory()->make([
            'price_cache' => [
                ['price' => 5, 'history' => ['2026-11-28' => 5, '2026-11-29' => 6]],
                ['price' => 7, 'history' => ['2026-11-27' => 9, '2026-11-28' => 7]],
            ],
        ]);

        $sparkline = new Sparkline($product, width: 80, height: 24);

        $this->assertSame(Sparkline::buildPoints([9, 5, 6], 80, 24), $sparkline->points);
    }
}
