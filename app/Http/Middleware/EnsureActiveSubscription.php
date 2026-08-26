<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureActiveSubscription
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Le Super Admin n'est jamais bloqué par l'abonnement
        if ($user->isAdmin()) {
            return $next($request);
        }

        if (!$user->hasActiveSubscription()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Un abonnement actif est requis.'], 403);
            }
            return redirect()->route('subscription.required')
                ->with('warning', 'Un abonnement actif est requis pour accéder à cette fonctionnalité.');
        }

        return $next($request);
    }
}
