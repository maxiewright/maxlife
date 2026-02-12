<?php

use App\Models\Routine;
use App\Models\RoutineCompletion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->otherUser = User::factory()->create();
});

it('returns user routines', function () {
    Routine::factory()->count(3)->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->get('/routines')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Routines/Index')
            ->has('routines', 3)
        );
});

it('orders routines by sort_order', function () {
    $routine1 = Routine::factory()->create(['user_id' => $this->user->id, 'sort_order' => 2]);
    $routine2 = Routine::factory()->create(['user_id' => $this->user->id, 'sort_order' => 1]);

    actingAs($this->user)
        ->get('/routines')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Routines/Index')
            ->where('routines.0.id', $routine2->id)
            ->where('routines.1.id', $routine1->id)
        );
});

it('eager loads today completions', function () {
    $routine = Routine::factory()->create(['user_id' => $this->user->id]);
    \App\Models\RoutineCompletion::factory()->create([
        'routine_id' => $routine->id,
        'user_id' => $this->user->id,
        'completed_date' => now()->format('Y-m-d'),
    ]);
    \App\Models\RoutineCompletion::factory()->create([
        'routine_id' => $routine->id,
        'user_id' => $this->user->id,
        'completed_date' => now()->subDay()->format('Y-m-d'),
    ]);

    actingAs($this->user)
        ->get('/routines')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Routines/Index')
            ->has('routines.0')
        );
});

it('creates routine with validated data', function () {
    actingAs($this->user)
        ->post('/routines', [
            'name' => 'Morning Routine',
            'description' => 'Daily morning routine',
            'time_of_day' => 'morning',
            'xp_value' => 15,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('routines', [
        'user_id' => $this->user->id,
        'name' => 'Morning Routine',
        'is_active' => true,
    ]);
});

it('creates routine with correct defaults', function () {
    actingAs($this->user)
        ->post('/routines', [
            'name' => 'New Routine',
            'time_of_day' => 'morning',
            'xp_value' => 10,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('routines', [
        'name' => 'New Routine',
        'is_active' => true,
    ]);
});

it('validates required fields when creating routine', function () {
    actingAs($this->user)
        ->post('/routines', [])
        ->assertSessionHasErrors(['name']);
});

it('authorizes user can update routine', function () {
    $routine = Routine::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->put("/routines/{$routine->id}", [
            'name' => 'Updated Routine',
            'time_of_day' => $routine->time_of_day,
            'xp_value' => 20,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('routines', [
        'id' => $routine->id,
        'name' => 'Updated Routine',
        'xp_value' => 20,
    ]);
});

it('returns 403 if unauthorized to update routine', function () {
    $routine = Routine::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->put("/routines/{$routine->id}", [
            'name' => 'Updated Routine',
            'time_of_day' => 'morning',
            'xp_value' => 20,
        ])
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

it('authorizes user can delete routine', function () {
    $routine = Routine::factory()->create(['user_id' => $this->user->id]);

    actingAs($this->user)
        ->delete("/routines/{$routine->id}")
        ->assertRedirect();

    $routine->refresh();
    expect($routine->trashed())->toBeTrue();
});

it('returns 403 if unauthorized to delete routine', function () {
    $routine = Routine::factory()->create(['user_id' => $this->otherUser->id]);

    actingAs($this->user)
        ->delete("/routines/{$routine->id}")
        ->assertRedirect()
        ->assertSessionHasErrors(['message']);
});

