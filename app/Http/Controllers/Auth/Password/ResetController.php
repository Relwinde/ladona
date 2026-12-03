<?php

namespace App\Http\Controllers\Auth\Password;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ResetController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $token) : View
    {
        $email = (string) $request->query('email');

        return view(
            'pages.auth.password.new',
            compact('token', 'email')
        );
    }
}
