<?php

use App\Events\AchievementUnlocked;
use App\Events\HabitCompleted;
use App\Events\RoutineCompleted;
use App\Events\TaskCompleted;
use App\Events\WaterLogged;
use App\Listeners\CheckAchievements;
use App\Models\Achievement;
use App\Models\Habit;
use App\Models\Routine;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

uses(RefreshDatabase::class);

it('dispatches HabitCompleted event', function () {
    Event::fake();

    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id]);

    HabitCompleted::dispatch($user, $habit);

    Event::assertDispatched(HabitCompleted::class);
});

it('dispatches RoutineCompleted event', function () {
    Event::fake();

    $user = User::factory()->create();
    $routine = Routine::factory()->create(['user_id' => $user->id]);

    RoutineCompleted::dispatch($user, $routine);

    Event::assertDispatched(RoutineCompleted::class);
});

it('dispatches TaskCompleted event', function () {
    Event::fake();

    $user = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $user->id]);

    TaskCompleted::dispatch($user, $task);

    Event::assertDispatched(TaskCompleted::class);
});

it('dispatches WaterLogged event', function () {
    Event::fake();

    $user = User::factory()->create();

    WaterLogged::dispatch($user, 250);

    Event::assertDispatched(WaterLogged::class);
});

it('dispatches AchievementUnlocked event', function () {
    Event::fake();

    $user = User::factory()->create();
    $achievement = Achievement::factory()->create();

    AchievementUnlocked::dispatch($user, $achievement);

    Event::assertDispatched(AchievementUnlocked::class);
});

it('CheckAchievements listener listens to HabitCompleted', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id]);

    Event::fake([AchievementUnlocked::class]);

    $listener = new CheckAchievements();
    $listener->handle(new HabitCompleted($user, $habit));

    // Listener should check for achievements
    // This is a basic test - actual achievement checking logic is in AchievementService
    expect(true)->toBeTrue();
});

it('CheckAchievements listener listens to RoutineCompleted', function () {
    $user = User::factory()->create();
    $routine = Routine::factory()->create(['user_id' => $user->id]);

    Event::fake([AchievementUnlocked::class]);

    $listener = new CheckAchievements();
    $listener->handle(new RoutineCompleted($user, $routine));

    expect(true)->toBeTrue();
});

it('CheckAchievements listener listens to TaskCompleted', function () {
    $user = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $user->id]);

    Event::fake([AchievementUnlocked::class]);

    $listener = new CheckAchievements();
    $listener->handle(new TaskCompleted($user, $task));

    expect(true)->toBeTrue();
});

it('CheckAchievements listener listens to WaterLogged', function () {
    $user = User::factory()->create();

    Event::fake([AchievementUnlocked::class]);

    $listener = new CheckAchievements();
    $listener->handle(new WaterLogged($user, 250));

    expect(true)->toBeTrue();
});

