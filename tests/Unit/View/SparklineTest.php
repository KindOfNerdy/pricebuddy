<?php

namespace Tests\Unit\View;

use App\View\Components\Sparkline;
use PHPUnit\Framework\TestCase;

class SparklineTest extends TestCase
{
    public function test_needs_at_least_two_prices(): void
    {
        $this->assertNull(Sparkline::buildPoints([], 80, 24));
        $this->assertNull(Sparkline::buildPoints([12.5], 80, 24));
        $this->assertNull(Sparkline::buildPoints([0, 12.5], 80, 24));
    }

    public function test_scales_prices_into_the_box(): void
    {
        // Highest price at the top (y = padding), lowest at the bottom (y = height - padding).
        $this->assertSame('0,2 40,22 80,12', Sparkline::buildPoints([20, 10, 15], 80, 24));
    }

    public function test_flat_prices_draw_a_centered_line(): void
    {
        $this->assertSame('0,12 80,12', Sparkline::buildPoints([9.99, 9.99], 80, 24));
    }

    public function test_only_the_last_days_are_used(): void
    {
        $this->assertSame('0,22 80,2', Sparkline::buildPoints([50, 1, 2], 80, 24, days: 2));
    }
}
