<?php

namespace App\Exceptions;

use Exception;

class FriendRequestException extends Exception
{
    public static function cannotAddSelf(): self
    {
        return new self('You cannot add yourself as a friend.', 400);
    }

    public static function alreadyFriends(): self
    {
        return new self('You are already friends with this user.', 400);
    }

    public static function requestAlreadyExists(): self
    {
        return new self('A friend request already exists between these users.', 400);
    }

    public static function requestNotFound(): self
    {
        return new self('Friend request not found.', 404);
    }

    public static function userNotFound(): self
    {
        return new self('User not found.', 404);
    }
}
