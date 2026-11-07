<?php
namespace App\Http\Controllers\Profile;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ViewController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        if ($request->user()->role === Role::ADMIN) {
            return to_route('admin.dashboard');
        }
        
        return view('pages.profile');
    }
}
