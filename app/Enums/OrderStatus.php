<?php
namespace App\Enums;

enum OrderStatus: string {
    case PENDING   = 'pending';
    case PAID      = 'paid';
    case PREPARING = 'preparing';
    case READY     = 'ready';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function render(): string {
        return [
            'pending'   => __('En attente de paiement'),
            'paid'      => __('Payée'),
            'preparing' => __('En préparation'),
            'ready'     => __('Prête'),
            'completed' => __('Terminée'),
            'cancelled' => __('Annulée'),
        ][$this->value];
    }
}
