<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Vérifie que l'utilisateur a l'un des rôles requis.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $roles  Liste de rôles séparés par virgule
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $roles)
    {
        $user = Auth::user();

        if (!$user) {
            // Pas connecté : redirection vers login
            return redirect()->route('login')->with('error', 'Vous devez vous connecter.');
        }

        // Sépare les rôles en tableau
        $rolesArray = array_map('trim', explode(',', $roles));

        // Vérifie si l'utilisateur a l'un des rôles
        if (!in_array($user->role, $rolesArray)) {
            return redirect()->route('home')
                ->with('error', 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        return $next($request);
    }
}
