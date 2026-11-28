<?php
namespace App\Livewire\Pages;

use App\Enums\DashboardFilterBy;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    #[Url( as : 'filter')]
    public string $filterBy = '';

    public function render()
    {

        return view('livewire.pages.dashboard');
    }

    #[Computed]
    public function counts(): array
    {
        $filterBy = $this->filter;

        $customersCount = User::query()
            ->whereRelation('roles', 'name', 'Client')
            ->filter($filterBy)
            ->count();

        $categoriesCount = Category::count();
        $productsCount   = Product::query()
            ->filter($filterBy)
            ->count();

        $ordersCount = Order::query()
            ->filter($filterBy)
            ->count();

        return compact(
            'categoriesCount',
            'customersCount',
            'productsCount',
            'ordersCount',
        );
    }

    #[Computed]
    public function filter(): DashboardFilterBy
    {
        return DashboardFilterBy::tryFrom($this->filterBy) ?? DashboardFilterBy::LAST_THIRTY_DAYS;
    }

    public function setFilterBy(string $filterBy): void
    {
        $this->filterBy = $filterBy;
    }
}
