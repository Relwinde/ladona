<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    /**
     * @throws ValidationException
     */
    public function login(LoginRequest $request) : RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        /**
         * @var \App\Models\User
         */
        $user = Auth::user();

        // Back to the page that sent them to log in (e.g. the shop, to use a promo code).
        return redirect()->intended($user->getHomePath());
    }

    public function logout(Request $request) : RedirectResponse|Response
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('auth.login.view');
    }
}
