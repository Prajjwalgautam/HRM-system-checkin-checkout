<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (! Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        if (! Auth::guard('web')->user()->is_admin) {
            return redirect()->route('employee.dashboard');
        }

        return $next($request);
    }
}
