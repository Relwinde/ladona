<?php
namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UpdateProfileController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();

        if ($request->filled('phone')) {
            $request->merge(['phone' => Phone::normalize((string) $request->string('phone'))]);
        }

        $validated = $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname'  => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone'     => ['nullable', 'string', Phone::INTERNATIONAL_RULE],
        ], [
            'phone.regex' => Phone::internationalMessage(),
        ]);

        if ($validated['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        $user->fill($validated)->save();

        return to_route('profile.view')
            ->with('success', __('messages.auth.profile.updated.infos'));
    }
}
