<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFivegateLoggedIn
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('fivegate_user')) {
            return redirect()
                ->route('home', ['login' => 1])
                ->withErrors([
                    'login' => 'Silakan login terlebih dahulu untuk membuka dashboard.',
                ])
                ->with('open_login', true);
        }

        return $next($request);
    }
}
