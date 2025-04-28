<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WarehouseManagerMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = auth('admin')->user(); // استخدام حارس الأدمن

        if (!$admin || $admin->role !== 'WarehouseManager') {
            return response()->json(['message' => 'غير مصرح لك بالوصول.'], 403);
        }

        return $next($request);
    }
}
