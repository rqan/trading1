<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ValueResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'image_url' => $this->image_src,
            'rarity' => $this->rarity_tier, // mapped from existing 'rarity_tier'
            'series' => $this->series,
            'value' => (float) $this->base_value,
            'demand' => $this->demand,
            'trend_7d' => (float) $this->cached_trend_7d,
            'trend_90d' => (float) $this->cached_trend_90d,
            'volatility' => $this->cached_volatility,
            'sparkline' => $this->cached_sparkline,
        ];
    }
}
