<?php

use App\Models\Achievement;
use App\Models\Friendship;
use App\Models\Goal;
use App\Models\GoalMilestone;
use App\Models\GoalProtocol;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\Routine;
use App\Models\RoutineCompletion;
use App\Models\Task;
use App\Models\User;
use App\Models\WaterLog;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('user has stats relationship', function () {
    $user = User::factory()->create();

    expect($user->stats)->not->toBeNull();
});

it('user has waterSettings relationship', function () {
    $user = User::factory()->create();

    expect($user->waterSettings)->not->toBeNull();
});

it('user has motivationSettings relationship', function () {
    $user = User::factory()->create();

    expect($user->motivationSettings)->not->toBeNull();
});

it('user has achievements relationship', function () {
    $user = User::factory()->create();
    $achievement = Achievement::factory()->create();

    $user->achievements()->attach($achievement->id);

    expect($user->achievements)->toHaveCount(1);
});

it('user has goals relationship', function () {
    $user = User::factory()->create();
    Goal::factory()->count(3)->create(['user_id' => $user->id]);

    expect($user->goals)->toHaveCount(3);
});

it('user has routines relationship', function () {
    $user = User::factory()->create();
    Routine::factory()->count(2)->create(['user_id' => $user->id]);

    expect($user->routines)->toHaveCount(2);
});

it('user has habits relationship', function () {
    $user = User::factory()->create();
    Habit::factory()->count(4)->create(['user_id' => $user->id]);

    expect($user->habits)->toHaveCount(4);
});

it('user has tasks relationship', function () {
    $user = User::factory()->create();
    Task::factory()->count(5)->create(['user_id' => $user->id]);

    expect($user->tasks)->toHaveCount(5);
});

it('user has waterLogs relationship', function () {
    $user = User::factory()->create();
    WaterLog::factory()->count(3)->create(['user_id' => $user->id]);

    expect($user->waterLogs)->toHaveCount(3);
});

it('user has friendships relationship', function () {
    $user = User::factory()->create();
    $friend = User::factory()->create();

    Friendship::factory()->create([
        'user_id' => $user->id,
        'friend_id' => $friend->id,
        'status' => 'accepted',
    ]);

    expect($user->friendships)->toHaveCount(1);
});

it('user has pendingFriendRequests relationship', function () {
    $user = User::factory()->create();
    $requester = User::factory()->create();

    Friendship::factory()->create([
        'user_id' => $requester->id,
        'friend_id' => $user->id,
        'status' => 'pending',
    ]);

    expect($user->pendingFriendRequests)->toHaveCount(1);
});

it('goal has user relationship', function () {
    $user = User::factory()->create();
    $goal = Goal::factory()->create(['user_id' => $user->id]);

    expect($goal->user->id)->toBe($user->id);
});

it('goal has milestones relationship', function () {
    $goal = Goal::factory()->create();
    GoalMilestone::factory()->count(3)->create(['goal_id' => $goal->id]);

    expect($goal->milestones)->toHaveCount(3);
});

it('goal has protocols relationship', function () {
    $goal = Goal::factory()->create();
    GoalProtocol::factory()->count(2)->create(['goal_id' => $goal->id]);

    expect($goal->protocols)->toHaveCount(2);
});

it('habit has user relationship', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id]);

    expect($habit->user->id)->toBe($user->id);
});

it('habit has logs relationship', function () {
    $habit = Habit::factory()->create();
    HabitLog::factory()->count(5)->create(['habit_id' => $habit->id]);

    expect($habit->logs)->toHaveCount(5);
});

it('task has user relationship', function () {
    $user = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $user->id]);

    expect($task->user->id)->toBe($user->id);
});

it('routine has user relationship', function () {
    $user = User::factory()->create();
    $routine = Routine::factory()->create(['user_id' => $user->id]);

    expect($routine->user->id)->toBe($user->id);
});

it('routine has completions relationship', function () {
    $routine = Routine::factory()->create();
    RoutineCompletion::factory()->count(3)->create(['routine_id' => $routine->id]);

    expect($routine->completions)->toHaveCount(3);
});

it('achievement has users relationship', function () {
    $achievement = Achievement::factory()->create();
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $achievement->users()->attach([$user1->id, $user2->id]);

    expect($achievement->users)->toHaveCount(2);
});

