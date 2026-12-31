<?php

namespace App\Services;

/**
 * A smooth line through points at equal distances, as an SVG path in a box of 1000 by 100. It never swings above or
 * below the points, so the chart shows no number that was not there.
 */
class ChartCurve
{
    private const int WIDTH = 1000;

    private const int HEIGHT = 100;

    /**
     * @param  non-empty-list<int|float>  $values
     * @return array{line: string, area: string}
     */
    public static function through(array $values, int|float $top): array
    {
        $step = self::WIDTH / count($values);
        $points = array_map(fn (int $place, int|float $value): array => [($place + 0.5) * $step, self::HEIGHT * (1 - $value / $top)], array_keys($values), $values);
        $rises = array_map(fn (array $from, array $to): float => $to[1] - $from[1], array_slice($points, 0, -1), array_slice($points, 1));
        $slopes = array_map(function (int $place) use ($rises): float {
            $before = $rises[$place - 1] ?? $rises[$place] ?? 0.0;
            $after = $rises[$place] ?? $before;

            // Flat at every peak and dip.
            return $before * $after <= 0 ? 0.0 : 2 * $before * $after / ($before + $after);
        }, array_keys($points));

        $line = sprintf('M%.1f %.2f', ...$points[0]);

        foreach (array_keys($rises) as $place) {
            [$x, $y] = $points[$place];
            [$nextX, $nextY] = $points[$place + 1];
            $line .= sprintf(' C%.1f %.2f %.1f %.2f %.1f %.2f', $x + $step / 3, $y + $slopes[$place] / 3, $nextX - $step / 3, $nextY - $slopes[$place + 1] / 3, $nextX, $nextY);
        }

        return ['line' => $line, 'area' => $line.sprintf(' L%.1f %d L%.1f %d Z', end($points)[0], self::HEIGHT, $points[0][0], self::HEIGHT)];
    }
}
