<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleDriver
{
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('driver')->check()) {
            return redirect('/driver/login');
        }

        return $next($request);
    }
}
