<?php

namespace App\Livewire\Elements;

use App\Models\Product;

class AdminProductsList extends DataTable
{
    public string $model = Product::class;

    public array $columns = [
        'img'        => ['name' => 'Image'],
        'name'       => ['name' => 'Nom', 'sortable' => true],
        'category_id' => ['name' => 'Catégorie'],
        'price'      => ['name' => 'Prix', 'sortable' => true],
        'created_at' => ['name' => 'Ajouté le', 'sortable' => true],
        'actions'    => ['name' => 'Actions'],
    ];

    public array $searchAttrs = ['name'];

    public function render()
    {
        return view('livewire.elements.admin-products-list');
    }
}
