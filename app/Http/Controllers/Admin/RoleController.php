<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Roles\StoreRequest;
use App\Http\Requests\Roles\UpdateRequest;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;

class RoleController extends Controller
{
    #[Middleware('permission:roles.view')]
    public function index(): View
    {
        $permissions = Permission::query()->orderBy('created_at')->get();
        return view('pages.admin.roles', compact('permissions'));
    }

    #[Middleware('permission:roles.create')]
    public function store(StoreRequest $request)
    {
        $role = Role::create(['name' => $request->safe()->input('name')]);
        $role->syncPermissions($request->safe()->input('permissions'));

        return back()->with('success', __('messages.roles.created'));
    }

    #[Middleware('permission:roles.update')]
    public function update(UpdateRequest $request, string $id)
    {
        $role = Role::findById($id, 'web');
        if (!$role) {
            return back()->with('error', __('messages.roles.notFound'));
        }

        $role->update(['name' => $request->safe()->input('name')]);
        $role->syncPermissions($request->safe()->input('permissions'));

        return back()->with('success', __('messages.roles.updated'));
    }

    #[Middleware('permission:roles.delete')]
    public function destroy(string $id)
    {
        $role = Role::findById($id, 'web');
        if (!$role) {
            return back()->with('error', __('messages.roles.notFound'));
        }

        $role->delete();
        return back()->with('success', __('messages.roles.deleted'));
    }
}
