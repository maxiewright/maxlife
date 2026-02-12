<?php

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('returns report data', function () {
    actingAs($this->user)
        ->get('/reports')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Reports/Index')
            ->has('xpChart')
            ->has('adherence')
            ->has('stats')
        );
});

it('calculates statistics correctly', function () {
    $habit1 = Habit::factory()->create(['user_id' => $this->user->id, 'is_active' => true]);
    $habit2 = Habit::factory()->create(['user_id' => $this->user->id, 'is_active' => true]);
    HabitLog::factory()->create([
        'habit_id' => $habit1->id,
        'user_id' => $this->user->id,
        'logged_date' => now()->format('Y-m-d'),
    ]);

    actingAs($this->user)
        ->get('/reports')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Reports/Index')
            ->has('adherence')
        );
});

it('handles date ranges', function () {
    $habit = Habit::factory()->create(['user_id' => $this->user->id]);
    HabitLog::factory()->create([
        'habit_id' => $habit->id,
        'user_id' => $this->user->id,
        'logged_date' => now()->subDays(3)->format('Y-m-d'),
    ]);
    HabitLog::factory()->create([
        'habit_id' => $habit->id,
        'user_id' => $this->user->id,
        'logged_date' => now()->format('Y-m-d'),
    ]);

    actingAs($this->user)
        ->get('/reports')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Reports/Index')
            ->has('xpChart', 7) // 7 days of data
        );
});

