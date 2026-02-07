<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Authenticate
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('pin_user_id')) {
            // Ако нема PIN логин, префрли на PIN login
            return redirect()->route('pin.login');
        }

        return $next($request);
    }
}
