<?php

namespace App\Console\Commands;

use App\Models\Casting;
use App\Models\ValueSnapshot;
use App\Services\StatsService;
use Illuminate\Console\Command;

class BackfillValuesCommand extends Command
{
    protected $signature = 'values:backfill';

    protected $description = 'Buat data dummy 90 hari ke belakang untuk chart.';

    public function handle(StatsService $statsService)
    {
        $castings = Casting::all();
        foreach ($castings as $casting) {
            $currentValue = $casting->base_value;
            for ($i = 90; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                // Random walk
                $change = $currentValue * (rand(-30, 35) / 1000);
                $currentValue += $change;

                ValueSnapshot::updateOrCreate(
                    ['casting_id' => $casting->id, 'recorded_on' => $date],
                    ['value' => max(1000, round($currentValue, -2)), 'demand' => rand(30, 90)]
                );
            }
            $statsService->updateCastingStats($casting);
        }
        $this->info('Backfill 90 hari selesai!');
    }
}
