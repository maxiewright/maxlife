<?php

use App\Models\User;
use App\Services\GamificationService;

it('awards xp and updates user stats', function () {
    $user = User::factory()->create();
    $service = new GamificationService;

    $service->awardXp($user, 50);
    $user->refresh();

    expect($user->stats->total_xp)->toBe(50)
        ->and($user->stats->current_xp)->toBe(50)
        ->and($user->stats->level)->toBe(1);
});

it('levels up user when threshold reached', function () {
    $user = User::factory()->create();
    $service = new GamificationService;

    // Level 1 threshold is 100 XP
    $service->awardXp($user, 110);

    $user->refresh();

    expect($user->stats->level)->toBe(2)
        ->and($user->stats->total_xp)->toBe(110)
        ->and($user->stats->current_xp)->toBe(10); // 110 - 100 = 10
});

it('handles multiple level ups at once', function () {
    $user = User::factory()->create();
    $service = new GamificationService;

    // Level 1 (100), Level 2 (100), Level 3 (100) -> 300 XP needed to hit Lvl 4
    // Wait, threshold 1-10 is 100 per level.
    // Lvl 1 -> 2 needs 100.
    // Lvl 2 -> 3 needs 100.
    // Total 200 XP from 0 should put at Level 3 with 0 XP.

    $service->awardXp($user, 250); // Should be Level 3 with 50 XP

    $user->refresh();

    expect($user->stats->level)->toBe(3)
        ->and($user->stats->total_xp)->toBe(250)
        ->and($user->stats->current_xp)->toBe(50);
});
