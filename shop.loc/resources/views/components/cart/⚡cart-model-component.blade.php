<?php

use Livewire\Component;
use App\Helpers\Cart\Cart;

new class extends Component {
    public function removeFromCart(int $productId)
    {
        if (Cart::removeProductFromCart($productId)) {
            $this->js("toastr.success('Товар успешно удален!')");
            $this->dispatch('cart-updated');
        } else {
            $this->js("toastr.error('Произошла ошибка! Не удалось удалить товар')");
        }
    }

    public function updateQuantity(int $productId, int $quantity)
    {
        if (Cart::updateItemQuantity($productId, $quantity)) {
            $this->dispatch('cart-updated');
        }
    }

    public function removeItem(int $productId)
    {
        if (Cart::removeProductFromCart($productId)) {
            $this->dispatch('cart-updated');
            $this->js("toastr.info('Товар удален из корзины')");
        }
    }
};
?>

<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCart" aria-labelledby="offcanvasCartLabel"
    wire:ignore.self>
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasCartLabel">Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        @if ($cart = Cart::getCart())
            <div class="table-responsive">
                <table class="table offcanvasCart-table" x-on:cart-updated.window="$wire.$refresh()">
                    <tbody>
                        @foreach ($cart as $id => $item)
                            <tr wire:key="{{ $id }}">
                                <td class="product-img-td"><a href="{{ route('product', $item['slug']) }}"><img
                                            src="{{ asset($item['image']) }}" alt=""></a>
                                </td>
                                <td><a href="{{ route('product', $item['slug']) }}">{{ $item['title'] }}</a></td>
                                <td>${{ $item['price'] }}</td>
                                <td>
                                    <div class="d-flex aline-items-center gap-1 text-nowrap">
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                            wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] - 1 }})">-</button>
                                        &times;{{ $item['quantity'] }}
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                            wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] + 1 }})">+</button>
                                    </div>
                                </td>

                                <td><button wire:click="removeFromCart({{ $id }})" class="btn btn-danger"><i
                                            class="fa-regular fa-circle-xmark"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end">Total:</td>
                            <td>${{ Cart::getCartTotal() }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @else
            <p>Корзина пуста...</p>
        @endif


        <div class="text-end mt-3">
            <a wire:navigate href="{{ route('cart') }}" class="btn btn-outline-warning">Cart</a>
            <a wire:navigate href="{{ route('checkout') }}" class="btn btn-outline-secondary">Checkout</a>
        </div>

    </div>
</div>

<style>
    #offcanvasCart {
        --bs-offcanvas-width: 500px;
    }
</style>
