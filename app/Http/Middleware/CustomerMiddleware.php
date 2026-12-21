<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        if (
            !$request->user() ||
            $request->user()->role !== 'customer'
        ) {
            abort(
                403,
                'Halaman ini hanya dapat diakses pelanggan.'
            );
        }

        return $next($request);
    }
}
