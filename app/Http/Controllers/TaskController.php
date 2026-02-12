<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\GamificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function __construct(protected GamificationService $gamification) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): \Inertia\Response
    {
        try {
            $user = auth()->user();

            return Inertia::render('Tasks/Index', [
                'tasks' => $user->tasks()
                    ->notCompleted()
                    ->orderBy('due_date', 'asc')
                    ->orderBy('sort_order', 'asc')
                    ->get(),
                'completedTasks' => $user->tasks()
                    ->completed()
                    ->whereDate('completed_at', today())
                    ->orderBy('completed_at', 'desc')
                    ->get(),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading tasks', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to load tasks. Please try again.']);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): \Illuminate\Http\RedirectResponse
    {
        try {
            $validated = $request->validated();

            $user = $request->user();
            $user->tasks()->create(array_merge($validated, [
                'status' => \App\Enums\TaskStatus::Pending->value,
                'sort_order' => $user->tasks()->max('sort_order') + 1,
            ]));

            return redirect()->back()->with('success', 'Task created successfully.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error creating task', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to create task. Please try again.']);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $task);

            $validated = $request->validated();

            $task->update($validated);

            return redirect()->back()->with('success', 'Task updated successfully.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to update this task.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updating task', [
                'user_id' => auth()->id(),
                'task_id' => $task->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to update task. Please try again.']);
        }
    }

    /**
     * Mark content as complete.
     */
    public function complete(Request $request, Task $task): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('update', $task);

            if ($task->status === \App\Enums\TaskStatus::Completed) {
                // Toggle back to pending?
                $task->update([
                    'status' => \App\Enums\TaskStatus::Pending->value,
                    'completed_at' => null,
                ]);

                return redirect()->back()->with('success', 'Task marked as pending.');
            }

            $task->update([
                'status' => \App\Enums\TaskStatus::Completed->value,
                'completed_at' => now(),
            ]);

            // Award XP
            if ($task->xp_value > 0) {
                $this->gamification->awardXp($request->user(), $task->xp_value, "Completed task: {$task->title}");
            }

            \App\Events\TaskCompleted::dispatch($request->user(), $task);

            return redirect()->back()->with('success', 'Task completed!');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to complete this task.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error completing task', [
                'user_id' => auth()->id(),
                'task_id' => $task->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to complete task. Please try again.']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): \Illuminate\Http\RedirectResponse
    {
        try {
            $this->authorize('delete', $task);

            $task->delete();

            return redirect()->back()->with('success', 'Task deleted successfully.');
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->withErrors(['message' => 'You are not authorized to delete this task.']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting task', [
                'user_id' => auth()->id(),
                'task_id' => $task->id,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['message' => 'Failed to delete task. Please try again.']);
        }
    }
}
