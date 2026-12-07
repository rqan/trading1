<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Casting extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'alias',
        'series',
        'year',
        'rarity_tier',
        'base_value',
        'demand',
        'cached_trend_7d',
        'cached_trend_90d',
        'cached_volatility',
        'cached_sparkline',
        'value_updated_at',
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'alias' => 'array',
            'value_updated_at' => 'datetime',
        ];
    }

    /**
     * Gunakan slug sebagai route key untuk URL SEO-friendly.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Auto-generate slug saat name disimpan jika slug kosong.
     */
    protected static function booted(): void
    {
        static::saving(function (Casting $casting) {
            if (empty($casting->slug)) {
                $casting->slug = Str::slug($casting->name.'-'.$casting->year);
            }
        });
    }

    // ── Relasi ──────────────────────────────────────────────

    public function marketSignal(): HasOne
    {
        return $this->hasOne(MarketSignal::class);
    }

    public function priceHistory(): HasMany
    {
        return $this->hasMany(MarketMultiplierHistory::class)->orderBy('recorded_at');
    }

    public function collectionItems(): HasMany
    {
        return $this->hasMany(CollectionItem::class);
    }

    public function journals(): HasMany
    {
        return $this->hasMany(Journal::class);
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(ValueSnapshot::class);
    }

    // ── Computed helpers ────────────────────────────────────

    /**
     * Harga saat ini = base_value × current_multiplier.
     */
    public function getCurrentPriceAttribute(): float
    {
        $multiplier = $this->marketSignal?->current_multiplier ?? 1.0;

        return round((float) $this->base_value * (float) $multiplier);
    }

    /**
     * Harga 30 hari terakhir (min & max) untuk rentang harga.
     */
    public function getPriceRange30d(): array
    {
        $histories = MarketMultiplierHistory::where('casting_id', $this->id)
            ->where('recorded_at', '>=', now()->subDays(30))
            ->selectRaw('MIN(multiplier) as min_mult, MAX(multiplier) as max_mult')
            ->first();

        $min = round((float) $this->base_value * (float) ($histories?->min_mult ?? 1.0));
        $max = round((float) $this->base_value * (float) ($histories?->max_mult ?? 1.0));

        return ['min' => $min, 'max' => $max];
    }

    /**
     * Trend: 'up', 'down', atau 'stable' berdasarkan perbandingan 7 hari ini vs 7 hari sebelumnya.
     */
    public function getTrendAttribute(): string
    {
        $recent = MarketMultiplierHistory::where('casting_id', $this->id)
            ->where('recorded_at', '>=', now()->subDays(7))
            ->avg('multiplier');

        $previous = MarketMultiplierHistory::where('casting_id', $this->id)
            ->whereBetween('recorded_at', [now()->subDays(14), now()->subDays(7)])
            ->avg('multiplier');

        if (! $recent || ! $previous || abs($recent - $previous) < 0.02) {
            return 'stable';
        }

        return $recent > $previous ? 'up' : 'down';
    }

    /**
     * Disk penyimpanan untuk gambar casting.
     */
    public static function imageDisk(): string
    {
        return config('filesystems.default') === 's3' ? 's3' : 'public';
    }

    /**
     * URL gambar yang siap dirender baik dari URL eksternal maupun file upload.
     */
    public function getImageSrcAttribute(): ?string
    {
        if (empty($this->image_url)) {
            return null;
        }

        if (filter_var($this->image_url, FILTER_VALIDATE_URL) || str_starts_with($this->image_url, '/')) {
            return $this->image_url;
        }

        return Storage::disk(self::imageDisk())->url($this->image_url);
    }

    // ── Form & Display Helpers ──────────────────────────────

    public const DEFAULT_RARITY_TIERS = [
        'mainline' => 'Mainline',
        'th' => 'Treasure Hunt',
        'sth' => 'Super Treasure Hunt',
        'premium' => 'Premium',
        'rlc' => 'RLC',
    ];

    public const DEMAND_OPTIONS = [
        95 => 'SS',
        85 => 'S',
        70 => 'A',
        50 => 'B',
        30 => 'C',
        15 => 'D',
    ];

    /**
     * Daftar opsi series unik dari database untuk dropdown.
     *
     * @return array<string, string>
     */
    public static function seriesOptions(): array
    {
        return static::query()
            ->whereNotNull('series')
            ->where('series', '!=', '')
            ->distinct()
            ->orderBy('series')
            ->pluck('series', 'series')
            ->toArray();
    }

    /**
     * Daftar opsi rarity tier (bawaan + kustom dari database).
     *
     * @return array<string, string>
     */
    public static function rarityTierOptions(): array
    {
        $existing = static::query()
            ->whereNotNull('rarity_tier')
            ->where('rarity_tier', '!=', '')
            ->distinct()
            ->orderBy('rarity_tier')
            ->pluck('rarity_tier')
            ->mapWithKeys(fn (string $tier): array => [$tier => self::rarityTierLabel($tier)])
            ->toArray();

        return array_merge(self::DEFAULT_RARITY_TIERS, $existing);
    }

    public static function rarityTierLabel(?string $tier): ?string
    {
        if ($tier === null || $tier === '') {
            return null;
        }

        return self::DEFAULT_RARITY_TIERS[$tier] ?? Str::title(str_replace(['_', '-'], ' ', $tier));
    }

    /**
     * Daftar opsi demand dalam skala alfabet (nilai numerik tetap disimpan di DB).
     *
     * @return array<int, string>
     */
    public static function demandOptions(): array
    {
        return self::DEMAND_OPTIONS;
    }

    public static function demandToGrade(?int $demand): string
    {
        $value = $demand ?? 50;

        return match (true) {
            $value >= 90 => 'SS',
            $value >= 80 => 'S',
            $value >= 65 => 'A',
            $value >= 45 => 'B',
            $value >= 25 => 'C',
            default => 'D',
        };
    }

    public static function normalizeDemandToOption(?int $demand): int
    {
        $value = $demand ?? 50;

        return match (true) {
            $value >= 90 => 95,
            $value >= 80 => 85,
            $value >= 65 => 70,
            $value >= 45 => 50,
            $value >= 25 => 30,
            default => 15,
        };
    }
}
