<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EstAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si l'utilisateur n'est pas admin, on renvoie une erreur 403 (accès interdit)
        if (! $request->user()?->estAdmin()) {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        // Sinon, on laisse passer la requête
        return $next($request);
    }
}
