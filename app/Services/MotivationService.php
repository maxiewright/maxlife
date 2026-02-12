<?php

namespace App\Services;

use App\Models\MotivationQuote;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class MotivationService
{
    /**
     * Get the "Daily Quote". Cached for 24 hours.
     */
    public function getDailyQuote(): ?MotivationQuote
    {
        return Cache::remember('daily_quote', 60 * 60 * 24, function () {
            return MotivationQuote::inRandomOrder()->first();
        });
    }

    /**
     * Toggle a quote as favorite for a user.
     */
    public function toggleFavorite(User $user, MotivationQuote $quote): void
    {
        $user->favoriteQuotes()->toggle($quote->id);
    }

    /**
     * Get user's favorite quotes.
     */
    public function getFavorites(User $user): Collection
    {
        return $user->favoriteQuotes()->get();
    }

    /**
     * Get available quotes (paginated logic usually handled in controller, but helper here).
     */
    public function getAllQuotes()
    {
        return MotivationQuote::query()->latest()->get();
    }
}
