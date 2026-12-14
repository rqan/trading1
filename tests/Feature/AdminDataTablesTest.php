<?php

use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('non-admin user cannot access admin datatables endpoints', function () {
    $member = User::factory()->create([
        'is_admin' => false,
        'platform_role' => 'member',
    ]);

    $this->actingAs($member)
        ->getJson(route('admin.datatables.data', ['resource' => 'users']))
        ->assertForbidden();
});

test('admin list users page renders datatables view', function () {
    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    Livewire::actingAs($admin)
        ->test(ListUsers::class)
        ->assertSuccessful()
        ->assertSee('adminDataTable')
        ->assertSee('users');
});

test('admin can fetch users datatables json with search and perform ban/unban and bulk delete', function () {
    $admin = User::factory()->create([
        'name' => 'Admin Boss',
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    $target = User::factory()->create([
        'name' => 'Target Collector',
        'email' => 'target@example.com',
        'is_banned' => false,
    ]);

    $other = User::factory()->create([
        'name' => 'Other Collector',
        'email' => 'other@example.com',
        'is_banned' => false,
    ]);

    $response = $this->actingAs($admin)
        ->getJson(route('admin.datatables.data', [
            'resource' => 'users',
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => 'Target'],
        ]));

    $response->assertOk()
        ->assertJsonPath('draw', 1)
        ->assertJsonPath('recordsTotal', 3)
        ->assertJsonPath('recordsFiltered', 1)
        ->assertJsonPath('data.0.name', 'Target Collector');

    $this->actingAs($admin)
        ->postJson(route('admin.datatables.action', [
            'resource' => 'users',
            'id' => $target->id,
            'action' => 'ban',
        ]))
        ->assertOk();

    expect($target->fresh()->is_banned)->toBeTrue();

    $this->actingAs($admin)
        ->postJson(route('admin.datatables.action', [
            'resource' => 'users',
            'id' => $target->id,
            'action' => 'unban',
        ]))
        ->assertOk();

    expect($target->fresh()->is_banned)->toBeFalse();

    $this->actingAs($admin)
        ->postJson(route('admin.datatables.bulk-delete', ['resource' => 'users']), [
            'ids' => [$other->id],
        ])
        ->assertOk()
        ->assertJsonPath('deleted', 1);

    expect(User::find($other->id))->toBeNull();
});

test('all admin datatables resource endpoints return valid json for admin', function (string $resource) {
    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    $this->actingAs($admin)
        ->getJson(route('admin.datatables.data', [
            'resource' => $resource,
            'draw' => 1,
            'start' => 0,
            'length' => 10,
        ]))
        ->assertOk()
        ->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);
})->with([
    'users',
    'castings',
    'clubs',
    'comments',
    'invite-codes',
    'posts',
    'reports',
    'trades',
]);
