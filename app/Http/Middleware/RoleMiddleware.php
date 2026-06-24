<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // If not logged in at all
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // If user has no role assigned
        if (!$user->role) {
            abort(403, 'No role assigned to your account.');
        }

        // Check if user's role matches any of the allowed roles
        if (!in_array($user->role->name, $roles)) {
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}