<?php

use App\Filament\Resources\CastingResource;
use App\Filament\Resources\CastingResource\Pages\CreateCasting;
use App\Filament\Resources\CastingResource\Pages\EditCasting;
use App\Filament\Resources\InviteCodeResource;
use App\Filament\Resources\InviteCodeResource\Pages\CreateInviteCode;
use App\Filament\Resources\InviteCodeResource\Pages\EditInviteCode;
use App\Models\Casting;
use App\Models\InviteCode;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('casting create, edit, and delete redirect to list page', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    Livewire::actingAs($admin)
        ->test(CreateCasting::class)
        ->fillForm([
            'name' => 'Mazda RX-7',
            'year' => 2025,
            'rarity_tier' => 'mainline',
            'base_value' => 50000,
            'demand' => 50,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertRedirect(CastingResource::getUrl('index'));

    $casting = Casting::where('name', 'Mazda RX-7')->firstOrFail();

    Livewire::actingAs($admin)
        ->test(EditCasting::class, ['record' => $casting->getRouteKey()])
        ->fillForm([
            'base_value' => 60000,
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertRedirect(CastingResource::getUrl('index'));

    Livewire::actingAs($admin)
        ->test(EditCasting::class, ['record' => $casting->getRouteKey()])
        ->callAction(DeleteAction::class)
        ->assertRedirect(CastingResource::getUrl('index'));
});

test('invite code create, edit, and delete redirect to list page', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    Livewire::actingAs($admin)
        ->test(CreateInviteCode::class)
        ->fillForm([
            'code' => 'RUANG64TEST',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertRedirect(InviteCodeResource::getUrl('index'));

    $invite = InviteCode::where('code', 'RUANG64TEST')->firstOrFail();

    Livewire::actingAs($admin)
        ->test(EditInviteCode::class, ['record' => $invite->getRouteKey()])
        ->fillForm([
            'code' => 'RUANG64UPDATED',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertRedirect(InviteCodeResource::getUrl('index'));

    Livewire::actingAs($admin)
        ->test(EditInviteCode::class, ['record' => $invite->getRouteKey()])
        ->callAction(DeleteAction::class)
        ->assertRedirect(InviteCodeResource::getUrl('index'));
});
