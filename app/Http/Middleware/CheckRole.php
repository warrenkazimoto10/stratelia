<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('login');
        }

        $user = auth()->user();
        
        switch ($role) {
            case 'admin_general':
                if (!$user->isAdminGeneral()) {
                    abort(403, 'Accès réservé aux administrateurs généraux');
                }
                break;
            case 'owner_os':
                if (!$user->isOwner() && !$user->isOwnerOS() && !$user->isAdminGeneral()) {
                    abort(403, 'Accès réservé aux owners d\'objectifs stratégiques');
                }
                break;
            case 'owner_osp':
                if (!$user->isOwner() && !$user->isOwnerOSP() && !$user->isOwnerOS() && !$user->isAdminGeneral()) {
                    abort(403, 'Accès réservé aux owners d\'objectifs spécifiques');
                }
                break;
            default:
                abort(403, 'Rôle non reconnu');
        }

        return $next($request);
    }
}
