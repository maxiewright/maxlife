<?php

use App\Models\Goal;
use App\Models\GoalMilestone;
use App\Models\Habit;
use App\Models\Routine;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->otherUser = User::factory()->create();
});

describe('GoalPolicy', function () {
    it('allows authenticated users to view any goals', function () {
        expect($this->user->can('viewAny', Goal::class))->toBeTrue();
    });

    it('allows user to view own goal', function () {
        $goal = Goal::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('view', $goal))->toBeTrue();
    });

    it('denies user from viewing other user goal', function () {
        $goal = Goal::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('view', $goal))->toBeFalse();
    });

    it('allows authenticated users to create goals', function () {
        expect($this->user->can('create', Goal::class))->toBeTrue();
    });

    it('allows user to update own goal', function () {
        $goal = Goal::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('update', $goal))->toBeTrue();
    });

    it('denies user from updating other user goal', function () {
        $goal = Goal::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('update', $goal))->toBeFalse();
    });

    it('allows user to delete own goal', function () {
        $goal = Goal::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('delete', $goal))->toBeTrue();
    });

    it('denies user from deleting other user goal', function () {
        $goal = Goal::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('delete', $goal))->toBeFalse();
    });
});

describe('HabitPolicy', function () {
    it('allows authenticated users to view any habits', function () {
        expect($this->user->can('viewAny', Habit::class))->toBeTrue();
    });

    it('allows user to view own habit', function () {
        $habit = Habit::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('view', $habit))->toBeTrue();
    });

    it('denies user from viewing other user habit', function () {
        $habit = Habit::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('view', $habit))->toBeFalse();
    });

    it('allows authenticated users to create habits', function () {
        expect($this->user->can('create', Habit::class))->toBeTrue();
    });

    it('allows user to update own habit', function () {
        $habit = Habit::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('update', $habit))->toBeTrue();
    });

    it('denies user from updating other user habit', function () {
        $habit = Habit::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('update', $habit))->toBeFalse();
    });

    it('allows user to delete own habit', function () {
        $habit = Habit::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('delete', $habit))->toBeTrue();
    });

    it('denies user from deleting other user habit', function () {
        $habit = Habit::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('delete', $habit))->toBeFalse();
    });
});

describe('TaskPolicy', function () {
    it('allows authenticated users to view any tasks', function () {
        expect($this->user->can('viewAny', Task::class))->toBeTrue();
    });

    it('allows user to view own task', function () {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('view', $task))->toBeTrue();
    });

    it('denies user from viewing other user task', function () {
        $task = Task::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('view', $task))->toBeFalse();
    });

    it('allows authenticated users to create tasks', function () {
        expect($this->user->can('create', Task::class))->toBeTrue();
    });

    it('allows user to update own task', function () {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('update', $task))->toBeTrue();
    });

    it('denies user from updating other user task', function () {
        $task = Task::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('update', $task))->toBeFalse();
    });

    it('allows user to delete own task', function () {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('delete', $task))->toBeTrue();
    });

    it('denies user from deleting other user task', function () {
        $task = Task::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('delete', $task))->toBeFalse();
    });
});

describe('RoutinePolicy', function () {
    it('allows authenticated users to view any routines', function () {
        expect($this->user->can('viewAny', Routine::class))->toBeTrue();
    });

    it('allows user to view own routine', function () {
        $routine = Routine::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('view', $routine))->toBeTrue();
    });

    it('denies user from viewing other user routine', function () {
        $routine = Routine::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('view', $routine))->toBeFalse();
    });

    it('allows authenticated users to create routines', function () {
        expect($this->user->can('create', Routine::class))->toBeTrue();
    });

    it('allows user to update own routine', function () {
        $routine = Routine::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('update', $routine))->toBeTrue();
    });

    it('denies user from updating other user routine', function () {
        $routine = Routine::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('update', $routine))->toBeFalse();
    });

    it('allows user to delete own routine', function () {
        $routine = Routine::factory()->create(['user_id' => $this->user->id]);

        expect($this->user->can('delete', $routine))->toBeTrue();
    });

    it('denies user from deleting other user routine', function () {
        $routine = Routine::factory()->create(['user_id' => $this->otherUser->id]);

        expect($this->user->can('delete', $routine))->toBeFalse();
    });
});

describe('GoalMilestonePolicy', function () {
    it('allows user to update milestone if owns parent goal', function () {
        $goal = Goal::factory()->create(['user_id' => $this->user->id]);
        $milestone = GoalMilestone::factory()->create(['goal_id' => $goal->id]);

        expect($this->user->can('update', $milestone))->toBeTrue();
    });

    it('denies user from updating milestone if does not own parent goal', function () {
        $goal = Goal::factory()->create(['user_id' => $this->otherUser->id]);
        $milestone = GoalMilestone::factory()->create(['goal_id' => $goal->id]);

        expect($this->user->can('update', $milestone))->toBeFalse();
    });

    it('allows user to delete milestone if owns parent goal', function () {
        $goal = Goal::factory()->create(['user_id' => $this->user->id]);
        $milestone = GoalMilestone::factory()->create(['goal_id' => $goal->id]);

        expect($this->user->can('delete', $milestone))->toBeTrue();
    });

    it('denies user from deleting milestone if does not own parent goal', function () {
        $goal = Goal::factory()->create(['user_id' => $this->otherUser->id]);
        $milestone = GoalMilestone::factory()->create(['goal_id' => $goal->id]);

        expect($this->user->can('delete', $milestone))->toBeFalse();
    });
});

