<?php

namespace App\Enums;

enum GoalStatus: string
{
    case NotStarted = 'not_started';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Paused = 'paused';
    case Abandoned = 'abandoned';

    public function label(): string
    {
        return match ($this) {
            self::NotStarted => 'Not Started',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
            self::Paused => 'Paused',
            self::Abandoned => 'Abandoned',
        };
    }
}

