<?php
namespace App\Enums;

enum Role: string {
    case ADMIN    = 'admin';
    case CUSTOMER = 'customer';

    public function render(): string {
        return [
            'admin' => __('Administrateur'),
            'customer' => __('Client'),
        ][$this->value];
    }
}
