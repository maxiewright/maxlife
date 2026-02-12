<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMilestoneRequest;
use App\Http\Requests\UpdateMilestoneRequest;
use App\Models\Goal;
use App\Models\GoalMilestone;
use App\Services\GoalService;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    public function __construct(
        protected GoalService $goalService,
    ) {}

    public function store(StoreMilestoneRequest $request, Goal $goal): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $goal);

            $validated = $request->validated();

            $milestone = $goal->milestones()->create($validated);
            
            $this->goalService->calculateProgress($goal);

            return back()->with('success', 'Milestone added.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to add milestones to this goal.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error creating milestone', [
                'user_id' => auth()->id(),
                'goal_id' => $goal->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to add milestone. Please try again.']);
        }
    }

    public function update(Request $request, Goal $goal, GoalMilestone $milestone): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $goal);

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'date_start' => 'date',
                'date_end' => 'date|after_or_equal:date_start',
                'status' => 'string|in:pending,in_progress,completed,skipped',
                'notes' => 'nullable|string',
            ]);

            $milestone->update($validated);

            if ($request->input('status') === \App\Enums\MilestoneStatus::Completed->value && ! $milestone->completed_at) {
                $this->goalService->completeMilestone($milestone, $request->user());
            } else {
                $this->goalService->calculateProgress($goal);
            }

            return back()->with('success', 'Milestone updated.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to update this milestone.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updating milestone', [
                'user_id' => auth()->id(),
                'milestone_id' => $milestone->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to update milestone. Please try again.']);
        }
    }

    public function destroy(Goal $goal, GoalMilestone $milestone): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $goal);

            $milestone->delete();
            $this->goalService->calculateProgress($goal);

            return back()->with('success', 'Milestone deleted.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to delete this milestone.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting milestone', [
                'user_id' => auth()->id(),
                'milestone_id' => $milestone->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to delete milestone. Please try again.']);
        }
    }
}
