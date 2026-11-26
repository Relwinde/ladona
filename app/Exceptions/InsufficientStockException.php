<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    /**
     * @param array<string, int> $shortages product name => quantity available
     */
    public function __construct(public readonly array $shortages)
    {
        $details = collect($shortages)
            ->map(fn (int $available, string $name) => __(':name : :available disponible(s)', [
                'name' => $name,
                'available' => max($available, 0),
            ]))
            ->implode(', ');

        parent::__construct(__('Stock insuffisant pour :details.', ['details' => $details]));
    }
}
