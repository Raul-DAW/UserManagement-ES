<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdvancedMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        if($user == null){
          return redirect()->route('login');
        }
       if ($user->rol != 'admin' && $user->rol != 'advanced') {
    abort(403, 'Acceso denegado');
}
        return $next($request);
    }
}
