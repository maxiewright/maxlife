<?php

use App\Models\Friendship;
use App\Models\User;
use App\Services\FriendService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns accepted friendships', function () {
    $user = User::factory()->create();
    $friend1 = User::factory()->create();
    $friend2 = User::factory()->create();

    Friendship::factory()->create([
        'user_id' => $friend1->id,
        'friend_id' => $user->id,
        'status' => 'accepted',
    ]);
    Friendship::factory()->create([
        'user_id' => $friend2->id,
        'friend_id' => $user->id,
        'status' => 'pending',
    ]);

    $service = new FriendService();
    $friends = $service->getFriends($user);

    expect($friends)->toHaveCount(1)
        ->and($friends->first()->id)->toBe($friend1->id);
});

it('eager loads user relationship', function () {
    $user = User::factory()->create();
    $friend = User::factory()->create();

    Friendship::factory()->create([
        'user_id' => $friend->id,
        'friend_id' => $user->id,
        'status' => 'accepted',
    ]);

    $service = new FriendService();
    $friends = $service->getFriends($user);

    expect($friends->first()->relationLoaded('friendships'))->toBeTrue();
});

it('creates friendship with pending status', function () {
    $sender = User::factory()->create();
    $recipient = User::factory()->create();

    $service = new FriendService();
    $service->sendRequest($sender, $recipient);

    $this->assertDatabaseHas('friendships', [
        'user_id' => $sender->id,
        'friend_id' => $recipient->id,
        'status' => 'pending',
    ]);
});

it('prevents duplicate requests', function () {
    $sender = User::factory()->create();
    $recipient = User::factory()->create();

    Friendship::factory()->create([
        'user_id' => $sender->id,
        'friend_id' => $recipient->id,
        'status' => 'pending',
    ]);

    $service = new FriendService();
    $service->sendRequest($sender, $recipient);

    $this->assertDatabaseCount('friendships', 1);
});

it('handles existing friendship', function () {
    $sender = User::factory()->create();
    $recipient = User::factory()->create();

    Friendship::factory()->create([
        'user_id' => $sender->id,
        'friend_id' => $recipient->id,
        'status' => 'accepted',
    ]);

    $service = new FriendService();
    $service->sendRequest($sender, $recipient);

    $this->assertDatabaseCount('friendships', 1);
});

it('updates friendship status to accepted', function () {
    $recipient = User::factory()->create();
    $requester = User::factory()->create();

    $friendship = Friendship::factory()->create([
        'user_id' => $requester->id,
        'friend_id' => $recipient->id,
        'status' => 'pending',
    ]);

    $service = new FriendService();
    $service->acceptRequest($recipient, $requester);

    $friendship->refresh();
    expect($friendship->status)->toBe('accepted')
        ->and($friendship->accepted_at)->not->toBeNull();
});

it('validates request exists when accepting', function () {
    $recipient = User::factory()->create();
    $requester = User::factory()->create();

    $service = new FriendService();
    $service->acceptRequest($recipient, $requester);

    $this->assertDatabaseMissing('friendships', [
        'user_id' => $requester->id,
        'friend_id' => $recipient->id,
        'status' => 'accepted',
    ]);
});

