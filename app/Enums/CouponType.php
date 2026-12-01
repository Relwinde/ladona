<?php
namespace App\Enums;

enum CouponType: string {
    case PERCENTAGE    = 'percentage';
    case FREE_DELIVERY = 'free_delivery';

    public function render(): string {
        return [
            'percentage'    => __('Pourcentage sur les produits'),
            'free_delivery' => __('Livraison offerte'),
        ][$this->value];
    }
}
