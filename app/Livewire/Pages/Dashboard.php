<?php
namespace App\Livewire\Pages;

use App\Enums\DashboardFilterBy;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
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

        $activeCustomersCount = User::query()
            ->whereRelation('roles', 'name', 'Client')
            ->whereHas('orders', fn ($query) => $query->filter($filterBy))
            ->count();

        $completedOrdersCount = Order::query()
            ->filter($filterBy)
            ->where('status', OrderStatus::COMPLETED)
            ->count();

        $ordersCount = Order::query()
            ->filter($filterBy)
            ->count();

        return compact(
            'activeCustomersCount',
            'customersCount',
            'completedOrdersCount',
            'ordersCount',
        );
    }

    /**
     * Daily orders and paid revenue for the last 14 days, with a week-over-week trend.
     */
    #[Computed]
    public function sparklineStats(): array
    {
        $this->authorizeSalesFigures();

        $today = now()->startOfDay();
        $start = $today->copy()->subDays(13);
        $end = $today->copy()->endOfDay();

        $ordersByDay = Order::query()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'day');

        $revenueByDay = Payment::query()
            ->where('status', PaymentStatus::SUCCESS)
            ->whereNotNull('paid_at')
            ->whereBetween('paid_at', [$start, $end])
            ->selectRaw('DATE(paid_at) as day, SUM(amount) as total')
            ->groupByRaw('DATE(paid_at)')
            ->pluck('total', 'day');

        $days = collect(range(0, 13))->map(
            fn (int $offset) => $start->copy()->addDays($offset)->toDateString(),
        );

        $orders = $days->map(fn (string $day) => (int) ($ordersByDay[$day] ?? 0))->all();
        $revenue = $days->map(fn (string $day) => (int) ($revenueByDay[$day] ?? 0))->all();

        return [
            'orders' => [
                'data' => $orders,
                'total' => array_sum($orders),
                'trend' => $this->weekOverWeekTrend($orders),
            ],
            'revenue' => [
                'data' => $revenue,
                'total' => array_sum($revenue),
                'trend' => $this->weekOverWeekTrend($revenue),
            ],
        ];
    }

    /**
     * @param array<int, int> $dailyValues
     * @return array{change: float, direction: string}
     */
    private function weekOverWeekTrend(array $dailyValues): array
    {
        $previousWeek = array_sum(array_slice($dailyValues, 0, 7));
        $currentWeek = array_sum(array_slice($dailyValues, 7, 7));
        $change = $previousWeek === 0
            ? ($currentWeek === 0 ? 0 : 100)
            : (($currentWeek - $previousWeek) / $previousWeek) * 100;

        return [
            'change' => $change,
            'direction' => match (true) {
                $change > 0 => 'up',
                $change < 0 => 'down',
                default => 'flat',
            },
        ];
    }

    /**
     * Comparative chart of the two weeks earnings datasets
     */
    #[Computed]
    public function baseChartDatasets(): array
    {
        $this->authorizeSalesFigures();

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

    public function reloadBaseChart(): void
    {
        $this->authorizeSalesFigures();

        $datasets = $this->baseChartDatasets;
        $this->dispatch('chart-updated', $datasets);
    }

    /**
     * Orders count and revenue are only for staff allowed to see the orders.
     */
    private function authorizeSalesFigures(): void
    {
        abort_unless(auth()->user()?->can('orders.view'), 403);
    }

    private function getThisAndPrevWeekEarnings(): array
    {
        $thisWeekData = $this->getWeekChartData(now()->startOfWeek());
        $prevWeekData = $this->getWeekChartData(now()->subWeek()->startOfWeek());

        return compact('thisWeekData', 'prevWeekData');
    }

    private function getWeekChartData(CarbonInterface $start): array
    {
        $date = $start->copy()->startOfWeek();
        $data = [];

        for ($i = 0; $i < 7; $i++) {
            $data[] = $this->getDailyEarning($date);
            $date->addDay();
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
