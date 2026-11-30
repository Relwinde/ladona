<?php
namespace App\Livewire\Elements\Admin;

use App\Models\DeliveryAddress;

class DeliveryAddressesTable extends DataTable
{
    public string $model = DeliveryAddress::class;
    public string $path  = '/admin/delivery_addresses';

    public array $columns = [
        'name'       => ['name' => 'Nom', 'sortable' => true],
        'fee'        => ['name' => 'Frais de livraison'],
        'created_at' => ['name' => 'Ajouté le', 'sortable' => true],
        'updated_at' => ['name' => 'Mise à jour le', 'sortable' => true],
        'actions'    => ['name' => 'Actions'],
    ];

    public array $searchAttrs = ['name'];

    public function render()
    {
        return view('livewire.elements.admin.delivery-addresses-table');
    }
}
