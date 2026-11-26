<?php
namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ViewController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): RedirectResponse | View
    {
        if ($request->user()->hasRole('Administrateur')) {
            return to_route('admin.dashboard');
        }

        // Replaces it with actual current user orders
        $orders = [];

        return view('pages.profile', compact('orders'));
    }
}
