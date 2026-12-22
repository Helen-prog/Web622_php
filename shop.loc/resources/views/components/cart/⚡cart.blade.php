<?php

use Livewire\Component;
use App\Helpers\Cart\Cart;

new class extends Component
{
    public function updateItemQuantity(int $productId, int $quantity){
        if ($quantity <= 0){
            $quantity = 1;
        }
        if (Cart::updateItemQuantity1($productId, $quantity)){
            $this->dispatch('cart-updated');
            $this->js("toastr.success('Quantity updated!')");
        } else{
            $this->js("toastr.error('Error updating!')");
        }
    }

    public function removeFromCart(int $productId){
        if(Cart::removeProductFromCart($productId)){
            $this->js("toastr.success('Товар успешно удален!')");
            $this->dispatch("cart-updated");
        } else {
            $this->js("toastr.error('Произошла ошибка! Товар из корзины не удален!')");
        }
    }

    public function clearCart(){
        Cart::clearCart();
        $this->dispatch("cart-updated");
        $this->js("toastr.success('Корзина очищена!')");
    }
};
?>

<div>
    <br><br>
    <div class="container">
                <div class="row">

                    <div class="col-lg-8 mb-3">
                        <div class="cart-content p-3 h-100 bg-white">
                            @if($cart = \App\Helpers\Cart\Cart::getCart())
                            <div class="table-responsive">
                                <table class="table align-middle table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Photo</th>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Qty</th>
                                            <th>Total</th>
                                            <th><i class="fa-regular fa-trash-can"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cart as $id => $item)
                                        <tr wire:key="{{ $id }}">
                                            <td class="product-img-td">
                                                <a href="{{ route('product', $item['slug']) }}" wire:navigate>
                                                    <img src="{{ asset($item['image']) }}" alt="">
                                                </a>
                                            </td>
                                            <td>
                                                <a href="{{ route('product', $item['slug']) }}" wire:navigate class="cart-content-title">
                                                    {{ $item['title'] }}
                                                </a>
                                            </td>
                                            <td>${{ $item['price'] }}</td>
                                            <td x-data="{qty: {{ $item['quantity'] }}}">
                                                <div class="input-group" style="flex-wrap: nowrap">
                                                    <input type="number" value="{{ $item['quantity'] }}" x-model="qty" class="form-control cart-qty" min="1" style="width: 50px">
                                                    <button class="btn btn-warning" x-on:click="$wire.updateItemQuantity({{ $id }}, qty)">
                                                        <i class="fa-solid fa-rotate"></i>
                                                    </button>
                                                </div>
                                            </td>
                                            <td>${{ $item['quantity'] * $item['price'] }}</td>
                                            <td>
                                                <button class="btn btn-danger"x-on:cart-updated.window="$wire.$refresh()" wire:click="removeFromCart({{ $id }})">
                                                    <i class="fa-regular fa-circle-xmark"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="6" class="text-end">
                                                <button class="btn btn-outline-danger" wire:click="clearCart">Clear Cart</button>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            @else
                                <p>Cart is empty</p>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4 mb-3">

                        <div class="cart-summary p-3 sidebar">
                            <h5 class="section-title"><span>Cart Summary</span></h5>

                            <div class="d-flex justify-content-between my-3">
                                <h6>Products</h6>
                                <h6>{{ \App\Helpers\Cart\Cart::getCartQuantityItems() }}</h6>
                            </div>

                            <div class="d-flex justify-content-between my-3 border-bottom">
                                <h6>Items</h6>
                                <h6>{{ \App\Helpers\Cart\Cart::getCartQuantityTotal() }}</h6>
                            </div>

                            <div class="d-flex justify-content-between my-3">
                                <h3>Total</h3>
                                <h3>${{ \App\Helpers\Cart\Cart::getCartTotal() }}</h3>
                            </div>

                            @if($cart)
                            <div class="d-grid">
                                <a wire:navigate href="{{ route('checkout') }}" class="btn btn-warning">Checkout</a>
                            </div>
                            @endif

                        </div>

                    </div>

                </div>
            </div>
</div>