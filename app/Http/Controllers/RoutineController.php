<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoutineRequest;
use App\Http\Requests\UpdateRoutineRequest;
use App\Models\Routine;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RoutineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): \Inertia\Response
    {
        try {
            $user = auth()->user();

            return Inertia::render('Routines/Index', [
                'routines' => $user->routines()
                    ->with(['completions' => function ($query) {
                        $query->where('completed_date', now()->format('Y-m-d'));
                    }])
                    ->orderBy('sort_order', 'asc')
                    ->get(),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading routines', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load routines. Please try again.']);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoutineRequest $request): \Illuminate\Http\RedirectResponse
    {
        try {
            $validated = $request->validated();

            $user = $request->user();
            $user->routines()->create(array_merge($validated, [
                'is_active' => true,
                'sort_order' => $user->routines()->max('sort_order') + 1,
            ]));

            return redirect()->back()->with('success', 'Routine created successfully.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error creating routine', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to create routine. Please try again.']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoutineRequest $request, Routine $routine): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $routine);

            $validated = $request->validated();

            $routine->update($validated);

            return redirect()->back()->with('success', 'Routine updated successfully.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to update this routine.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updating routine', [
                'user_id' => auth()->id(),
                'routine_id' => $routine->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to update routine. Please try again.']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Routine $routine): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('delete', $routine);

            $routine->delete();

            return redirect()->back()->with('success', 'Routine deleted successfully.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to delete this routine.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting routine', [
                'user_id' => auth()->id(),
                'routine_id' => $routine->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to delete routine. Please try again.']);
        }
    }
}
