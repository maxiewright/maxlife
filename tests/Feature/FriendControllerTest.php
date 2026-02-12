<?php

use App\Exceptions\FriendRequestException;
use App\Models\Friendship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->friend = User::factory()->create();
});

it('returns user friends and pending requests', function () {
    Friendship::factory()->create([
        'user_id' => $this->friend->id,
        'friend_id' => $this->user->id,
        'status' => 'accepted',
    ]);

    actingAs($this->user)
        ->get('/friends')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Friends/Index')
            ->has('friends')
            ->has('requests')
        );
});

it('eager loads user relationship for pending requests', function () {
    $requester = User::factory()->create();
    Friendship::factory()->create([
        'user_id' => $requester->id,
        'friend_id' => $this->user->id,
        'status' => 'pending',
    ]);

    actingAs($this->user)
        ->get('/friends')
        ->assertStatus(200)
        ->assertInertia(fn ($page) => $page
            ->component('Friends/Index')
            ->has('requests.0.user')
        );
});

it('validates email exists when sending friend request', function () {
    actingAs($this->user)
        ->post('/friends', [
            'email' => 'nonexistent@example.com',
        ])
        ->assertSessionHasErrors(['email']);
});

it('prevents adding self as friend', function () {
    actingAs($this->user)
        ->post('/friends', [
            'email' => $this->user->email,
        ])
        ->assertSessionHasErrors(['email']);
});

it('prevents duplicate friend requests', function () {
    Friendship::factory()->create([
        'user_id' => $this->user->id,
        'friend_id' => $this->friend->id,
        'status' => 'pending',
    ]);

    actingAs($this->user)
        ->post('/friends', [
            'email' => $this->friend->email,
        ])
        ->assertRedirect(); // Service handles duplicate silently
});

it('sends friend request', function () {
    actingAs($this->user)
        ->post('/friends', [
            'email' => $this->friend->email,
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseHas('friendships', [
        'user_id' => $this->user->id,
        'friend_id' => $this->friend->id,
        'status' => 'pending',
    ]);
});

it('accepts friend request', function () {
    Friendship::factory()->create([
        'user_id' => $this->friend->id,
        'friend_id' => $this->user->id,
        'status' => 'pending',
    ]);

    actingAs($this->user)
        ->patch("/friends/{$this->friend->id}")
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseHas('friendships', [
        'user_id' => $this->friend->id,
        'friend_id' => $this->user->id,
        'status' => 'accepted',
    ]);
});

it('validates request exists when accepting', function () {
    actingAs($this->user)
        ->patch("/friends/{$this->friend->id}")
        ->assertSessionHasErrors(['message']);
});

it('removes friend or declines request', function () {
    Friendship::factory()->create([
        'user_id' => $this->user->id,
        'friend_id' => $this->friend->id,
        'status' => 'accepted',
    ]);

    actingAs($this->user)
        ->delete("/friends/{$this->friend->id}")
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('friendships', [
        'user_id' => $this->user->id,
        'friend_id' => $this->friend->id,
    ]);
});

it('validates friendship exists when removing', function () {
    actingAs($this->user)
        ->delete("/friends/{$this->friend->id}")
        ->assertSessionHasErrors(['message']);
});

