<?php

use App\Enums\TaskStatus;
use App\Events\TaskCompleted;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->otherUser = User::factory()->create();
    Event::fake();
});

it('returns pending tasks', function () {
    Task::factory()->create(['user_id' => $this->user->id, 'status' => 'pending']);
    Task::factory()->create(['user_id' => $this->user->id, 'status' => 'completed']);

    actingAs($this->user)
        ->get('/tasks')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Tasks/Index')
            ->has('tasks', 1)
            ->has('completedTasks', 0)
        );
});

it('returns today completed tasks', function () {
    Task::factory()->create([
        'user_id' => $this->user->id,
        'status' => 'completed',
        'completed_at' => now(),
    ]);
    Task::factory()->create([
        'user_id' => $this->user->id,
        'status' => 'completed',
        'completed_at' => now()->subDay(),
    ]);

    actingAs($this->user)
        ->get('/tasks')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Tasks/Index')
            ->has('completedTasks', 1)
        );
});

it('orders tasks by due_date and sort_order', function () {
    $task1 = Task::factory()->create([
        'user_id' => $this->user->id,
        'due_date' => now()->addDay(),
        'sort_order' => 2,
    ]);
    $task2 = Task::factory()->create([
        'user_id' => $this->user->id,
        'due_date' => now()->addDay(),
        'sort_order' => 1,
    ]);

    actingAs($this->user)
        ->get('/tasks')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Tasks/Index')
            ->where('tasks.0.id', $task2->id)
            ->where('tasks.1.id', $task1->id)
        );
});

it('creates task with validated data', function () {
    actingAs($this->user)
        ->post('/tasks', [
            'title' => 'New Task',
            'description' => 'Task description',
            'due_date' => now()->addDay()->format('Y-m-d'),
            'priority' => 'high',
            'xp_value' => 10,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('tasks', [
        'user_id' => $this->user->id,
        'title' => 'New Task',
        'status' => 'pending',
    ]);
});

it('creates task with correct defaults', function () {
    actingAs($this->user)
        ->post('/tasks', [
            'title' => 'New Task',
            'priority' => 'medium',
            'due_date' => now()->addDay()->format('Y-m-d'),
            'xp_value' => 10,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('tasks', [
        'title' => 'New Task',
        'status' => TaskStatus::Pending->value,
    ]);
});

it('validates required fields when creating task', function () {
    actingAs($this->user)
        ->post('/tasks', [])
        ->assertSessionHasErrors(['title']);
});

it('validates priority enum when creating task', function () {
    actingAs($this->user)
        ->post('/tasks', [
            'title' => 'New Task',
            'priority' => 'invalid',
        ])
        ->assertSessionHasErrors(['priority']);
});

it('authorizes user can update task', function () {
    $task = Task::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->put("/tasks/{$task->id}", [
            'title' => 'Updated Task',
            'priority' => $task->priority,
            'due_date' => $task->due_date?->format('Y-m-d'),
            'xp_value' => $task->xp_value,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('tasks', [
        'id' => $task->id,
        'title' => 'Updated Task',
    ]);
});

it('returns 403 if unauthorized to update task', function () {
    $task = Task::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->put("/tasks/{$task->id}", [
            'title' => 'Updated Task',
            'priority' => 'medium',
            'xp_value' => 10,
        ])
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('marks task as completed', function () {
    $task = Task::factory()->create([
        'user_id' => $this->user->id,
        'status' => 'pending',
        'xp_value' => 10,
    ]);

    actingAs($this->user)
        ->post("/tasks/{$task->id}/complete")
        ->assertRedirect();

    $task->refresh();
    expect($task->status->value)->toBe('completed')
        ->and($task->completed_at)->not->toBeNull();

    Event::assertDispatched(TaskCompleted::class);
});

it('awards XP when completing task', function () {
    $task = Task::factory()->create([
        'user_id' => $this->user->id,
        'status' => 'pending',
        'xp_value' => 15,
    ]);

    actingAs($this->user)
        ->post("/tasks/{$task->id}/complete")
        ->assertRedirect();

    $this->user->refresh();
    expect($this->user->stats->total_xp)->toBe(15);
});

it('toggles task back to pending if already completed', function () {
    $task = Task::factory()->create([
        'user_id' => $this->user->id,
        'status' => 'completed',
        'completed_at' => now(),
    ]);

    actingAs($this->user)
        ->post("/tasks/{$task->id}/complete")
        ->assertRedirect();

    $task->refresh();
    expect($task->status->value)->toBe('pending')
        ->and($task->completed_at)->toBeNull();
});

it('returns 403 if unauthorized to complete task', function () {
    $task = Task::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->post("/tasks/{$task->id}/complete")
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('authorizes user can delete task', function () {
    $task = Task::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->delete("/tasks/{$task->id}")
        ->assertRedirect();

    $task->refresh();
    expect($task->trashed())->toBeTrue();
});

it('returns 403 if unauthorized to delete task', function () {
    $task = Task::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->delete("/tasks/{$task->id}")
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

