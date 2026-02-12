<?php

namespace App\Policies;

use App\Models\GoalMilestone;
use App\Models\User;

class GoalMilestonePolicy
{
    // Policies for Milestones are typically handled by GoalPolicy
    // since milestones belong to goals.
    // However, if we access milestones directly, we need this.
    // For now we mostly access via Goal, but let's implement basics.

    public function update(User $user, GoalMilestone $milestone): bool
    {
        return $user->id === $milestone->goal->user_id;
    }

    public function delete(User $user, GoalMilestone $milestone): bool
    {
        return $user->id === $milestone->goal->user_id;
    }
}
