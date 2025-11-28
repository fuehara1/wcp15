<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\User;

class Franquicias
{
    public function handle(Request $request, Closure $next)
    {
        $user = User::find(Auth::user()->id);
        // dd($user->Franquicia);
        if ($user->Franquicia != 1 && $user->Franquicia !== 0) {
            return redirect('/home');
        }

        return $next($request);
    }
}
