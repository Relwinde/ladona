<?php
namespace App\Http\Controllers\Auth\Verification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SendVerifyLinkController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect('/')->with('success', __('messages.auth.verification.alreadyVerified'));
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', __('messages.auth.verification.linkSent'));
    }
}
