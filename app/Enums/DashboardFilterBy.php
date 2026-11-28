<?php
namespace App\Enums;

enum DashboardFilterBy: string {
    case THIS_WEEK        = 'this_week';
    case PREVIOUS_WEEK    = 'previous_week';
    case THIS_MONTH       = 'this_month';
    case PREVIOUS_MONTH   = 'previous_month';
    case LAST_THIRTY_DAYS = 'last_thirty_days';

    public function render(): string
    {
        return match ($this) {
            self::THIS_WEEK        => __('Cette semaine'),
            self::PREVIOUS_WEEK    => __('Semaine précédente'),
            self::THIS_MONTH       => __('Ce mois'),
            self::PREVIOUS_MONTH   => __('Mois précédent'),
            self::LAST_THIRTY_DAYS => __('30 derniers jours'),
            default                => __('30 derniers jours')
        };
    }
}
