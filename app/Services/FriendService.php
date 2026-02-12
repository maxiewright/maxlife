<?php

namespace App\Services;

use App\Models\Friendship;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class FriendService
{
    public function sendRequest(User $sender, User $recipient): void
    {
        if ($sender->id === $recipient->id) {
            return;
        }

        // Check if existing relationship
        $exists = Friendship::where(function ($q) use ($sender, $recipient) {
            $q->where('user_id', $sender->id)->where('friend_id', $recipient->id);
        })->orWhere(function ($q) use ($sender, $recipient) {
            $q->where('user_id', $recipient->id)->where('friend_id', $sender->id);
        })->exists();

        if ($exists) {
            return;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($sender, $recipient) {
            Friendship::create([
                'user_id' => $sender->id,
                'friend_id' => $recipient->id,
                'status' => \App\Enums\FriendshipStatus::Pending->value,
            ]);
        });

        // Notification could go here
    }

    public function acceptRequest(User $recipient, User $requester): void
    {
        $friendship = Friendship::where('user_id', $requester->id)
            ->where('friend_id', $recipient->id)
            ->pending()
            ->first();

        if ($friendship) {
            \Illuminate\Support\Facades\DB::transaction(function () use ($friendship) {
                $friendship->update([
                    'status' => \App\Enums\FriendshipStatus::Accepted->value,
                    'accepted_at' => now(),
                ]);
            });
        }
    }

    public function getFriends(User $user): Collection
    {
        // This is complex because friendship is bidirectional but stored directionally?
        // Actually we stored it as user_id -> friend_id.
        // Usually need to check both directions OR duplicate rows.
        // For simplicity:
        return User::whereHas('friendships', function ($q) use ($user) {
            $q->where('friend_id', $user->id)
                ->accepted();
        })->orWhereHas('friendRequestsSent', function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->accepted();
        })->get();
    }
}
