<?php

namespace Database\Seeders;

use App\Models\Casting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class ValueListSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Nissan Skyline GT-R R34 (STH)', 'series' => 'JDM', 'year' => 2023, 'rarity_tier' => 'sth', 'base_value' => 2500000, 'demand' => 95],
            ['name' => 'Custom Datsun 240Z', 'series' => 'RLC', 'year' => 2022, 'rarity_tier' => 'rlc', 'base_value' => 850000, 'demand' => 80],
            ['name' => 'Porsche 911 GT3', 'series' => 'Exotics', 'year' => 2021, 'rarity_tier' => 'premium', 'base_value' => 150000, 'demand' => 60],
            ['name' => 'Toyota AE86 Trueno', 'series' => 'Initial D', 'year' => 2020, 'rarity_tier' => 'premium', 'base_value' => 300000, 'demand' => 88],
            ['name' => 'Honda S2000', 'series' => 'JDM', 'year' => 2024, 'rarity_tier' => 'mainline', 'base_value' => 45000, 'demand' => 45],
        ];

        foreach ($data as $d) {
            $d['image_url'] = 'https://via.placeholder.com/150/111827/FF6B6B?text='.urlencode(substr($d['name'], 0, 4));
            $d['alias'] = [explode(' ', $d['name'])[0]];
            $d['slug'] = Str::slug($d['name'].'-'.$d['year']);
            Casting::updateOrCreate(['name' => $d['name']], $d);
        }

        // Jalankan perintah backfill otomatis untuk membuat grafik dummy
        Artisan::call('values:backfill');
    }
}
