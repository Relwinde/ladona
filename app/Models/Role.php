<?php
namespace App\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    use HasUlids, Searchable;

    protected const builtIn = ['Administrateur', 'Client'];

    public function isBuiltIn(): bool {
        return in_array($this->name, self::builtIn);
    }
}
