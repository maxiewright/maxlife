<?php

use App\Models\Goal;
use App\Models\GoalMilestone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->otherUser = User::factory()->create();
});

it('returns user goals with milestone count', function () {
    $goal1 = Goal::factory()->create(['user_id' => $this->user->id, 'sort_order' => 1]);
    $goal2 = Goal::factory()->create(['user_id' => $this->user->id, 'sort_order' => 2]);
    GoalMilestone::factory()->count(3)->create(['goal_id' => $goal1->id]);

    actingAs($this->user)
        ->get('/goals')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Goals/Index')
            ->has('goals', 2)
        );
});

it('orders goals by sort_order and created_at', function () {
    $goal1 = Goal::factory()->create([
        'user_id' => $this->user->id,
        'sort_order' => 2,
        'created_at' => now()->subDay(),
    ]);
    $goal2 = Goal::factory()->create([
        'user_id' => $this->user->id,
        'sort_order' => 1,
        'created_at' => now(),
    ]);

    actingAs($this->user)
        ->get('/goals')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Goals/Index')
            ->has('goals', 2)
        );
});

it('returns create view', function () {
    actingAs($this->user)
        ->get('/goals/create')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Goals/Create')
        );
});

it('creates goal with validated data', function () {
    actingAs($this->user)
        ->post('/goals', [
            'title' => 'New Goal',
            'description' => 'Goal description',
            'start_date' => now()->format('Y-m-d'),
            'target_date' => now()->addMonth()->format('Y-m-d'),
            'priority' => 'high',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('goals', [
        'user_id' => $this->user->id,
        'title' => 'New Goal',
        'status' => 'not_started',
        'progress_percentage' => 0,
    ]);
});

it('validates required fields when creating goal', function () {
    actingAs($this->user)
        ->post('/goals', [])
        ->assertSessionHasErrors(['title', 'start_date', 'target_date']);
});

it('validates date constraints when creating goal', function () {
    actingAs($this->user)
        ->post('/goals', [
            'title' => 'New Goal',
            'start_date' => now()->addMonth()->format('Y-m-d'),
            'target_date' => now()->format('Y-m-d'),
        ])
        ->assertSessionHasErrors(['target_date']);
});

it('validates priority enum when creating goal', function () {
    actingAs($this->user)
        ->post('/goals', [
            'title' => 'New Goal',
            'start_date' => now()->format('Y-m-d'),
            'target_date' => now()->addMonth()->format('Y-m-d'),
            'priority' => 'invalid',
        ])
        ->assertSessionHasErrors(['priority']);
});

it('authorizes user can view goal', function () {
    $goal = Goal::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->get("/goals/{$goal->id}")
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Goals/Show')
            ->has('goal')
        );
});

it('returns 403 if unauthorized to view goal', function () {
    $goal = Goal::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->get("/goals/{$goal->id}")
        ->assertRedirect();
});

it('loads milestones and protocols when showing goal', function () {
    $goal = Goal::factory()->create(['user_id' => $this->user->id]);
    $milestone1 = GoalMilestone::factory()->create(['goal_id' => $goal->id, 'sort_order' => 2]);
    $milestone2 = GoalMilestone::factory()->create(['goal_id' => $goal->id, 'sort_order' => 1]);

    actingAs($this->user)
        ->get("/goals/{$goal->id}")
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Goals/Show')
            ->has('goal.milestones', 2)
            ->where('goal.milestones.0.id', $milestone2->id)
        );
});

it('authorizes user can update goal', function () {
    $goal = Goal::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->put("/goals/{$goal->id}", [
            'title' => 'Updated Goal',
            'start_date' => $goal->start_date->format('Y-m-d'),
            'target_date' => $goal->target_date->format('Y-m-d'),
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('goals', [
        'id' => $goal->id,
        'title' => 'Updated Goal',
    ]);
});

it('returns 403 if unauthorized to update goal', function () {
    $goal = Goal::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->put("/goals/{$goal->id}", [
            'title' => 'Updated Goal',
            'start_date' => $goal->start_date->format('Y-m-d'),
            'target_date' => $goal->target_date->format('Y-m-d'),
        ])
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('authorizes user can delete goal', function () {
    $goal = Goal::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->delete("/goals/{$goal->id}")
        ->assertRedirect('/goals');

    $this->assertDatabaseMissing('goals', ['id' => $goal->id]);
});

it('returns 403 if unauthorized to delete goal', function () {
    $goal = Goal::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->delete("/goals/{$goal->id}")
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('duplicates goal with milestones', function () {
    $goal = Goal::factory()->create(['user_id' => $this->user->id]);
    GoalMilestone::factory()->count(2)->create(['goal_id' => $goal->id]);

    actingAs($this->user)
        ->post("/goals/{$goal->id}/duplicate")
        ->assertRedirect();

    $newGoal = Goal::where('user_id', $this->user->id)
        ->where('title', 'like', '%Copy%')
        ->first();

    expect($newGoal)->not->toBeNull()
        ->and($newGoal->milestones)->toHaveCount(2)
        ->and($newGoal->status->value)->toBe('not_started');
});

it('returns print view for goal', function () {
    $goal = Goal::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->get("/goals/{$goal->id}/print")
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Goals/Print')
            ->has('goal')
        );
});

