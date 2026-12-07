<?php

use App\Filament\Resources\CastingResource\Pages\CreateCasting;
use App\Filament\Resources\CastingResource\Pages\EditCasting;
use App\Models\Casting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('custom series and rarity tier persist in dropdown options for subsequent castings', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    Livewire::actingAs($admin)
        ->test(CreateCasting::class)
        ->callFormComponentAction('series', 'createOption', [
            'name' => 'Silver Series',
        ])
        ->callFormComponentAction('rarity_tier', 'createOption', [
            'name' => 'Elite 64',
        ])
        ->fillForm([
            'name' => 'Porsche 911 GT3 RS',
            'year' => 2025,
            'base_value' => 120000,
            'demand' => 95,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $casting = Casting::where('name', 'Porsche 911 GT3 RS')->first();

    expect($casting)->not->toBeNull();
    expect($casting->series)->toBe('Silver Series');
    expect($casting->rarity_tier)->toBe('elite 64');
    expect($casting->demand)->toBe(95);

    expect(Casting::seriesOptions())->toHaveKey('Silver Series', 'Silver Series');
    expect(Casting::rarityTierOptions())->toHaveKey('elite 64', 'Elite 64');
});

test('demand alphabet grades map correctly on create, edit, and display', function () {
    expect(Casting::demandOptions())->toBe([
        95 => 'SS',
        85 => 'S',
        70 => 'A',
        50 => 'B',
        30 => 'C',
        15 => 'D',
    ]);

    expect(Casting::demandToGrade(95))->toBe('SS');
    expect(Casting::demandToGrade(85))->toBe('S');
    expect(Casting::demandToGrade(70))->toBe('A');
    expect(Casting::demandToGrade(50))->toBe('B');
    expect(Casting::demandToGrade(30))->toBe('C');
    expect(Casting::demandToGrade(15))->toBe('D');
    expect(Casting::demandToGrade(73))->toBe('A');

    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    $casting = Casting::create([
        'name' => 'Honda Civic EG',
        'series' => 'JDM',
        'year' => 2024,
        'rarity_tier' => 'mainline',
        'base_value' => 45000,
        'demand' => 73,
    ]);

    Livewire::actingAs($admin)
        ->test(EditCasting::class, ['record' => $casting->getRouteKey()])
        ->assertFormSet([
            'demand' => 70,
        ])
        ->fillForm([
            'demand' => 95,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($casting->fresh()->demand)->toBe(95);
});
