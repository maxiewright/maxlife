<?php

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('user can list habits', function () {
    $user = User::factory()->create();
    $habits = Habit::factory(3)->create(['user_id' => $user->id]);

    actingAs($user)
        ->get('/habits')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Habits/Index')
            ->has('habits', 3)
        );
});

test('user can create a habit', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->post('/habits', [
            'name' => 'Drink Water',
            'frequency_type' => 'daily',
            'frequency_target' => 1,
            'xp_value' => 10,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('habits', [
        'name' => 'Drink Water',
        'user_id' => $user->id,
        'xp_value' => 10,
    ]);
});

test('user can update a habit', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id]);

    actingAs($user)
        ->put("/habits/{$habit->id}", [
            'name' => 'Updated Habit',
            'frequency_type' => 'daily',
            'frequency_target' => 1,
            'xp_value' => 15,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('habits', [
        'id' => $habit->id,
        'name' => 'Updated Habit',
        'xp_value' => 15,
    ]);
});

test('user can delete a habit', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id]);

    actingAs($user)
        ->delete("/habits/{$habit->id}")
        ->assertRedirect();

    $this->assertSoftDeleted('habits', [
        'id' => $habit->id,
    ]);
});

test('user can log a habit completion and earn xp', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id, 'xp_value' => 10]);

    actingAs($user)
        ->post("/habits/{$habit->id}/log")
        ->assertRedirect();

    $this->assertDatabaseHas('habit_logs', [
        'habit_id' => $habit->id,
        'user_id' => $user->id,
        'logged_date' => now()->format('Y-m-d 00:00:00'),
    ]);

    // Check Streak
    $habit->refresh();
    expect($habit->current_streak)->toBe(1);

    // Check XP
    $user->refresh();
    expect($user->stats->total_xp)->toBe(10);
});

test('logging a habit twice toggles it off', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id]);

    // First log
    actingAs($user)->post("/habits/{$habit->id}/log");

    // Check log exists
    $this->assertDatabaseHas('habit_logs', ['habit_id' => $habit->id]);

    // Second log (toggle off)
    actingAs($user)->post("/habits/{$habit->id}/log");

    // Check log deleted
    $this->assertDatabaseMissing('habit_logs', ['habit_id' => $habit->id]);
});
