<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureRateLimiting();

        \Illuminate\Support\Facades\Event::listen([
            \App\Events\HabitCompleted::class,
            \App\Events\RoutineCompleted::class,
            \App\Events\TaskCompleted::class,
            \App\Events\WaterLogged::class,
        ], \App\Listeners\CheckAchievements::class);

        // Invalidate user stats cache when activities are completed
        \Illuminate\Support\Facades\Event::listen([
            \App\Events\HabitCompleted::class,
            \App\Events\RoutineCompleted::class,
            \App\Events\TaskCompleted::class,
            \App\Events\WaterLogged::class,
        ], \App\Listeners\InvalidateUserStatsCache::class);
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null
        );
    }

    /**
     * Configure rate limiting for the application.
     */
    protected function configureRateLimiting(): void
    {
        // General API rate limiting - 60 requests per minute per user/IP
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // AI Chat rate limiting - stricter limits due to API costs
        RateLimiter::for('ai-chat', function (Request $request) {
            return Limit::perMinute(10)
                ->by($request->user()?->id ?: $request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Too many requests. Please wait before sending another message.',
                    ], 429, $headers);
                });
        });

        // AI Insights rate limiting - cacheable, so less strict
        RateLimiter::for('ai-insights', function (Request $request) {
            return Limit::perHour(20)->by($request->user()?->id ?: $request->ip());
        });

        // General web routes rate limiting
        RateLimiter::for('web', function (Request $request) {
            return Limit::perMinute(100)->by($request->user()?->id ?: $request->ip());
        });

        // File upload rate limiting
        RateLimiter::for('uploads', function (Request $request) {
            return Limit::perHour(20)->by($request->user()?->id ?: $request->ip());
        });
    }
}
