<?php

namespace App\Http\Controllers;

use App\Models\Casting;
use App\Models\MarketMultiplier;
use App\Models\ValueSnapshot;

class ValueController extends Controller
{
    public function index()
    {
        $lastUpdate = ValueSnapshot::orderBy('recorded_on', 'desc')->value('recorded_on');
        $totalCastings = Casting::count();

        return view('value.index', compact('lastUpdate', 'totalCastings'));
    }

    public function show($slug)
    {
        $casting = Casting::where('slug', $slug)->firstOrFail();
        // Fallback multipliers if MarketMultiplier model doesn't exist
        $multipliers = collect([
            (object) ['name' => 'carded_mint', 'multiplier' => 1.0],
            (object) ['name' => 'carded_damaged', 'multiplier' => 0.8],
            (object) ['name' => 'loose_mint', 'multiplier' => 0.6],
            (object) ['name' => 'loose', 'multiplier' => 0.4],
            (object) ['name' => 'th', 'multiplier' => 1.5],
            (object) ['name' => 'sth', 'multiplier' => 3.0],
            (object) ['name' => 'error', 'multiplier' => 1.2],
            (object) ['name' => 'signed', 'multiplier' => 2.0],
        ]);

        if (class_exists(MarketMultiplier::class) && MarketMultiplier::count() > 0) {
            $multipliers = MarketMultiplier::all();
        }

        // Buat list varian
        $variants = [];
        $conditions = $multipliers->whereIn('name', ['carded_mint', 'carded_damaged', 'loose_mint', 'loose']);
        $flags = $multipliers->whereIn('name', ['th', 'sth', 'error', 'signed']);

        foreach ($conditions as $cond) {
            $variants[] = [
                'name' => 'Basic '.ucwords(str_replace('_', ' ', $cond->name)),
                'value' => $casting->base_value * $cond->multiplier,
            ];
            foreach ($flags as $flag) {
                $variants[] = [
                    'name' => strtoupper($flag->name).' '.ucwords(str_replace('_', ' ', $cond->name)),
                    'value' => $casting->base_value * $cond->multiplier * $flag->multiplier,
                ];
            }
        }

        // Sort by value
        usort($variants, fn ($a, $b) => $b['value'] <=> $a['value']);

        $related = Casting::where('series', $casting->series)
            ->where('id', '!=', $casting->id)
            ->take(4)->get();

        return view('value.show', compact('casting', 'variants', 'related'));
    }
}
