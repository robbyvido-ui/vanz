<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if (! $user || ! data_get($user, 'is_admin')) {
            abort(403, 'Anda tidak punya hak akses.');
        }
        return $next($request);
    }
}
