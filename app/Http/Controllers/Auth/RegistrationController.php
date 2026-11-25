<?php
namespace App\Http\Controllers\Auth;

use App\Enums\BuiltInRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function create(): View
    {
        return view('pages.auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname'  => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
             ...$request->only(['firstname', 'lastname', 'email']),
            'password' => Hash::make($request->input('password')),
        ]);
        $user->assignRole(BuiltInRole::CUSTOMER->value);

        Auth::login($user);
        $request->session()->regenerate();

        event(new Registered($user));

        return to_route('verification.notice');
    }
}
