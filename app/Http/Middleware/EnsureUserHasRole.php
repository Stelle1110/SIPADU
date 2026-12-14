<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if ($roles === []) {
            abort(403, 'Akses ditolak.');
        }

        $allowedRoles = [];

        foreach ($roles as $role) {
            $resolvedRole = UserRole::tryFrom(trim($role));

            if ($resolvedRole === null) {
                abort(403, 'Akses ditolak.');
            }

            $allowedRoles[] = $resolvedRole;
        }

        $user = $request->user();

        if (! $user || ! $user->hasRole(...$allowedRoles)) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
