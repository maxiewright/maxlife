<?php

namespace App\Services;

use App\Models\Goal;
use App\Models\GoalMilestone;
use Illuminate\Support\Facades\DB;

class GoalService
{
    public function __construct(
        protected GamificationService $gamification,
    ) {}

    /**
     * Calculate and update the progress percentage for a goal.
     */
    public function calculateProgress(Goal $goal): void
    {
        if ($goal->progress_type === 'milestone_based') {
            $total = $goal->milestones()->count();
            if ($total === 0) {
                $goal->update(['progress_percentage' => 0]);

                return;
            }

            $completed = $goal->milestones()->completed()->count();
            $percentage = (int) round(($completed / $total) * 100);

            $goal->update(['progress_percentage' => $percentage]);

            // Auto-complete goal if 100%?
            // Maybe optional, but for now let's leave it manual or separate trigger.
            // If we want to auto-complete:
            if ($percentage === 100 && $goal->status !== \App\Enums\GoalStatus::Completed) {
                // $this->completeGoal($goal); // Define this if needed
            }
        }
    }

    /**
     * Mark a milestone as complete and handle rewards.
     */
    public function completeMilestone(GoalMilestone $milestone, \App\Models\User $user): void
    {
        if ($milestone->status === \App\Enums\MilestoneStatus::Completed) {
            return;
        }

        DB::transaction(function () use ($milestone, $user) {
            $milestone->update([
                'status' => \App\Enums\MilestoneStatus::Completed->value,
                'completed_at' => now(),
            ]);

            // Award XP
            $this->gamification->awardXp($user, $milestone->xp_reward, "Completed milestone: {$milestone->title}");

            // Update Goal Progress
            $this->calculateProgress($milestone->goal);
        });
    }

    /**
     * Duplicate a goal structure.
     */
    public function duplicateGoal(Goal $goal, \App\Models\User $user): Goal
    {
        return DB::transaction(function () use ($goal, $user) {
            $newGoal = $goal->replicate(['user_id', 'status', 'completed_at', 'progress_percentage']);
            $newGoal->user_id = $user->id;
            $newGoal->status = \App\Enums\GoalStatus::NotStarted->value;
            $newGoal->title = $goal->title.' (Copy)';
            $newGoal->save();

            foreach ($goal->milestones as $milestone) {
                $newGoal->milestones()->create(
                    $milestone->replicate(['goal_id', 'status', 'completed_at'])->toArray()
                );
            }

            foreach ($goal->protocols as $protocol) {
                $newGoal->protocols()->create(
                    $protocol->replicate(['goal_id'])->toArray()
                );
            }

            return $newGoal;
        });
    }
}
