<?php

use Livewire\Component;
use App\Models\Product;
use App\Helpers\Cart\Cart;
use Livewire\Attributes\On;

new class extends Component {
    public string $slug = '';
    public $quantity = 1;
    public $cartQuantity = 0;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->updateCartQuantity();
    }

    #[On('cart-updated')]
    public function updateCartQuantity()
    {
        $this->cartQuantity = Cart::getCartQuantityTotal();
    }

    public function add2Cart(int $productId)
    {
        $qty = max(1, (int) $this->quantity);

        if (Cart::add2Cart($productId, $qty)) {
            $this->js("toastr.success('Товар успешно добавлен в корзину!')");
            $this->dispatch('cart-updated');
            $this->quantity = 1;
        } else {
            $this->js("toastr.error('Произошла ошибка! Товар в корзину не добавлен')");
        }
    }

    public function render()
    {
        $product = Product::where('slug', '=', $this->slug)->firstOrFail();
        $related_products = Product::where('id', '!=', $product->id)->limit(8)->get();
        return $this->view([
            'product' => $product,
            'related_products' => $related_products,
        ]);
    }
};
?>

<div>
    <br><br>
    <div class="container">
        <div class="row">
            <div class="col-md-5 col-lg-4 mb-3">
                <div class="bg-white h-100">
                    <div id="carouselExampleFade" class="carousel carousel-dark slide carousel-fade">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="{{ asset($product->getImage()) }}" class="d-block w-100" alt="...">
                            </div>

                            @foreach ($product->gallery as $item)
                                <div class="carousel-item">
                                    <img src="{{ asset($item) }}" class="d-block w-100" alt="...">
                                </div>
                            @endforeach

                        </div>
                        @if ($product->gallery)
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-7 col-lg-8 mb-3">
                <div class="bg-white product-content p-3 h-100">
                    <h1 class="section-title h3"><span>{{ $product->title }}</span></h1>

                    <div class="product-price">
                        @if ($product->old_price)
                            <small>${{ $product->old_price }}</small>
                        @endif
                        ${{ $product->price }}
                    </div>

                    <p>{{ $product->excerpt }}</p>

                    <div class="product-add2cart">
                        <div class="input-group">
                            <input type="number" class="form-control" value="1" min="1"
                                wire:model="quantity">
                            <button wire:click="add2Cart({{ $product->id }})" class="btn btn-warning"><i
                                    class="fas fa-shopping-cart"></i> Add to
                                cart</button>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-lg-4 mb-2">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa-solid fa-shield-halved"></i> Гарантия
                                    </h5>
                                    <ul class="list-unstyled">
                                        <li>Гарантия 1 год</li>
                                        <li>Возвращение товара в течение 14 дней</li>
                                        <li>Гарантия качества</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-2">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa-solid fa-truck-fast"></i> Доставка</h5>
                                    <ul class="list-unstyled">
                                        <li>Доставка по всей стране</li>
                                        <li>Доставка почтой</li>
                                        <li>Самовывоз</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 mb-2">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fa-regular fa-credit-card"></i> Оплата</h5>
                                    <ul class="list-unstyled">
                                        <li>Наличный рассчет</li>
                                        <li>Безналичный рассчет</li>
                                        <li>VISA/MasterCard</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="product-content-details bg-white p-4">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="description-tab" data-bs-toggle="tab"
                                data-bs-target="#description-tab-pane" type="button" role="tab"
                                aria-controls="description-tab-pane" aria-selected="true">Description</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="features-tab" data-bs-toggle="tab"
                                data-bs-target="#features-tab-pane" type="button" role="tab"
                                aria-controls="features-tab-pane" aria-selected="false">Features</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="description-tab-pane" role="tabpanel"
                            aria-labelledby="description-tab" tabindex="0">
                            {!! $product->content !!}
                        </div>
                        <div class="tab-pane fade" id="features-tab-pane" role="tabpanel" aria-labelledby="features-tab"
                            tabindex="0">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th scope="row">Colors</th>
                                        <td>white, black, pink</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Sizes</th>
                                        <td>S, M, L</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($related_products->isNotEmpty())
        <section class="new-products" wire:ignore>
            <div class="container">
                <div class="row mb-5">
                    <div class="col-12">
                        <h2 class="section-title">
                            <span>Новинки</span>
                        </h2>
                    </div>
                </div>

                <div class="owl-carousel owl-theme owl-carousel-full">
                    @foreach ($related_products as $product)
                        <div class="product-card" wire:key="{{ $product->id }}">
                            @include('incs.product-card')
                        </div>
                    @endforeach
                </div>

            </div>
        </section>
    @endif
</div>
