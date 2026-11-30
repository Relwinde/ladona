<?php

namespace App\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class DeliveryAddress extends Model
{
    use HasUlids, Searchable;

    protected $fillable = [
        'name',
        'fee',
    ];
}
