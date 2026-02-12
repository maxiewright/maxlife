<?php

namespace App\Http\Controllers;

use App\Services\MotivationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MotivationController extends Controller
{
    public function __construct(protected MotivationService $motivationService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): \Inertia\Response
    {
        try {
            $quotes = $this->motivationService->getAllQuotes();
            $favorites = $this->motivationService->getFavorites($request->user())->pluck('id');
            $dailyQuote = $this->motivationService->getDailyQuote();

            return Inertia::render('Motivation/Index', [
                'quotes' => $quotes->map(function ($quote) use ($favorites) {
                    return array_merge($quote->toArray(), [
                        'is_favorite' => $favorites->contains($quote->id),
                    ]);
                }),
                'dailyQuote' => $dailyQuote,
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading motivation quotes', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load quotes. Please try again.']);
        }
    }

    /**
     * Toggle favorite status.
     * Use POST /motivation/{quote}/favorite
     */
    public function toggleFavorite(Request $request, \App\Models\MotivationQuote $quote): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->motivationService->toggleFavorite($request->user(), $quote);

            return redirect()->back();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error toggling favorite quote', [
                'user_id' => auth()->id(),
                'quote_id' => $quote->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to toggle favorite. Please try again.']);
        }
    }
}
