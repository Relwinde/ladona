<?php
namespace App\Livewire\Elements\Admin;

use App\Models\Product;

class ProductsTable extends DataTable
{
    public string $model = Product::class;
    public string $path = '/admin/products';

    public array $columns = [
        'img'         => ['name' => 'Image'],
        'name'        => ['name' => 'Nom', 'sortable' => true],
        'category_id' => ['name' => 'Catégorie'],
        'price'       => ['name' => 'Prix', 'sortable' => true],
        'stock'       => ['name' => 'Stock', 'sortable' => true],
        'created_at'  => ['name' => 'Ajouté le', 'sortable' => true],
        'actions'     => ['name' => 'Actions'],
    ];

    public array $searchAttrs = ['name'];
    public array $withRelations = ['category'];

    public function render()
    {
        return view('livewire.elements.admin.products-table');
    }
}
