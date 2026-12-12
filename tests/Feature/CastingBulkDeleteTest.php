<?php

use App\Filament\Resources\CastingResource\Pages\ListCastings;
use App\Models\Casting;
use App\Models\User;
use Filament\Tables\Actions\DeleteBulkAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('admin can bulk delete checked castings on list page', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    $firstCasting = Casting::create([
        'name' => 'Nissan 350Z Custom',
        'series' => 'Tokyo Drift',
        'year' => 2026,
        'rarity_tier' => 'silver_series',
        'base_value' => 85000,
        'demand' => 50,
    ]);

    $secondCasting = Casting::create([
        'name' => 'Nissan Silvia (S15)',
        'series' => 'Tokyo Drift',
        'year' => 2026,
        'rarity_tier' => 'silver_series',
        'base_value' => 80000,
        'demand' => 50,
    ]);

    $keptCasting = Casting::create([
        'name' => 'Honda S2000',
        'series' => 'JDM',
        'year' => 2024,
        'rarity_tier' => 'mainline',
        'base_value' => 45000,
        'demand' => 50,
    ]);

    Livewire::actingAs($admin)
        ->test(ListCastings::class)
        ->assertTableBulkActionExists('delete')
        ->callTableBulkAction(DeleteBulkAction::class, [$firstCasting, $secondCasting])
        ->assertHasNoTableActionErrors();

    expect(Casting::find($firstCasting->id))->toBeNull()
        ->and(Casting::find($secondCasting->id))->toBeNull()
        ->and(Casting::find($keptCasting->id))->not->toBeNull();
});
