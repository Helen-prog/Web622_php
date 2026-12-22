<?php

use Livewire\Component;
use App\Helpers\Cart\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\DB;  //
use Illuminate\Support\Facades\Log;  //

new class extends Component {
    public string $name;
    public string $email;
    public string $note;

    public function mount()
    {
        $this->name = auth()->user()->name ?? '';
        $this->email = auth()->user()->email ?? '';
    }

    public function saveOrder()
    {
        $validated = $this->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'note' => 'string|nullable',
        ]);
        $validated = array_merge($validated, [
            'user_id' => auth()->id(),
            'total' => Cart::getCartTotal(),
        ]);
        // dump($validated);

        try {
            DB::beginTransaction();  // biginTransaction()
            $order = Order::create($validated);
            $order_products = [];
            $cart = Cart::getCart();
            foreach ($cart as $product_id => $product) {
                $order_products[] = [
                    'product_id' =>  $product_id,
                    'title' => $product['title'],
                    'price' => $product['price'],
                    'quantity' => $product['quantity'],
                    'slug' => $product['slug'],
                    'image' => $product['image']
                ];
            }
            $order->orderProducts()->createMany($order_products);
            $this->js('toastr.success("Success ordering!")');
            DB::commit();
            session()->forget('cart');  // удаляем товары из корзины
            $this->dispatch('cart-updated');  //
        } catch(Exception $e){
            DB::rollBack();
            Log::error($e->getMessage());
            $this->js('toastr.error("Error ordering!")');
        }
    }
};
?>

<div>
    <br><br>
    <div class="container">

        @if ($cart = \App\Helpers\Cart\Cart::getCart())
            <div class="ajax-loader" id="ajaxLoader">
                <img src="assets/img/ripple.svg" alt="">
            </div>

            <div class="row">

                <div class="col-lg-8 mb-3">
                    <div class="Checkout p-3 h-100 bg-white">

                        <h1 class="section-title h5"><span>Checkout</span></h1>
                        <form action="" wire:submit="saveOrder" class="needs-validation" id="checkoutForm"
                            novalidate>
                            <div class="row g-3">

                                @guest

                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" id="name" name="name"
                                            class="form-control @error('name') is-invalid @enderror" placeholder="John Doe"
                                            aria-label="Name" required wire:model="name">
                                        @error('name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" id="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            placeholder="doe@mail.com" aria-label="Email" required wire:model="email">
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                @endguest


                                <div class="col">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control @error('note') is-invalid @enderror" name="comment" id="comment" rows="3"
                                        placeholder="Order note..." wire:model="note"></textarea>
                                    @error('note')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="d-grid mt-3">
                                    <button type="submit" class="btn btn-warning">Checkout</button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4 mb-3">

                    <div class="cart-summary p-3 sidebar h-100">
                        <h5 class="section-title"><span>Cart Summary</span></h5>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart as $k => $item)
                                    <tr wire:key="{{ $k }}">
                                        <td>
                                            {{ $item['title'] }}
                                        </td>
                                        <td class="text-end">{{ $item['quantity'] }} x {{ $item['price'] }}</td>
                                    </tr>
                                   @endforeach
                                </tbody>
                                <tfoot>
                                    
                                    <tr>
                                        <td><h4>Total</h4></td>
                                        <td class="text-end"><h4>${{ Cart::getCartTotal() }}</h4></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>                     

                    </div>

                </div>

            </div>
        @else
            <p>Cart is empty...</p>
        @endif
    </div>
</div>
