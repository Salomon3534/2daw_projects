<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MinimumAge
{
    private const MINIMUM_AGE = 18;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $age = $request->user()?->age;

        if ($age === null || $age < self::MINIMUM_AGE) {
            return redirect()->route('bikes.index')->with('error', 'No tienes la edad minima requerida para visualizar esta pagina web');
        }

        return $next($request);
    }
}
