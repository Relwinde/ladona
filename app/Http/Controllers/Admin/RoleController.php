<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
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
    public function store(Request $request)
    {
        //
    }

    #[Middleware('permission:roles.update')]
    public function update(Request $request, string $id)
    {
        //
    }

    #[Middleware('permission:roles.delete')]
    public function destroy(string $id)
    {
        //
    }
}
