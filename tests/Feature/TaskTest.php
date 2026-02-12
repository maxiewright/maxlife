<?php

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('user can list tasks', function () {
    $user = User::factory()->create();
    Task::factory(3)->create(['user_id' => $user->id]);

    actingAs($user)
        ->get('/tasks')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Tasks/Index')
            ->has('tasks', 3)
        );
});

test('user can create a task', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->post('/tasks', [
            'title' => 'Finish Project',
            'priority' => 'high',
            'xp_value' => 20,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('tasks', [
        'title' => 'Finish Project',
        'user_id' => $user->id,
        'priority' => 'high',
        'status' => 'pending',
    ]);
});

test('user can complete a task and earn xp', function () {
    $user = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $user->id, 'xp_value' => 20, 'status' => 'pending']);

    actingAs($user)
        ->post("/tasks/{$task->id}/complete")
        ->assertRedirect();

    $task->refresh();
    expect($task->status->value)->toBe('completed')
        ->and($task->completed_at)->not->toBeNull();

    // Check XP
    $user->refresh();
    expect($user->stats->total_xp)->toBe(20);
});

test('completing a completed task sets it to pending', function () {
    $user = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $user->id, 'status' => 'completed', 'completed_at' => now()]);

    actingAs($user)
        ->post("/tasks/{$task->id}/complete")
        ->assertRedirect();

    $task->refresh();
    expect($task->status->value)->toBe('pending')
        ->and($task->completed_at)->toBeNull();
});
