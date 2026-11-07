<?php

namespace App\Http\Controllers\Auth\Password;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ResetController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(string $token) : View
    {
        return view(
            'pages.auth.password.new',
            compact('token')
        );
    }
}
