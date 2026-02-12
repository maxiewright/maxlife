<?php

namespace App\Events;

use App\Models\Routine;
use App\Models\RoutineCompletion;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RoutineCompleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public User $user,
        public Routine $routine,
        public ?RoutineCompletion $completion = null
    ) {}
}
