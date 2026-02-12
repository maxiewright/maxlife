<?php

use App\Models\Achievement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('returns user achievements', function () {
    $achievement1 = Achievement::factory()->create(['sort_order' => 1]);
    $achievement2 = Achievement::factory()->create(['sort_order' => 2]);
    $this->user->achievements()->attach($achievement1->id, ['unlocked_at' => now()]);

    actingAs($this->user)
        ->get('/achievements')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Achievements/Index')
            ->has('achievements', 2)
            ->where('achievements.0.unlocked', true)
            ->where('achievements.1.unlocked', false)
        );
});

it('returns all available achievements', function () {
    Achievement::factory()->count(5)->create();

    actingAs($this->user)
        ->get('/achievements')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Achievements/Index')
            ->has('achievements', 5)
        );
});

it('shows unlock status for each achievement', function () {
    $achievement = Achievement::factory()->create();
    $this->user->achievements()->attach($achievement->id, ['unlocked_at' => now()]);

    actingAs($this->user)
        ->get('/achievements')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Achievements/Index')
            ->where('achievements.0.unlocked', true)
            ->where('achievements.0.unlocked_at', fn ($date) => $date !== null)
        );
});

