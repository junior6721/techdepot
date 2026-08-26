<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $userRole = is_string($user->role) ? $user->role : $user->role->value;
        if (!in_array($userRole, $roles)) {
            abort(403, 'Acces non autorise.');
        }
        return $next($request);
    }
}
