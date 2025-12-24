<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}

// Register this in app/Http/Kernel.php:
// protected $middlewareAliases = [
//     'auth.admin' => \App\Http\Middleware\AdminAuthenticate::class,
// ];