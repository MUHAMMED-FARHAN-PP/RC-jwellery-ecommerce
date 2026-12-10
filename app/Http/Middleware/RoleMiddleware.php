<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Your account has been deactivated by the administrator.');
        }

        if (! in_array($user->role, $roles)) {
            // Redirect to appropriate dashboard based on actual role
            if ($user->isAdmin() || $user->isCollaborator()) {
                return redirect()->route('admin.dashboard')->with('error', 'Unauthorized access.');
            } elseif ($user->isMentor()) {
                return redirect()->route('mentor.dashboard')->with('error', 'Unauthorized access.');
            } else {
                return redirect()->route('jewellery.home')->with('error', 'Unauthorized access.');
            }
        }

        // Check if mentor is verified
        if ($user->isMentor() && $user->verification_status === 'pending' && ! $request->is('mentor/pending-verification') && ! $request->is('logout')) {
            return redirect()->route('mentor.pending_verification');
        }

        return $next($request);
    }
}
