<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AuthenticationLog;

class LogAuthenticationAttempts
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is('api/*/login') || $request->is('api/login')) {
            $isSuccessful = $response->getStatusCode() === 200;
            $boxName = explode('/', $request->path())[1] ?? 'unknown';

            AuthenticationLog::create([
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'box_name' => $boxName,
                'is_successful' => $isSuccessful,
                'details' => json_encode($request->except(['password', 'pattern', 'secret', 'password_confirmation']))
            ]);
        }

        return $response;
    }
}
