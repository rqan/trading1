<?php

namespace App\Console\Commands;

use App\Models\Casting;
use App\Models\ValueSnapshot;
use App\Services\StatsService;
use Illuminate\Console\Command;

class SnapshotValuesCommand extends Command
{
    protected $signature = 'values:snapshot';

    protected $description = 'Ambil snapshot harian harga casting dan update statistik cached.';

    public function handle(StatsService $statsService)
    {
        $today = now()->format('Y-m-d');
        $castings = Casting::all();
        $count = 0;

        foreach ($castings as $casting) {
            ValueSnapshot::updateOrCreate(
                ['casting_id' => $casting->id, 'recorded_on' => $today],
                ['value' => $casting->base_value, 'demand' => $casting->demand ?? 50]
            );
            $statsService->updateCastingStats($casting);
            $count++;
        }

        $this->info("Snapshot selesai untuk {$count} casting.");
    }
}
