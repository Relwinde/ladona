<?php

namespace App\Models;

use App\Enums\Role;
use App\Traits\Searchable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, HasUlids, Searchable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'phone',
        'role',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'role' => Role::class,
        'email_verified_at' => 'datetime',
    ];

    /**
     * Return the authenticated user home page path
     */
    public function getHomePath(): string {
        return $this->role === Role::ADMIN ? '/admin' : '/profile';
    }

    public function getFullnameAttribute(): string {
        return $this->firstname . ' ' . $this->lastname;
    }

    public function carts(): HasMany {
        return $this->hasMany(Cart::class);
    }

    public function orders(): HasMany {
        return $this->hasMany(Order::class);
    }
}
