<?php

use App\Models\MotivationQuote;
use App\Services\MotivationService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('gets daily quote from database', function () {
    MotivationQuote::factory()->create([
        'quote' => 'Test Quote',
        'author' => 'Test Author',
        'category' => 'general',
    ]);

    $service = new MotivationService;
    $quote = $service->getDailyQuote();

    expect($quote)->not->toBeNull()
        ->and($quote->quote)->toBe('Test Quote')
        ->and($quote->author)->toBe('Test Author');
});

it('caches daily quote', function () {
    MotivationQuote::factory()->create(['quote' => 'Cached Quote']);

    $service = new MotivationService;

    // First call
    $quote1 = $service->getDailyQuote();

    // Second call should return same cached quote
    $quote2 = $service->getDailyQuote();

    expect($quote1->id)->toBe($quote2->id);
});
