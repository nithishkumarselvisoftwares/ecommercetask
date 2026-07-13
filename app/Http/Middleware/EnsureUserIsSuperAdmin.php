<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isSuperAdmin()) {
            return redirect()
                ->route('home')
                ->withErrors([
                    'authorization' => 'You do not have permission to access the Super Admin dashboard.',
                ]);
        }

        return $next($request);
    }
}
