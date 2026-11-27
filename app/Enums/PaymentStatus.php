<?php
namespace App\Enums;

enum PaymentStatus: string {
    case PENDING = 'pending';
    case SUCCESS = 'success';
    case FAILED  = 'failed';

    public function render(): string {
        return [
            'pending' => __('En cours'),
            'success' => __('Réussi'),
            'failed'  => __('Échoué'),
        ][$this->value];
    }
}
