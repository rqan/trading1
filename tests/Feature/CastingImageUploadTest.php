<?php

use App\Filament\Resources\CastingResource\Pages\CreateCasting;
use App\Http\Resources\ValueResource;
use App\Models\Casting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('admin can upload an image file when creating a casting', function () {
    Storage::fake('public');

    $admin = User::factory()->create([
        'is_admin' => true,
        'platform_role' => 'superadmin',
    ]);

    $file = UploadedFile::fake()->image('skyline.jpg', 400, 400);

    Livewire::actingAs($admin)
        ->test(CreateCasting::class)
        ->fillForm([
            'name' => 'Nissan Skyline GT-R R34',
            'year' => 2024,
            'rarity_tier' => 'rlc',
            'base_value' => 150000,
            'demand' => 85,
            'image_url' => $file,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $casting = Casting::where('name', 'Nissan Skyline GT-R R34')->first();

    expect($casting)->not->toBeNull();
    expect($casting->image_url)->toStartWith('castings/');
    Storage::disk('public')->assertExists($casting->image_url);
    expect($casting->image_src)->toBe(Storage::disk('public')->url($casting->image_url));
});

test('casting image_src preserves external urls and handles null', function () {
    $external = new Casting(['image_url' => 'https://example.com/car.png']);
    $empty = new Casting(['image_url' => null]);

    expect($external->image_src)->toBe('https://example.com/car.png');
    expect($empty->image_src)->toBeNull();

    $resource = (new ValueResource($external))->toArray(new Request);
    expect($resource['image_url'])->toBe('https://example.com/car.png');
});
