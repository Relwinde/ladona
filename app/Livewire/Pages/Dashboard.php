<?php
namespace App\Livewire\Pages;

use App\Enums\DashboardFilterBy;
use App\Enums\PaymentStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Carbon\CarbonInterface;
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

    /**
     * Comparative chart of the two weeks earnings datasets
     */
    #[Computed]
    public function baseChartDatasets(): array
    {
        $earnings = $this->getThisAndPrevWeekEarnings();

        $datasetModel = [
            'fill'                      => true,
            'borderColor'               => 'transparent',
            'pointBackgroundColor'      => 'rgba(81, 121, 214, 1)',
            'pointBorderColor'          => '#fff',
            'pointHoverBackgroundColor' => '#fff',
            'pointHoverBorderColor'     => 'rgba(81, 121, 214, 1)',
        ];

        return [
            [
                 ...$datasetModel,
                'label'           => __('Cette semaine'),
                'backgroundColor' => 'rgba(81, 121, 214, .75)',
                'data'            => $earnings['thisWeekData'],
            ],
            [
                 ...$datasetModel,
                'label'           => __('Semaine précédente'),
                'backgroundColor' => 'rgba(81, 121, 214, .25)',
                'data'            => $earnings['prevWeekData'],
            ],
        ];
    }

    /**
     * The two weeks combined earnings chart data
     */
    #[Computed]
    public function combinedEarningsChartDatasets()
    {
        $arr = $this->getThisAndPrevWeekEarnings();
        $earnings = collect([...$arr['thisWeekData'], ...$arr['prevWeekData']]);

        $avg = $earnings->avg();
        // NOTE: Work in progress
    }

    public function reloadBaseChart(): void
    {
        $datasets = $this->baseChartDatasets;
        $this->dispatch('chart-updated', $datasets);
    }

    private function getThisAndPrevWeekEarnings(): array
    {
        $thisWeekData = $this->getWeekChartData(now()->startOfWeek());
        $prevWeekData = $this->getWeekChartData(now()->subWeek()->startOfWeek());

        return compact('thisWeekData', 'prevWeekData');
    }

    private function getWeekChartData(CarbonInterface $start): array
    {
        $date = $start->startOfWeek();
        $data = [];

        for ($i = 0; $i < 7; $i++) {
            $data[] = $this->getDailyEarning($date);
            $date   = now()->startOfWeek()->next($i);
        }

        return $data;
    }

    private function getDailyEarning(CarbonInterface $date): int
    {
        return Payment::query()
            ->where('status', PaymentStatus::SUCCESS)
            ->whereDate('created_at', $date)
            ->whereNotNull('paid_at')
            ->sum('amount');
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
