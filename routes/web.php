<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::get('/health', [\App\Http\Controllers\HealthController::class, 'check'])->name('health');

Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::get('dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('goals', \App\Http\Controllers\GoalController::class);
    Route::post('/goals/{goal}/duplicate', [\App\Http\Controllers\GoalController::class, 'duplicate'])->name('goals.duplicate');
    Route::get('/goals/{goal}/print', [\App\Http\Controllers\GoalController::class, 'print'])->name('goals.print');

    // Nested resources for milestones and protocols
    Route::resource('goals.milestones', \App\Http\Controllers\MilestoneController::class)->only(['store', 'update', 'destroy']);
    Route::resource('goals.protocols', \App\Http\Controllers\ProtocolController::class)->only(['store', 'update', 'destroy']);

    // Habits
    Route::resource('habits', \App\Http\Controllers\HabitController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('/habits/{habit}/log', [\App\Http\Controllers\HabitLogController::class, 'store'])->name('habits.log');

    // Routines
    Route::resource('routines', \App\Http\Controllers\RoutineController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('/routines/{routine}/complete', [\App\Http\Controllers\RoutineCompletionController::class, 'store'])->name('routines.complete');

    // Tasks
    Route::resource('tasks', \App\Http\Controllers\TaskController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('/tasks/{task}/complete', [\App\Http\Controllers\TaskController::class, 'complete'])->name('tasks.complete');

    // Water
    Route::post('/water-logs', [\App\Http\Controllers\WaterLogController::class, 'store'])->name('water-logs.store');

    // Workouts (placeholder for future implementation)
    Route::get('/workouts', function () {
        return Inertia::render('Workouts/Index');
    })->name('workouts.index');

    // Gamification & Social
    Route::get('/achievements', [\App\Http\Controllers\AchievementController::class, 'index'])->name('achievements.index');
    Route::get('/motivation', [\App\Http\Controllers\MotivationController::class, 'index'])->name('motivation.index');
    Route::get('/friends', [\App\Http\Controllers\FriendController::class, 'index'])->name('friends.index');
    Route::post('/friends', [\App\Http\Controllers\FriendController::class, 'store'])->name('friends.store');
    Route::patch('/friends/{user}', [\App\Http\Controllers\FriendController::class, 'update'])->name('friends.update');
    Route::post('/motivation/{quote}/favorite', [\App\Http\Controllers\MotivationController::class, 'toggleFavorite'])->name('motivation.favorite');
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');

    // AI Coach - with rate limiting
    Route::get('/ai-coach', [\App\Http\Controllers\AICoachController::class, 'index'])->name('ai.index');
    Route::post('/ai-coach/chat', [\App\Http\Controllers\AICoachController::class, 'chat'])
        ->middleware('throttle:ai-chat')
        ->name('ai.chat');
    Route::get('/ai-coach/insights', [\App\Http\Controllers\AICoachController::class, 'insights'])
        ->middleware('throttle:ai-insights')
        ->name('ai.insights');
});

require __DIR__.'/settings.php';
