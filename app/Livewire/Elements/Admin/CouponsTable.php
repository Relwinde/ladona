<?php
namespace App\Livewire\Elements\Admin;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Builder;

class CouponsTable extends DataTable
{
    public string $model = Coupon::class;
    public string $path  = '/admin/coupons';

    public array $columns = [
        'code'       => ['name' => 'Code', 'sortable' => true],
        'type'       => ['name' => 'Avantage'],
        'starts_at'  => ['name' => 'Période', 'sortable' => true],
        'max_uses'   => ['name' => 'Utilisations'],
        'is_active'  => ['name' => 'Statut', 'sortable' => true],
        'actions'    => ['name' => 'Actions'],
    ];

    public array $searchAttrs = ['code'];

    /**
     * Uses only count once the order is paid.
     */
    protected function filter(Builder $query): Builder
    {
        return $query->withCount(['orders as paid_uses_count' => fn (Builder $q) => $q->whereNotNull('paid_at')]);
    }

    public function render()
    {
        return view('livewire.elements.admin.coupons-table');
    }
}
