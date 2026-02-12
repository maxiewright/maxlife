<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProtocolRequest;
use App\Http\Requests\UpdateProtocolRequest;
use App\Models\Goal;
use App\Models\GoalProtocol;
use Illuminate\Http\Request;

class ProtocolController extends Controller
{
    public function store(StoreProtocolRequest $request, Goal $goal): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $goal);

            $validated = $request->validated();

            $goal->protocols()->create($validated);

            return back()->with('success', 'Protocol added.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to add protocols to this goal.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error creating protocol', [
                'user_id' => auth()->id(),
                'goal_id' => $goal->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to add protocol. Please try again.']);
        }
    }

    public function update(UpdateProtocolRequest $request, Goal $goal, GoalProtocol $protocol): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $goal);

            $validated = $request->validated();

            $protocol->update($validated);

            return back()->with('success', 'Protocol updated.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to update this protocol.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updating protocol', [
                'user_id' => auth()->id(),
                'protocol_id' => $protocol->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to update protocol. Please try again.']);
        }
    }

    public function destroy(Goal $goal, GoalProtocol $protocol): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $goal);

            $protocol->delete();

            return back()->with('success', 'Protocol deleted.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to delete this protocol.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting protocol', [
                'user_id' => auth()->id(),
                'protocol_id' => $protocol->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to delete protocol. Please try again.']);
        }
    }
}
