<?php

use App\Livewire\PublicProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('public profile displays superadmin role badge', function () {
    $viewer = User::factory()->create();
    $superadmin = User::factory()->create([
        'platform_role' => 'superadmin',
    ]);

    Livewire::actingAs($viewer)
        ->test(PublicProfile::class, ['user' => $superadmin])
        ->assertSee('Superadmin');
});

test('public profile displays superadmin role badge for legacy is_admin user', function () {
    $viewer = User::factory()->create();
    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'member',
    ]);

    Livewire::actingAs($viewer)
        ->test(PublicProfile::class, ['user' => $admin])
        ->assertSee('Superadmin');
});

test('public profile displays moderator role badge', function () {
    $viewer = User::factory()->create();
    $moderator = User::factory()->create([
        'platform_role' => 'moderator',
    ]);

    Livewire::actingAs($viewer)
        ->test(PublicProfile::class, ['user' => $moderator])
        ->assertSee('Moderator');
});

test('public profile displays member role badge', function () {
    $viewer = User::factory()->create();
    $member = User::factory()->create([
        'platform_role' => 'member',
    ]);

    Livewire::actingAs($viewer)
        ->test(PublicProfile::class, ['user' => $member])
        ->assertSee('Member');
});
