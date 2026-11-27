<?php

namespace Database\Factories;

use App\Enums\CartStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cart>
 */
class CartFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => null,
            'status' => CartStatus::ACTIVE,
        ];
    }
}
