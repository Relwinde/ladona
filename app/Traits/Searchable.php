<?php

declare (strict_types = 1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Searchable
{

    /**
     * Do a research using a set of attributes and a needle.
     * The conditions are grouped so they combine safely with other filters.
     * @return void
     */
    public function scopeSearch(Builder $query, string $needle, array $attributes = ['name']): void
    {
        $query->where(function (Builder $query) use ($needle, $attributes) {
            foreach ($attributes as $attribute) {
                $query->orWhere($attribute, 'like', "%$needle%");
            }
        });
    }

}
