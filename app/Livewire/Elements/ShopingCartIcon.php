<?php

namespace App\Livewire\Elements;

use Livewire\Component;
use Livewire\Attributes\On;

class ShopingCartIcon extends Component
{
    public int $articles_number = 0;


    public function render()
    {
        return view('livewire.elements.shoping-cart-icon');
    }

    #[On('add-article')]
    public function addProduct (){
        $this->articles_number ++;
    }

    #[On('remove-article')]
    public function removeProduct (){
        $this->articles_number = max(0, $this->articles_number - 1);
    }

}
