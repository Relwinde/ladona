<?php
namespace App\Livewire\Elements\Admin;

use App\Models\Role;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Override;

class RolesTable extends DataTable
{
    public string $model = Role::class;
    public string $path  = '/admin/roles';

    public array $columns = [
        'name'              => ['name' => 'Nom', 'sortable' => true],
        'permissions_count' => ['name' => 'Permission(s)'],
        'created_at'        => ['name' => 'Ajouté le'],
        'actions'           => ['name' => 'Actions'],
    ];

    public array $withCounts  = ['permissions'];
    public array $searchAttrs = ['name'];
	public Collection $permissions;

	#[Override]
	public function mount(?Collection $permissions): void
	{
		$this->permissions = $permissions;
		parent::mount($permissions);
	}

    public function render(): View
    {
        return view('livewire.elements.admin.roles-table');
    }
}
