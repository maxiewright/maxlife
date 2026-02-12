<?php

use App\Models\Routine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('user can list routines', function () {
    $user = User::factory()->create();
    Routine::factory(3)->create(['user_id' => $user->id]);

    actingAs($user)
        ->get('/routines')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Routines/Index')
            ->has('routines', 3)
        );
});

test('user can create a routine', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->post('/routines', [
            'name' => 'Morning Routine',
            'time_of_day' => 'morning',
            'xp_value' => 50,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('routines', [
        'name' => 'Morning Routine',
        'user_id' => $user->id,
        'xp_value' => 50,
    ]);
});

test('user can complete a routine and earn xp', function () {
    $user = User::factory()->create();
    $routine = Routine::factory()->create(['user_id' => $user->id, 'xp_value' => 50]);

    actingAs($user)
        ->post("/routines/{$routine->id}/complete")
        ->assertRedirect();

    $this->assertDatabaseHas('routine_completions', [
        'routine_id' => $routine->id,
        'user_id' => $user->id,
        'completed_date' => now()->format('Y-m-d 00:00:00'),
    ]);

    // Check XP
    $user->refresh();
    expect($user->stats->total_xp)->toBe(50);
});
