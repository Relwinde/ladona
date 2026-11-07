<?php
namespace App\Http\Controllers\Auth\Verification;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class VerifyController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(EmailVerificationRequest $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect('/')->with('success', __('messages.auth.verification.alreadyVerified'));
        }

        $request->fulfill();

        return redirect('/')->with('success', __('messages.auth.verification.verified'));
    }
}
