<?php

namespace Tests\Unit;

use App\Services\ChartCurve;
use PHPUnit\Framework\TestCase;

class ChartCurveTest extends TestCase
{
    public function test_the_line_goes_through_every_point_and_never_beyond_its_neighbors(): void
    {
        $values = [0, 0, 5, 1, 1, 8, 7, 0];
        ['line' => $line, 'area' => $area] = ChartCurve::through($values, 10);

        preg_match_all('/C([\d.-]+) ([\d.-]+) ([\d.-]+) ([\d.-]+) ([\d.-]+) ([\d.-]+)/', $line, $curves, PREG_SET_ORDER);
        $this->assertCount(7, $curves);

        foreach ($curves as $place => [, , $firstControl, , $secondControl, , $end]) {
            $heights = [100 - $values[$place] * 10, 100 - $values[$place + 1] * 10];
            $this->assertEqualsWithDelta($heights[1], (float) $end, 0.01);

            foreach ([$firstControl, $secondControl] as $control) {
                $this->assertGreaterThanOrEqual(min($heights) - 0.01, (float) $control);
                $this->assertLessThanOrEqual(max($heights) + 0.01, (float) $control);
            }
        }

        $this->assertStringStartsWith($line, $area);
        $this->assertStringEndsWith('Z', $area);
    }

    public function test_one_value_is_a_single_point(): void
    {
        $this->assertSame('M500.0 50.00', ChartCurve::through([5], 10)['line']);
    }
}
