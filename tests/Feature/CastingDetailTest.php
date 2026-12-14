<?php

use App\Models\Casting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('casting detail page renders successfully without blade syntax error', function () {
    $casting = Casting::create([
        'name' => '93 Honda Civic Coupe EX EJ1',
        'series' => 'Honda',
        'year' => 2026,
        'rarity_tier' => 'mainline',
        'base_value' => 50000,
        'demand' => 50,
    ]);

    $this->get(route('casting.detail', $casting))
        ->assertOk()
        ->assertSee($casting->name)
        ->assertSee('"@context": "https://schema.org/"', false);
});
