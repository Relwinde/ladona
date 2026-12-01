<?php
namespace App\Http\Controllers\Auth;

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
            'firstname' => ['bail', 'required', 'string', 'max:255'],
            'lastname'  => ['bail', 'required', 'string', 'max:255'],
            'email'     => ['bail', 'required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone'     => ['bail', 'required', 'string', 'min:8', 'max:30'],
            'password'  => ['bail', 'required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
             ...$request->only(['firstname', 'lastname', 'email', 'phone']),
            'password' => Hash::make($request->input('password')),
        ]);
        $user->assignRole('Client');

        Auth::login($user);
        $request->session()->regenerate();

        event(new Registered($user));

        return to_route('verification.notice');
    }
}
