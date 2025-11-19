<?php

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;

// class Authenticate
// {
//     public function handle(Request $request, Closure $next)
//     {
//         if (Auth::guest()) {
//             return redirect()->route('login');
//         }

//         return $next($request);
//     }
// }




namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('login');
        }
    }
}

