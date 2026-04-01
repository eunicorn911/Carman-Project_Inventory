<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReadUpdateOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
    if ($request->isMethod('delete') || $request->isMethod('post')) {
        abort(403, 'Unauthorized action.');
    }
        return $next($request);
    }
}
