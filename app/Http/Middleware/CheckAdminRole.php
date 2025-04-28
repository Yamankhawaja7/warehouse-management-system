<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $admin = auth('admin')->user();

        if (!$admin || !in_array($admin->role, $roles)) {
            return response()->json(['message' => 'غير مصرح لك بالوصول.'], 403);
        }

        return $next($request);
    }
}
