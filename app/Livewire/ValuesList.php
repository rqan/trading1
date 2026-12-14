<?php

namespace App\Livewire;

use App\Models\Casting;
use App\Models\MarketMultiplierHistory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Values – Daftar Nilai Casting')]
class ValuesList extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'rarity')]
    public string $rarity = '';

    #[Url(as: 'sort')]
    public string $sortBy = 'value_desc';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRarity(): void
    {
        $this->resetPage();
    }

    public function updatedSortBy(): void
    {
        $this->resetPage();
    }

    /**
     * Hitung tren 7 hari untuk sekumpulan casting dalam satu query agregasi.
     *
     * @param  Collection<int, int>  $castingIds
     * @return array<int, string>
     */
    private function computeTrendsForCastings(Collection $castingIds): array
    {
        if ($castingIds->isEmpty()) {
            return [];
        }

        $sevenDaysAgo = now()->subDays(7);
        $fourteenDaysAgo = now()->subDays(14);

        $rows = MarketMultiplierHistory::query()
            ->whereIn('casting_id', $castingIds)
            ->where('recorded_at', '>=', $fourteenDaysAgo)
            ->selectRaw(
                'casting_id,
                AVG(CASE WHEN recorded_at >= ? THEN multiplier END) as recent_avg,
                AVG(CASE WHEN recorded_at >= ? AND recorded_at < ? THEN multiplier END) as previous_avg',
                [$sevenDaysAgo, $fourteenDaysAgo, $sevenDaysAgo]
            )
            ->groupBy('casting_id')
            ->get();

        $trends = [];
        foreach ($rows as $row) {
            if (! $row->recent_avg || ! $row->previous_avg || abs($row->recent_avg - $row->previous_avg) < 0.02) {
                $trends[$row->casting_id] = 'stable';
            } else {
                $trends[$row->casting_id] = $row->recent_avg > $row->previous_avg ? 'up' : 'down';
            }
        }

        return $trends;
    }

    public function render()
    {
        $query = Casting::with('marketSignal')
            ->when($this->search, fn ($q) => $q->where(function ($sub) {
                $sub->where('name', 'like', "%{$this->search}%")
                    ->orWhere('series', 'like', "%{$this->search}%");
            }))
            ->when($this->rarity, fn ($q) => $q->where('rarity_tier', $this->rarity));

        match ($this->sortBy) {
            'name_asc' => $query->orderBy('name', 'asc'),
            'name_desc' => $query->orderBy('name', 'desc'),
            'value_asc' => $query->orderBy('base_value', 'asc'),
            'value_desc' => $query->orderBy('base_value', 'desc'),
            'rarity' => $query->orderBy('rarity_tier', 'asc'),
            default => $query->orderBy('base_value', 'desc'),
        };

        $castings = $query->paginate(24);
        $trends = $this->computeTrendsForCastings($castings->getCollection()->pluck('id'));

        $rarities = Cache::remember('castings:rarities', 3600, function () {
            return Casting::distinct()->orderBy('rarity_tier')->pluck('rarity_tier');
        });

        return view('livewire.values-list', [
            'castings' => $castings,
            'trends' => $trends,
            'rarities' => $rarities,
        ]);
    }
}
