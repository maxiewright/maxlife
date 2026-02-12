<?php

use App\Models\Goal;
use App\Models\Habit;
use App\Models\Routine;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

it('user can register and login', function () {
    $page = visit('/register');

    $page->assertSee('Register')
        ->assertNoJavascriptErrors()
        ->fill('name', 'Test User')
        ->fill('email', 'test@example.com')
        ->fill('password', 'password')
        ->fill('password_confirmation', 'password')
        ->click('Register')
        ->assertUrlIs('/dashboard')
        ->assertNoJavascriptErrors();
});

it('user can create a goal', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/goals/create');

    $page->assertSee('Create Goal')
        ->assertNoJavascriptErrors()
        ->fill('title', 'New Goal')
        ->fill('description', 'Goal description')
        ->fill('start_date', now()->format('Y-m-d'))
        ->fill('target_date', now()->addMonth()->format('Y-m-d'))
        ->select('priority', 'high')
        ->click('Create Goal')
        ->assertUrlIs('/goals/*')
        ->assertNoJavascriptErrors();
});

it('user can create a habit', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/habits');

    $page->assertNoJavascriptErrors()
        ->fill('name', 'Drink Water')
        ->select('frequency_type', 'daily')
        ->fill('frequency_target', '1')
        ->fill('xp_value', '10')
        ->click('Create Habit')
        ->assertNoJavascriptErrors();
});

it('user can log habit completion', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id, 'xp_value' => 10]);

    actingAs($user);

    $page = visit('/habits');

    $page->assertNoJavascriptErrors()
        ->click("Log {$habit->name}")
        ->assertNoJavascriptErrors();

    $habit->refresh();
    expect($habit->current_streak)->toBe(1);
});

it('user can create a task', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/tasks');

    $page->assertNoJavascriptErrors()
        ->fill('title', 'New Task')
        ->fill('description', 'Task description')
        ->fill('due_date', now()->addDay()->format('Y-m-d'))
        ->select('priority', 'high')
        ->fill('xp_value', '15')
        ->click('Create Task')
        ->assertNoJavascriptErrors();
});

it('user can complete a task', function () {
    $user = User::factory()->create();
    $task = Task::factory()->create([
        'user_id' => $user->id,
        'status' => 'pending',
        'xp_value' => 15,
    ]);

    actingAs($user);

    $page = visit('/tasks');

    $page->assertNoJavascriptErrors()
        ->click("Complete {$task->title}")
        ->assertNoJavascriptErrors();

    $task->refresh();
    expect($task->status)->toBe('completed');
});

it('user can create a routine', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/routines');

    $page->assertNoJavascriptErrors()
        ->fill('name', 'Morning Routine')
        ->fill('description', 'Daily morning routine')
        ->fill('xp_value', '20')
        ->click('Create Routine')
        ->assertNoJavascriptErrors();
});

it('user can complete a routine', function () {
    $user = User::factory()->create();
    $routine = Routine::factory()->create(['user_id' => $user->id, 'xp_value' => 20]);

    actingAs($user);

    $page = visit('/routines');

    $page->assertNoJavascriptErrors()
        ->click("Complete {$routine->name}")
        ->assertNoJavascriptErrors();
});

it('user can log water intake', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/dashboard');

    $page->assertNoJavascriptErrors()
        ->fill('amount_ml', '250')
        ->click('Log Water')
        ->assertNoJavascriptErrors();
});

it('user can view achievements', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/achievements');

    $page->assertSee('Achievements')
        ->assertNoJavascriptErrors();
});

it('user can send friend request', function () {
    $user = User::factory()->create();
    $friend = User::factory()->create();

    actingAs($user);

    $page = visit('/friends');

    $page->assertNoJavascriptErrors()
        ->fill('email', $friend->email)
        ->click('Send Request')
        ->assertNoJavascriptErrors();
});

it('user can accept friend request', function () {
    $user = User::factory()->create();
    $requester = User::factory()->create();

    \App\Models\Friendship::factory()->create([
        'user_id' => $requester->id,
        'friend_id' => $user->id,
        'status' => 'pending',
    ]);

    actingAs($user);

    $page = visit('/friends');

    $page->assertNoJavascriptErrors()
        ->click("Accept")
        ->assertNoJavascriptErrors();
});

it('user can chat with AI coach', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/ai-coach');

    $page->assertSee('AI Coach')
        ->assertNoJavascriptErrors()
        ->fill('message', 'Hello AI')
        ->click('Send')
        ->assertNoJavascriptErrors();
});

it('user can view dashboard', function () {
    $user = User::factory()->create();

    actingAs($user);

    $page = visit('/dashboard');

    $page->assertSee('Good')
        ->assertSee($user->name)
        ->assertNoJavascriptErrors();
});

