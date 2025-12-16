<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RtMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'rt') {
            // bisa redirect ke route lain atau abort
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
