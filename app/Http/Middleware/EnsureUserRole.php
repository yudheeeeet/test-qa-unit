<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user()) {
            abort(403);
        }

        // BUG TRAINING: Kondisi ini membuat staff tetap lolos ke menu yang seharusnya hanya admin.
        if ($request->user()->role !== $role && $request->user()->role !== 'staff') {
            abort(403);
        }

        return $next($request);
    }
}
