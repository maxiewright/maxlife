<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

test('user can log water', function () {
    $user = User::factory()->create();

    actingAs($user)
        ->post('/water-logs', [
            'amount_ml' => 250,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('water_logs', [
        'user_id' => $user->id,
        'amount_ml' => 250,
        'logged_date' => now()->format('Y-m-d 00:00:00'),
    ]);
});

test('logging water awards xp', function () {
    $user = User::factory()->create();

    // 250ml should give 5 XP (250 / 50 = 5)
    actingAs($user)
        ->post('/water-logs', ['amount_ml' => 250]);

    $user->refresh();
    expect($user->stats->total_xp)->toBe(5);

    // 500ml should give 10 XP more -> Total 15
    actingAs($user)
        ->post('/water-logs', ['amount_ml' => 500]);

    $user->refresh();
    expect($user->stats->total_xp)->toBe(15);
});
