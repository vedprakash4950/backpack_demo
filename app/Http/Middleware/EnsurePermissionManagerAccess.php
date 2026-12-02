<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermissionManagerAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = backpack_user();

        if (!$user || !$user->hasRole('Super Admin')) {
            abort(403, 'You are not authorized to access this module.');
        }

        return $next($request);
    }
}
