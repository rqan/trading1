<?php

namespace App\Services;

use App\Models\Casting;

class StatsService
{
    public function updateCastingStats(Casting $casting)
    {
        // Ambil 90 hari terakhir
        $snapshots = $casting->snapshots()->orderBy('recorded_on', 'desc')->limit(90)->get();

        if ($snapshots->isEmpty()) {
            return;
        }

        $currentValue = $casting->base_value;
        $snap7 = $snapshots->where('recorded_on', '<=', now()->subDays(7)->format('Y-m-d'))->first() ?? $snapshots->last();
        $snap90 = $snapshots->last();

        // 1. Hitung Tren (%)
        $trend7 = $snap7->value > 0 ? (($currentValue - $snap7->value) / $snap7->value) * 100 : 0;
        $trend90 = $snap90->value > 0 ? (($currentValue - $snap90->value) / $snap90->value) * 100 : 0;

        // 2. Hitung Volatilitas (Standar Deviasi 30 Hari)
        $volatility = 1;
        if ($snapshots->count() > 2) {
            $returns = [];
            $snaps30 = $snapshots->take(30)->reverse()->values();
            for ($i = 1; $i < $snaps30->count(); $i++) {
                $prev = $snaps30[$i - 1]->value;
                if ($prev > 0) {
                    $returns[] = (($snaps30[$i]->value - $prev) / $prev);
                }
            }
            if (count($returns) > 0) {
                $mean = array_sum($returns) / count($returns);
                $variance = array_reduce($returns, fn ($carry, $item) => $carry + pow($item - $mean, 2), 0) / count($returns);
                $stdDev = sqrt($variance);

                $threshLow = config('value.volatility_thresholds.low', 0.015);
                $threshHigh = config('value.volatility_thresholds.high', 0.04);

                if ($stdDev < $threshLow) {
                    $volatility = 1;
                } elseif ($stdDev < $threshHigh) {
                    $volatility = 2;
                } else {
                    $volatility = 3;
                }
            }
        }

        // 3. Generate Sparkline SVG Points (Downsample 90 data ke 30 titik)
        $sparkline = '';
        if ($snapshots->count() > 1) {
            $snaps90 = $snapshots->reverse()->values();
            $step = max(1, floor($snaps90->count() / 30));
            $points = [];
            $maxVal = $snaps90->max('value');
            $minVal = $snaps90->min('value');
            $range = $maxVal - $minVal;
            if ($range == 0) {
                $range = 1;
            }

            $width = config('value.sparkline_width', 80);
            $height = config('value.sparkline_height', 24);
            $xStep = $width / min(30, $snaps90->count());
            $x = 0;

            for ($i = 0; $i < $snaps90->count(); $i += $step) {
                if (! isset($snaps90[$i])) {
                    break;
                }
                $val = $snaps90[$i]->value;
                // Normalisasi Y (0 adalah atas, jadi di-invert)
                $y = $height - ((($val - $minVal) / $range) * $height);
                $points[] = round($x, 1).','.round($y, 1);
                $x += $xStep;
            }
            $sparkline = implode(' ', $points);
        }

        // 4. Update Casting
        $casting->update([
            'cached_trend_7d' => round($trend7, 2),
            'cached_trend_90d' => round($trend90, 2),
            'cached_volatility' => $volatility,
            'cached_sparkline' => $sparkline,
            'value_updated_at' => now(),
        ]);
    }
}
