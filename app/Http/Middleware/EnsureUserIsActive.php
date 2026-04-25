<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user()->status !== 'active') {
            auth()->logout();

            return redirect('/login')->withErrors([
                'email' => 'Hisob faol emas yoki bloklangan.',
            ]);
        }

        return $next($request);
    }
}
