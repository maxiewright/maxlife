<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGoalRequest;
use App\Http\Requests\UpdateGoalRequest;
use App\Http\Resources\GoalResource;
use App\Models\Goal;
use App\Services\GoalService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GoalController extends Controller
{
    public function __construct(
        protected GoalService $goalService,
    ) {}

    public function index(Request $request): \Inertia\Response
    {
        try {
            $goals = $request->user()->goals()
                ->withCount('milestones')
                ->orderBy('sort_order')
                ->orderBy('created_at', 'desc')
                ->get();

            return Inertia::render('Goals/Index', [
                'goals' => GoalResource::collection($goals),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading goals', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load goals. Please try again.']);
        }
    }

    public function create(): \Inertia\Response
    {
        try {
            return Inertia::render('Goals/Create');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading goal create page', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load page. Please try again.']);
        }
    }

    public function store(StoreGoalRequest $request): \Illuminate\Http\RedirectResponse
    {
        try {
            $validated = $request->validated();

            $goal = $request->user()->goals()->create(array_merge($validated, [
                'status' => \App\Enums\GoalStatus::NotStarted->value,
                'progress_percentage' => 0,
            ]));

            return redirect()->route('goals.show', $goal)->with('success', 'Goal created successfully.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error creating goal', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to create goal. Please try again.']);
        }
    }

    public function show(Goal $goal): \Inertia\Response|\Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('view', $goal);

            $goal->load([
                'milestones' => fn ($q) => $q->orderBy('sort_order'),
                'protocols' => fn ($q) => $q->orderBy('sort_order'),
            ]);

            return Inertia::render('Goals/Show', [
                'goal' => new GoalResource($goal),
            ]);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to view this goal.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading goal', [
                'user_id' => auth()->id(),
                'goal_id' => $goal->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load goal. Please try again.']);
        }
    }

    public function update(UpdateGoalRequest $request, Goal $goal): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $goal);

            $validated = $request->validated();

            $goal->update($validated);

            return back()->with('success', 'Goal updated successfully.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to update this goal.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updating goal', [
                'user_id' => auth()->id(),
                'goal_id' => $goal->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to update goal. Please try again.']);
        }
    }

    public function destroy(Goal $goal): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('delete', $goal);

            $goal->delete();

            return redirect()->route('goals.index')->with('success', 'Goal deleted successfully.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to delete this goal.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting goal', [
                'user_id' => auth()->id(),
                'goal_id' => $goal->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to delete goal. Please try again.']);
        }
    }

    public function duplicate(Goal $goal): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('view', $goal);

            $newGoal = $this->goalService->duplicateGoal($goal, auth()->user());

            return redirect()->route('goals.show', $newGoal)->with('success', 'Goal duplicated successfully.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to duplicate this goal.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error duplicating goal', [
                'user_id' => auth()->id(),
                'goal_id' => $goal->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to duplicate goal. Please try again.']);
        }
    }

    public function print(Goal $goal): \Inertia\Response
    {
        try {
            $this->authorize('view', $goal);

            $goal->load([
                'milestones' => fn ($q) => $q->orderBy('sort_order'),
                'protocols' => fn ($q) => $q->orderBy('sort_order'),
            ]);

            return Inertia::render('Goals/Print', [
                'goal' => new GoalResource($goal),
            ]);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to view this goal.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading goal for print', [
                'user_id' => auth()->id(),
                'goal_id' => $goal->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load goal. Please try again.']);
        }
    }
}
