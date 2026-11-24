<?php

namespace App\Livewire\Elements;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class ShopingCartIcon extends Component
{
    public int $articles_number = 0;

    public function mount(CartService $carts): void
    {
        $this->articles_number = $carts->find()?->itemsCount() ?? 0;
    }

    public function render()
    {
        return view('livewire.elements.shoping-cart-icon');
    }

    #[On('cart-updated')]
    public function refreshCount(int $count): void
    {
        $this->articles_number = $count;
    }
}
