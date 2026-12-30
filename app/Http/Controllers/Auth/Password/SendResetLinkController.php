<?php

namespace App\Http\Controllers\Auth\Password;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SendResetLinkController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'bail|required|email']);
        
        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );
        } catch (TransportExceptionInterface $e) {
            report($e);

            return back()->with('error', __('messages.auth.password.sendFailed'));
        }

        return $status === Password::RESET_LINK_SENT ?
            back()->with('success', __($status)) :
            back()->with('error', __($status));

    }
}
