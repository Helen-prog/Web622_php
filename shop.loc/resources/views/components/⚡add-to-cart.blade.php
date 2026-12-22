<?php

use Livewire\Component;
use App\Models\Product;
use App\Helpers\Cart\Cart;

new class extends Component
{
    public Product $product;
    public int $quantity = 1;
    
    public function add2Cart(int $productId, $quantity = false){
        // dump($productId, $quantity);
        if($quantity < 1){
            $quantity = 1;
        }
        $res = Cart::add2Cart($productId, $quantity);
        
        if($res){
            $this->js("toastr.success('Товар успешно добавлен в корзину!')");
            $this->dispatch('cart-updated');
        } else {
            $this->js("toastr.error('Произошла ошибка! Товар в корзину не добавлен!')");
        }
    }
};
?>

<button wire:click="add2Cart({{ $product->id }})" class="btn btn-outline-secondary add-to-cart"><i class="fas fa-shopping-cart"></i></button>