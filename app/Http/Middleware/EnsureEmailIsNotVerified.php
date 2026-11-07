<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsNotVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /**
         * @var \App\Models\User
         */
        $user = $request->user();

        if ($user->hasVerifiedEmail() || !($user instanceof MustVerifyEmail)) {
            return redirect($user->getHomePath());
        }

        return $next($request);
    }
}
