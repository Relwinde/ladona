<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow-list: only staff, i.e. accounts holding a role other than Client.
        // Customers and accounts without any role are sent to their profile.
        $user = $request->user();
        $isStaff = ! $user->hasRole('Client') && $user->getRoleNames()->isNotEmpty();

        if (! $isStaff) {
            return to_route('profile.view');
        }

        return $next($request);
    }
}
