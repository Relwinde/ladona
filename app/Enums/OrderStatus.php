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

    /**
     * Statuses an admin can move the order to from this one.
     * @return array<int, OrderStatus>
     */
    public function nextStatuses(): array {
        return match ($this) {
            self::PENDING   => [self::CANCELLED],
            self::PAID      => [self::PREPARING, self::CANCELLED],
            self::PREPARING => [self::READY, self::CANCELLED],
            self::READY     => [self::COMPLETED, self::CANCELLED],
            self::COMPLETED, self::CANCELLED => [],
        };
    }

    public function canTransitionTo(OrderStatus $to): bool {
        return in_array($to, $this->nextStatuses(), true);
    }

    /**
     * Bootstrap contextual class used for the status badge.
     */
    public function badge(): string {
        return match ($this) {
            self::PENDING   => 'warning',
            self::PAID      => 'info',
            self::PREPARING => 'primary',
            self::READY     => 'success',
            self::COMPLETED => 'secondary',
            self::CANCELLED => 'danger',
        };
    }

    /**
     * Label of the button that moves an order to this status.
     */
    public function actionLabel(): string {
        return [
            'pending'   => __('Remettre en attente'),
            'paid'      => __('Marquer payée'),
            'preparing' => __('Préparer'),
            'ready'     => __('Marquer prête'),
            'completed' => __('Terminer'),
            'cancelled' => __('Annuler'),
        ][$this->value];
    }
}
