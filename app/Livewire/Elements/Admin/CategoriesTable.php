<?php
namespace App\Livewire\Elements\Admin;

use App\Models\Category;

class CategoriesTable extends DataTable
{
    public string $model = Category::class;
    public string $path  = '/admin/categories';

    public array $columns = [
        'name'           => ['name' => 'Nom', 'sortable' => true],
        'products_count' => ['name' => 'Total produits'],
        'created_at'     => ['name' => 'Ajoutée le', 'sortable' => true],
        'updated_at'     => ['name' => 'Mise à jour', 'sortable' => true],
        'actions'        => ['name' => 'Actions'],
    ];

    public array $withCounts = ['products'];

    public array $searchAttrs = ['name'];

    public function render()
    {
        return view('livewire.elements.admin.categories-table');
    }
}
