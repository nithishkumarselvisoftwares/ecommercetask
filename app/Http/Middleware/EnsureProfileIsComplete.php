<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileIsComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isSuperAdmin() || $request->user()?->hasCompleteProfile()) {
            return $next($request);
        }

        return redirect()
            ->route('profile.complete')
            ->with('warning', 'Please complete your delivery address first.');
    }
}
