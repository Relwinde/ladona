<?php
namespace App\Livewire\Elements;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ProductsList extends Component
{

    #[Url( as : 'q')]
    public ?string $search = null;

    public string $category = 'all';

    public int $articles_number;

    public int $amount = 0;

    public array $cart_articles = [];

    public int $step_number = 1;

    use WithPagination;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $categories = Category::all();
        return view('livewire.elements.products-list', compact('categories'));
    }

    #[Computed]
    public function products(): LengthAwarePaginator
    {
        return Product::where('name', 'like', "%{$this->search}%")
            ->when($this->category !== 'all', fn($q) => $q->where('category_id', $this->category))
            ->orderBy('name', 'ASC')->paginate(12);
    }

    public function addProduct(string $productId)
    {
        if (isset($this->cart_articles[$productId])) {
            $this->cart_articles[$productId]++;
        } else {
            $this->cart_articles[$productId] = 1;
        }

        $this->amount = 0;

        foreach ($this->cart_articles as $id => $volume) {
            $this->amount = $this->amount + Product::find($id)->price * $volume;
        }

        $this->dispatch("add-article");
    }

    public function removeProduct(Product $product)
    {
        if (isset($this->cart_articles[$product->id])) {
            if ($this->cart_articles[$product->id] > 1) {
                $this->cart_articles[$product->id]--;
            } else {
                unset($this->cart_articles[$product->id]);
            }
        }

        $this->amount = 0;

        foreach ($this->cart_articles as $product => $volume) {
            $this->amount = $this->amount + Product::find($product)->price * $volume;
        }
        $this->dispatch("remove-article");

    }

    public function deleteProduct(Product $product)
    {
        if (isset($this->cart_articles[$product->id])) {
            unset($this->cart_articles[$product->id]);
        }

        $this->amount = 0;

        foreach ($this->cart_articles as $product => $volume) {
            $this->amount = $this->amount + Product::find($product)->price * $volume;
        }
        $this->dispatch("remove-article");
    }

    public function set_step_number()
    {
        $this->step_number = 2;
    }
}
