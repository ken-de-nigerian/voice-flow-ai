<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class InternalSecretMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->header('X-Internal-Secret') !== config('services.agent.secret')) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
