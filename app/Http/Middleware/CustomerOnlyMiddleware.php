<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerOnlyMiddleware
{
    /**
     * Redirect Admin and Collaborator users away from customer storefront landing pages
     * directly to their Admin Control Desk.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->isAdminOrCollaborator()) {
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
