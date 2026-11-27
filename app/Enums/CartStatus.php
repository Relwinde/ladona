<?php
namespace App\Enums;

enum CartStatus: string {
    case ACTIVE    = 'active';
    case CONVERTED = 'converted';
    case ABANDONED = 'abandoned';

    public function render(): string {
        return [
            'active'    => __('Actif'),
            'converted' => __('Converti en commande'),
            'abandoned' => __('Abandonné'),
        ][$this->value];
    }
}
