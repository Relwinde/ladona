<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\View\View;

class OrdersController extends Controller
{
    #[Middleware('permission:orders.view')]
    public function index(): View
    {
        return view('pages.admin.orders');
    }
}
