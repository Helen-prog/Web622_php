<?php

use Livewire\Component;
use App\Helpers\Cart\Cart;

new class extends Component {
    //
};
?>

<div>
    <button class="btn p-1" id="cart-open" type="button" data-bs-toggle="offcanvas2" data-bs-target="#offcanvasCart"
        aria-controls="offcanvasCart">
        <i class="fa-solid fa-cart-shopping"></i>
        <span class="badge text-bg-warning cart-badge bg-warning rounded-circle" x-on:cart-updated.window="$wire.$refresh()">{{ Cart::getCartQuantityItems() }}</span>
    </button>
</div>
