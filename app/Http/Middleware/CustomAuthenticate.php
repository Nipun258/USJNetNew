<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class CustomAuthenticate extends Middleware
{
    public function handle($request, Closure $next, ...$guards)
    {
        $env = config('app.env');

        if ($env === 'local2') {
            $this->authenticate($request, $guards);

            return $next($request);
        } else if (config('app.env') === 'local') {

            $accessToken = $request->session()->get('access_token');

            $start = microtime(true);
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get('http://localhost:8000/api/availability');
            $durationMs = (int) round((microtime(true) - $start) * 1000);

            Log::info('SSO availability API call', [
                'url' => 'http://localhost:8000/api/availability',
                'duration_ms' => $durationMs,
                'status' => $response->status(),
            ]);

            try {
                response($response['message']);
                $request->session()->put('callback_url', $request->fullUrl());
                return redirect()->guest(route('auth.login.sso'));
            } catch (Exception $ex) {
                return $next($request);
            }
        }

        // Fallback for other environments: default auth
        $this->authenticate($request, $guards);
        return $next($request);
    }
}
