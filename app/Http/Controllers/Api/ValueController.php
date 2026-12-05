<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ValueResource;
use App\Models\Casting;
use Illuminate\Http\Request;

class ValueController extends Controller
{
    public function index(Request $request)
    {
        $query = Casting::query();

        // Search
        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereJsonContains('alias', $search)
                    ->orWhere('series', 'like', "%{$search}%");
            });
        }

        // Filter
        if ($rarity = $request->input('rarity')) {
            $query->where('rarity_tier', $rarity);
        }
        if ($trend = $request->input('trend')) {
            if ($trend === 'up') {
                $query->where('cached_trend_7d', '>', 0);
            }
            if ($trend === 'down') {
                $query->where('cached_trend_7d', '<', 0);
            }
        }

        // Sort (Whitelist untuk keamanan)
        $allowedSorts = ['base_value', 'name', 'cached_trend_7d', 'demand'];
        $sort = in_array($request->input('sort'), $allowedSorts) ? $request->input('sort') : 'base_value';
        $dir = $request->input('dir') === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sort, $dir);

        return ValueResource::collection($query->paginate(50));
    }

    public function history($slug, Request $request)
    {
        $casting = Casting::where('slug', $slug)->firstOrFail();
        $days = min((int) $request->input('range', 90), 365);

        $snapshots = $casting->snapshots()
            ->orderBy('recorded_on', 'asc')
            ->where('recorded_on', '>=', now()->subDays($days))
            ->get(['recorded_on', 'value']);

        return response()->json([
            'labels' => $snapshots->pluck('recorded_on')->map(fn ($d) => $d->format('d M y')),
            'data' => $snapshots->pluck('value'),
        ]);
    }
}
