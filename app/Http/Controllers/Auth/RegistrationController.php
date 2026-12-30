<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Phone;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class RegistrationController extends Controller
{
    public function create(): View
    {
        return view('pages.auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['phone' => Phone::normalize((string) $request->string('phone'))]);

        $request->validate([
            'firstname' => ['bail', 'required', 'string', 'max:255'],
            'lastname'  => ['bail', 'required', 'string', 'max:255'],
            'email'     => ['bail', 'required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'     => ['bail', 'required', 'string', Phone::INTERNATIONAL_RULE],
            'password'  => ['bail', 'required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone.regex' => Phone::internationalMessage(),
        ]);

        $user = User::create([
             ...$request->only(['firstname', 'lastname', 'email', 'phone']),
            'password' => Hash::make($request->input('password')),
        ]);
        $user->assignRole('Client');

        Auth::login($user);
        $request->session()->regenerate();

        try {
            event(new Registered($user));
        } catch (TransportExceptionInterface $e) {
            // The account exists already: don't crash, let them resend the link from the notice page.
            report($e);

            return to_route('verification.notice')
                ->with('error', __('messages.auth.verification.notSentOnRegister'));
        }

        return to_route('verification.notice');
    }
}
