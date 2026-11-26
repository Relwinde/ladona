<?php
namespace App\Livewire\Elements\Admin;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;

/**
 * Stock history of one product, with the supply / withdrawal form.
 */
class StockMovementsTable extends DataTable
{
    public string $model = StockMovement::class;

    #[Locked]
    public string $productId;

    public array $columns = [
        'created_at'  => ['name' => 'Date', 'sortable' => true],
        'type'        => ['name' => 'Mouvement'],
        'quantity'    => ['name' => 'Quantité', 'sortable' => true],
        'stock_after' => ['name' => 'Stock après'],
        'reason'      => ['name' => 'Motif'],
        'user_id'     => ['name' => 'Par'],
    ];

    public array $searchAttrs = ['reason'];
    public array $withRelations = ['order', 'user'];

    /**
     * Most recent movements first. Redeclared with its attribute so the URL binding is kept.
     */
    #[Url( as : 'sort_order', keep: true)]
    public string $sortOrder = 'desc';

    // Supply / withdrawal form
    public string $movementType = 'supply';
    public ?int $quantity = null;
    public ?string $reason = null;

    public function rendering(): void
    {
        $this->path = route('products.stock', $this->productId, false);
    }

    protected function filter(Builder $query): Builder
    {
        return $query->where('product_id', $this->productId);
    }

    #[Computed]
    public function product(): Product
    {
        return Product::findOrFail($this->productId);
    }

    public function openForm(string $type): void
    {
        $this->resetValidation();
        $this->reset('quantity', 'reason');
        $this->movementType = $type === 'withdrawal' ? 'withdrawal' : 'supply';

        $this->dispatch('stock-form-open');
    }

    public function save(StockService $stock): void
    {
        abort_unless(auth()->user()?->can('stock.update'), 403);

        $data = $this->validate([
            'movementType' => ['required', 'in:supply,withdrawal'],
            'quantity'     => ['required', 'integer', 'min:1', 'max:1000000'],
            'reason'       => ['required_if:movementType,withdrawal', 'nullable', 'string', 'max:255'],
        ], [
            'reason.required_if' => __('Indiquez le motif de la sortie (perte, casse, consommation…).'),
        ], [
            'quantity' => 'quantité',
            'reason'   => 'motif',
        ]);

        $reason = $data['reason'] ? trim($data['reason']) : null;

        try {
            if ($data['movementType'] === 'withdrawal') {
                $stock->withdraw($this->product, $data['quantity'], $reason, auth()->user());
            } else {
                $stock->supply($this->product, $data['quantity'], $reason, auth()->user());
            }
        } catch (InsufficientStockException $e) {
            $this->addError('quantity', $e->getMessage());
            return;
        }

        session()->now('success', $data['movementType'] === 'withdrawal'
            ? __(':quantity unité(s) retirée(s) du stock.', ['quantity' => $data['quantity']])
            : __(':quantity unité(s) ajoutée(s) au stock.', ['quantity' => $data['quantity']]));

        $this->reset('quantity', 'reason');
        unset($this->product, $this->items);
        $this->resetPage();
        $this->dispatch('stock-saved');
    }

    public function render()
    {
        return view('livewire.elements.admin.stock-movements-table');
    }
}
