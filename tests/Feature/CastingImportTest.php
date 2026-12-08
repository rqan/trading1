<?php

use App\Filament\Imports\CastingImporter;
use App\Filament\Resources\CastingResource\Pages\ListCastings;
use App\Models\Casting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('admin can import castings csv including custom rarity tiers', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    $csv = implode("\n", [
        'name,series,year,rarity_tier,base_value',
        'Nissan 350Z Custom,Tokyo Drift,2026,silver_series,85000',
        'Nissan Silvia (S15),Tokyo Drift,2026,silver_series,80000',
        "'70 Monte Carlo,Tokyo Drift,2026,silver_series,70000",
    ]);

    $file = UploadedFile::fake()->createWithContent('castings.csv', $csv);

    Livewire::actingAs($admin)
        ->test(ListCastings::class)
        ->callAction('import', [
            'file' => $file,
            'columnMap' => [
                'name' => 'name',
                'series' => 'series',
                'year' => 'year',
                'rarity_tier' => 'rarity_tier',
                'base_value' => 'base_value',
            ],
        ])
        ->assertHasNoActionErrors();

    expect(Casting::where('name', 'Nissan 350Z Custom')->first())
        ->not->toBeNull()
        ->rarity_tier->toBe('silver_series')
        ->series->toBe('Tokyo Drift')
        ->year->toBe(2026);
});

test('admin can import castings by pasting raw csv text', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    $csv = implode("\n", [
        'name,series,year,rarity_tier,base_value',
        'Nissan 350Z Custom,Tokyo Drift,2026,silver_series,85000',
        "'70 Monte Carlo,Tokyo Drift,2026,,70000",
    ]);

    Livewire::actingAs($admin)
        ->test(ListCastings::class)
        ->callAction('importCsvText', [
            'csv_content' => $csv,
        ])
        ->assertHasNoActionErrors()
        ->assertNotified();

    expect(Casting::where('name', 'Nissan 350Z Custom')->first())
        ->not->toBeNull()
        ->rarity_tier->toBe('silver_series')
        ->series->toBe('Tokyo Drift')
        ->year->toBe(2026);

    expect(Casting::where('name', "'70 Monte Carlo")->first())
        ->not->toBeNull()
        ->rarity_tier->toBe('mainline')
        ->year->toBe(2026);
});

test('paste csv reports error when required header is missing', function () {
    $result = CastingImporter::importFromCsvString("name,series\nSupra,Drift");

    expect($result['imported'])->toBe(0);
    expect($result['failed'])->toBe(1);
    expect($result['errors'][0])->toContain('year');
});
