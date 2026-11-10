<?php

declare (strict_types = 1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Searchable
{

    /**
     * Do a research using a set of attributes and a needle
     * @return void
     */
    public function scopeSearch(Builder $query, string $needle, array $attributes = ['name']): void
    {
        foreach ($attributes as $key => $attribute) {
            if ($key === 0) {
                $query->where($attribute, 'like', "%$needle%");
            }

            $query->orWhere($attribute, 'like', "%$needle%");
        }
    }

}
