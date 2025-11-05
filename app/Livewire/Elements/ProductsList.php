<?php

namespace App\Livewire\Elements;

use App\Models\Product;
use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;

class ProductsList extends Component
{
    public $search;

    public $category;

    public $articles_number;

    public $amount = 0;

    public $cart_articles = [];

    use WithPagination;

    public function render()
    {

        $categories = Category::all();

        $products = Product::where('name', 'like', "%{$this->search}%")->where('category', 'like', "%{$this->category}%")->orderBy('name', 'ASC')->paginate(12);


        return view('livewire.elements.products-list', ['categories'=>$categories, 'products'=>$products]);

    }
    public function addProduct(Product $product) {
        if (isset($this->cart_articles[$product->id])) {
            $this->cart_articles[$product->id]++;
        } else {
            $this->cart_articles[$product->id] = 1;
        }

        $this->amount = 0;

        foreach ($this->cart_articles as $product => $volume){
            $this->amount = $this->amount + Product::find($product)->price * $volume;
        }
        
        $this->dispatch("add-article");

    }


    public function removeProduct(Product $product) {
        if (isset($this->cart_articles[$product->id])) {
            if ($this->cart_articles[$product->id] > 1) {
                $this->cart_articles[$product->id]--;
            } else {
                unset($this->cart_articles[$product->id]);
            }
        }

        $this->amount = 0;


        foreach ($this->cart_articles as $product => $volume){
            $this->amount = $this->amount + Product::find($product)->price * $volume;
        }
        $this->dispatch("remove-article");

    }
}
