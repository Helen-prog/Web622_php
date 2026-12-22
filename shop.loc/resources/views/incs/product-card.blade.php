<div class="product-card">
    <div class="product-card-offer">
        @if ($product->is_hit)
            <div class="offer-hit">Hit</div>
        @endif
        @if ($product->is_new)
            <div class="offer-new">New</div>
        @endif
    </div>
    <div class="product-thumb">
        <a href="{{ route('product', $product->slug) }}"><img src="{{ asset($product->image) }}" alt=""></a>
    </div>
    <div class="product-details">
        <h4>
            <a href="{{ route('product', $product->slug) }}">{{ $product->title }}</a>
        </h4>

        <div class="product-bottom-details d-flex justify-content-between">
            <div class="product-price">
                @if ($product->old_price)
                    <small>${{ $product->old_price }}</small>
                @endif
                ${{ $product->price }}
            </div>
            <div class="product-links">
                
                <livewire:add-to-cart :product="$product" :key="'cart-'.$product->id" />

            </div>
        </div>
    </div>
</div>
