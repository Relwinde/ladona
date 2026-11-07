<?php

namespace App\Http\Controllers\Auth\Password;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;

class UpdateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UpdatePasswordRequest $request) : RedirectResponse
    {
        $status = Password::reset(
			$request->validated(),
			function(User $user, string $password) {
				$user->forceFill([
					'password' => bcrypt($password)
				])->setRememberToken(Str::random(60));
				
				$user->save();

				event(new PasswordReset($user));
			}
		);

        return $status === Password::PASSWORD_RESET ?
            to_route('auth.login.view')->with('success', __($status)) :
            back()->with('error', __($status));
    }
}
