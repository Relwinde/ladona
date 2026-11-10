<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View
    {
        $counts = $this->getInstancesCounts();
        return view('pages.admin.dashboard', $counts);
    }
    
    private function getInstancesCounts(): array {
        $customersCount = User::where('role', Role::CUSTOMER)->count();
        $categoriesCount = Category::count();
        $productsCount = Product::count();
        
        return compact(
            'customersCount',
            'categoriesCount',
            'productsCount',
        );
    }
}
