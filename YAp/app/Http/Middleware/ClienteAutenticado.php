<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ClienteAutenticado
{
    public function handle(Request $request, Closure $next)
    {
        
        if (!$request->session()->has('usuario_id')) {
            return redirect()->route('login')->with('error', 'Você precisa estar logado.');
        }

        
        return $next($request);
    }
}
