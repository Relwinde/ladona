<?php
namespace App\Enums;

enum Fulfillment: string {
    case PICKUP   = 'pickup';
    case DELIVERY = 'delivery';

    public function render(): string {
        return [
            'pickup'   => __('À retirer'),
            'delivery' => __('À livrer'),
        ][$this->value];
    }
}
