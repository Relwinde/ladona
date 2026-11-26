<?php
namespace App\Enums;

enum StockMovementType: string {
    case INITIAL         = 'initial';
    case SUPPLY          = 'supply';
    case WITHDRAWAL      = 'withdrawal';
    case ORDER           = 'order';
    case ORDER_CANCELLED = 'order_cancelled';

    public function render(): string {
        return [
            'initial'         => __('Stock initial'),
            'supply'          => __('Approvisionnement'),
            'withdrawal'      => __('Sortie'),
            'order'           => __('Commande'),
            'order_cancelled' => __('Annulation de commande'),
        ][$this->value];
    }

    /**
     * Bootstrap contextual class used for the type badge.
     */
    public function badge(): string {
        return match ($this) {
            self::INITIAL         => 'secondary',
            self::SUPPLY          => 'success',
            self::WITHDRAWAL      => 'warning',
            self::ORDER           => 'info',
            self::ORDER_CANCELLED => 'primary',
        };
    }
}
