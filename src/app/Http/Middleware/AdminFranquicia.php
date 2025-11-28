<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\User;

class AdminFranquicia
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->can('controltotal')) {
            return $next($request);
        }

        return redirect('/home');
    }
}
