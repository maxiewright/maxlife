<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    public function check(): JsonResponse
    {
        $status = [
            'status' => 'ok',
            'timestamp' => now()->toIso8601String(),
            'checks' => [],
        ];

        // Database check
        try {
            DB::connection()->getPdo();
            $status['checks']['database'] = 'ok';
        } catch (\Exception $e) {
            $status['status'] = 'degraded';
            $status['checks']['database'] = 'failed';
        }

        // Cache check
        try {
            Cache::put('health_check', 'ok', 10);
            $status['checks']['cache'] = Cache::get('health_check') === 'ok' ? 'ok' : 'failed';
        } catch (\Exception $e) {
            $status['status'] = 'degraded';
            $status['checks']['cache'] = 'failed';
        }

        // Queue check (if Redis is used)
        if (config('queue.default') === 'redis') {
            try {
                \Illuminate\Support\Facades\Redis::connection()->ping();
                $status['checks']['queue'] = 'ok';
            } catch (\Exception $e) {
                $status['status'] = 'degraded';
                $status['checks']['queue'] = 'failed';
            }
        }

        $httpStatus = $status['status'] === 'ok' ? 200 : 503;

        return response()->json($status, $httpStatus);
    }
}

