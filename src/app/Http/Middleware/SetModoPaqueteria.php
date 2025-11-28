<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class SetModoPaqueteria {
    public function handle($request, Closure $next, $valor) {
        if (Auth::check() && (int) Auth::user()->Franquicia === 1) {
            session(['modo_paqueteria' => (int) $valor]);
        }
        return $next($request);
    }
}
