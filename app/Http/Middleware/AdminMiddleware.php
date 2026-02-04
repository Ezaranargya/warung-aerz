<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user adalah admin atau super_admin
        if (auth()->check() && in_array(auth()->user()->role, ['admin', 'super_admin'])) {
            return $next($request);
        }

        // Jika bukan admin, redirect atau abort
        abort(403, 'Unauthorized - Admin access required');
    }
}