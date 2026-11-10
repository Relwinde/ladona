<?php

namespace App\Livewire\Elements;

use App\Models\Category;

class CategoriesList extends DataTable
{
    public string $model = Category::class;

    public array $columns = [
        'name'       => ['name' => 'Nom', 'sortable' => true],
        'created_at' => ['name' => 'Ajoutée le', 'sortable' => true],
        'updated_at' => ['name' => 'Mise à jour', 'sortable' => true],
        'actions'    => ['name' => 'Actions'],
    ];

    public array $searchAttrs = ['name'];

    public function render()
    {
        return view('livewire.elements.categories-list');
    }
}
