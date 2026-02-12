<?php

use App\Models\Goal;
use App\Models\GoalMilestone;
use App\Models\User;
use App\Services\GamificationService;
use App\Services\GoalService;

it('calculates goal progress correctly', function () {
    $user = User::factory()->create();
    $goal = Goal::create([
        'user_id' => $user->id,
        'title' => 'Test Goal',
        'status' => 'not_started',
        'start_date' => now(),
        'target_date' => now()->addMonth(),
        'progress_type' => 'milestone_based',
    ]);

    // Create 4 milestones
    GoalMilestone::factory()->count(4)->create([
        'goal_id' => $goal->id,
        'status' => 'pending',
        'date_start' => now(),
        'date_end' => now()->addWeek(),
    ]);

    $service = new GoalService(new GamificationService);

    // Test 0%
    $service->calculateProgress($goal);
    expect($goal->refresh()->progress_percentage)->toBe(0);

    // Complete 1 (25%)
    $goal->milestones->first()->update(['status' => 'completed']);
    $service->calculateProgress($goal);
    expect($goal->refresh()->progress_percentage)->toBe(25);

    // Complete 2 more (75%)
    $goal->milestones->take(3)->each->update(['status' => 'completed']);
    $service->calculateProgress($goal);
    expect($goal->refresh()->progress_percentage)->toBe(75);
});

it('duplicates a goal with milestones', function () {
    $user = User::factory()->create();
    $goal = Goal::create([
        'user_id' => $user->id,
        'title' => 'Original Goal',
        'status' => 'in_progress',
        'start_date' => now(),
        'target_date' => now()->addMonth(),
    ]);

    GoalMilestone::factory()->create([
        'goal_id' => $goal->id,
        'title' => 'Milestone 1',
    ]);

    $service = new GoalService(new GamificationService);
    $newGoal = $service->duplicateGoal($goal, $user);

    expect($newGoal->title)->toBe('Original Goal (Copy)')
        ->and($newGoal->status->value)->toBe('not_started')
        ->and($newGoal->milestones)->toHaveCount(1)
        ->and($newGoal->milestones->first()->title)->toBe('Milestone 1');
});
