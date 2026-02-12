<?php

namespace App\Services;

use App\Models\User;

class GamificationService
{
    /**
     * Level thresholds.
     */
    protected const THRESHOLD_1_10 = 100;

    protected const THRESHOLD_11_25 = 250;

    protected const THRESHOLD_26_50 = 500;

    protected const THRESHOLD_51_100 = 1000;

    /**
     * Award XP to a user and handle level ups.
     */
    public function awardXp(User $user, int $amount, string $reason = 'activity'): void
    {
        $stats = $user->stats ?? $user->stats()->create();
        $user->setRelation('stats', $stats);

        $stats->total_xp += $amount;
        $stats->current_xp += $amount;
        $stats->save();

        $this->checkLevelUp($user);
    }

    /**
     * Check if user should level up based on current XP.
     */
    public function checkLevelUp(User $user): ?int
    {
        $stats = $user->stats;

        if (! $stats) {
            return null;
        }

        $currentLevel = $stats->level;
        $xpNeeded = $this->xpForNextLevel($currentLevel);

        $newLevel = $currentLevel;

        while ($stats->current_xp >= $xpNeeded) {
            $stats->current_xp -= $xpNeeded;
            $newLevel++;
            $xpNeeded = $this->xpForNextLevel($newLevel);
        }

        if ($newLevel > $currentLevel) {
            $stats->level = $newLevel;
            $stats->save();

            // In a real app, we would fire an event here: LevelUp::dispatch($user, $newLevel);
            return $newLevel;
        }

        if ($stats->isDirty('current_xp')) {
            $stats->save();
        }

        return null;
    }

    /**
     * Calculate XP needed for the next level.
     */
    public function xpForNextLevel(int $currentLevel): int
    {
        if ($currentLevel < 11) {
            return self::THRESHOLD_1_10;
        } elseif ($currentLevel < 26) {
            return self::THRESHOLD_11_25;
        } elseif ($currentLevel < 51) {
            return self::THRESHOLD_26_50;
        } else {
            return self::THRESHOLD_51_100;
        }
    }

    /**
     * Calculate level from total XP (helper method).
     */
    public function calculateLevel(int $totalXp): int
    {
        // This is complex because thresholds change.
        // It's easier to simulate the level up process.
        $level = 1;
        $xp = $totalXp;

        while (true) {
            $needed = $this->xpForNextLevel($level);
            if ($xp >= $needed) {
                $xp -= $needed;
                $level++;
            } else {
                break;
            }
        }

        return $level;
    }
}
