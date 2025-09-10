<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserAPIDetails
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (!auth()->check()) {
            return response()->json([
                "code" => 401,
                "message" => "Unauthorized"
            ], 401);
        }
        if (auth()->user()->role == 1 && ($request->is('api/projects*') || $request->is('api/tasks*'))) {
            return $next($request);
        }
        if (auth()->user()->role === 0 && ($request->is('api/user_tasks*') || $request->is('api/user_tasks_list*'))) {
            return $next($request);
        }

        return response()->json([
            "code" => 403,
            "message" => "Forbidden: Token expired or insufficient role"
        ], 403);
    }
}
