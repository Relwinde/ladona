<?php
namespace App\Enums;

enum PaymentMethod: string {
    case ORANGE_MONEY = 'orange_money';

    public function render(): string {
        return [
            'orange_money' => __('Orange Money'),
        ][$this->value];
    }
}
