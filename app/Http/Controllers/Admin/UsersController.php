<?php
namespace App\Http\Controllers\Admin;

use App\Events\AccountCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreRequest;
use App\Http\Requests\Users\UpdateRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('pages.admin.users');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): RedirectResponse
    {
        $password = Str::password();
        $user     = User::create([
             ...$request->validated(),
            'password' => Hash::make($password),
        ]);

        event(new AccountCreated($user, $password));

        return back()->with('success', __('messages.users.created'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id): RedirectResponse
    {
        $user = User::find($id);

        if (! $user) {
            return back()->with('error', __('messages.users.notFound'));
        }

        $inputs = $request->validated();

        if ($user->email !== $request->input('email')) {
            $inputs['email_verified_at'] = null;
        }

        $user->update($inputs);

        return back()->with('success', __('messages.users.updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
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
