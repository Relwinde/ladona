<?php
namespace App\Enums;

enum Fulfillment: string {
    case DELIVERY = 'delivery';
    case PICKUP   = 'pickup';

    public function render(): string {
        return [
            'delivery' => __('À livrer'),
            'pickup'   => __('À retirer'),
        ][$this->value];
    }
}
