<?php
namespace App\Traits;

use App\Enums\DashboardFilterBy;
use Illuminate\Database\Eloquent\Builder;

trait DashboardFilter
{
    public function scopeFilter(Builder $query, DashboardFilterBy $filterBy): void
    {
        switch ($filterBy) {
            case DashboardFilterBy::THIS_WEEK:
                $this->applyThisWeek($query);
                break;

            case DashboardFilterBy::PREVIOUS_WEEK:
                $this->applyPreviousWeek($query);
                break;

            case DashboardFilterBy::THIS_MONTH:
                $this->applyThisMonth($query);
                break;

            case DashboardFilterBy::PREVIOUS_MONTH:
                $this->applyPreviousMonth($query);
                break;

            case DashboardFilterBy::LAST_THIRTY_DAYS:
                $this->applyLastThirtyDays($query);
                break;
        }
    }

    private function applyThisWeek(Builder $query): void
    {
        $query->whereBetween('created_at', [now()->startOfWeek(), now()]);
    }

    private function applyPreviousWeek(Builder $query): void
    {
        $query->whereBetween('created_at', [
            now()->subWeek()->startOfWeek(),
            now()->subWeek()->endOfWeek(),
        ]);
    }

    private function applyThisMonth(Builder $query): void
    {
        $query->whereBetween('created_at', [now()->startOfMonth(), now()]);
    }

    private function applyPreviousMonth(Builder $query): void
    {
        $previousMonth = now()->startOfMonth()->subMonth();

        $query->whereBetween('created_at', [
            $previousMonth,
            $previousMonth->copy()->endOfMonth(),
        ]);
    }

    private function applyLastThirtyDays(Builder $query): void
    {
        $query->whereBetween('created_at', [now()->subDays(30), now()]);
    }
}
