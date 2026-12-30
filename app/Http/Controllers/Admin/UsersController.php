<?php
namespace App\Http\Controllers\Admin;

use App\Events\AccountCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreRequest;
use App\Http\Requests\Users\UpdateRequest;
use App\Models\{Role, User};
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class UsersController extends Controller
{
    #[Middleware('permission:users.view')]
    public function index(): View
    {
        $roles = Role::query()->orderBy('name')->get();
        return view('pages.admin.users', compact('roles'));
    }

    #[Middleware('permission:users.create')]
    public function store(StoreRequest $request): RedirectResponse
    {
        $password = Str::password();
        $inputs   = $request->safe()->except('role');
        $user     = User::create([
             ...$inputs,
            'password' => Hash::make($password),
        ]);

        $user->assignRole($request->safe()->input('role'));

        try {
            event(new AccountCreated($user, $password));
        } catch (TransportExceptionInterface $e) {
            // The account is kept; the user can still get in through "Mot de passe oublié".
            report($e);

            return back()->with('error', __('messages.users.credentialsNotSent'));
        }

        return back()->with('success', __('messages.users.created'));
    }

    #[Middleware('permission:users.update')]
    public function update(UpdateRequest $request, string $id): RedirectResponse
    {
        $user = User::find($id);

        if (! $user) {
            return back()->with('error', __('messages.users.notFound'));
        }

        $inputs = $request->safe()->except('role');

        if ($user->email !== $request->safe()->input('email')) {
            $inputs['email_verified_at'] = null;
        }

        $user->update($inputs);
        $user->syncRoles([$request->safe()->input('role')]);

        return back()->with('success', __('messages.users.updated'));
    }

    #[Middleware('permission:users.delete')]
    public function destroy(string $id): RedirectResponse
    {
        $user = User::find($id);

        if (! $user) {
            return back()->with('error', __('messages.users.notFound'));
        }

        $user->delete();
        return back()->with('success', __('messages.users.deleted'));
    }
}
