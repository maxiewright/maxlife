<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHabitRequest;
use App\Http\Requests\UpdateHabitRequest;
use App\Models\Habit;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HabitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): \Inertia\Response
    {
        try {
            $user = auth()->user();

            return Inertia::render('Habits/Index', [
                'habits' => $user->habits()
                    ->with(['logs' => function ($query) {
                        $query->where('logged_date', now()->format('Y-m-d'));
                    }])
                    ->orderBy('sort_order', 'asc')
                    ->get(),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading habits', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load habits. Please try again.']);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHabitRequest $request): \Illuminate\Http\RedirectResponse
    {
        try {
            $validated = $request->validated();

            $user = $request->user();
            $user->habits()->create(array_merge($validated, [
                'is_active' => true,
                'current_streak' => 0,
                'longest_streak' => 0,
                'sort_order' => $user->habits()->max('sort_order') + 1,
            ]));

            return redirect()->back()->with('success', 'Habit created successfully.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error creating habit', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to create habit. Please try again.']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHabitRequest $request, Habit $habit): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $habit);

            $validated = $request->validated();

            $habit->update($validated);

            return redirect()->back()->with('success', 'Habit updated successfully.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to update this habit.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updating habit', [
                'user_id' => auth()->id(),
                'habit_id' => $habit->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to update habit. Please try again.']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Habit $habit): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('delete', $habit);

            $habit->delete();

            return redirect()->back()->with('success', 'Habit deleted successfully.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to delete this habit.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting habit', [
                'user_id' => auth()->id(),
                'habit_id' => $habit->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to delete habit. Please try again.']);
        }
    }
}
