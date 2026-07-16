<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Танҳо админ метавонад ба ин масирҳо дастрасӣ дошта бошад.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->is_admin) {
            abort(403, 'Шумо ба ин бахш дастрасӣ надоред.');
        }

        return $next($request);
    }
}
