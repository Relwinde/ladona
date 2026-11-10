<?php
namespace App\Livewire\Elements\Admin;

use App\Livewire\Elements\Admin\DataTable;
use App\Models\User;

class UsersTable extends DataTable
{
    public string $model = User::class;
    public string $path = '/admin/users';

    public array $columns = [
        'role'       => ['name' => 'Role'],
        'firstname'  => ['name' => 'Prénom', 'sortable' => true],
        'lastname'   => ['name' => 'Nom', 'sortable' => true],
        'email'      => ['name' => 'Email', 'sortable' => true],
        'phone'      => ['name' => 'Téléphone'],
        'created_at' => ['name' => 'Ajouté le', 'sortable' => true],
        'updated_at' => ['name' => 'Mis à jour', 'sortable' => true],
        'actions'    => ['name' => 'Actions'],
    ];

    public array $searchAttrs = ['role', 'firstname', 'lastname', 'email'];

    public function render()
    {
        return view('livewire.elements.admin.users-table');
    }
}
