{{-- Product card for the shop grid and the suggestion rows. Expects $product (with category loaded). --}}
<div class="th-product product-grid product-compact">
    <div class="product-img">
        <img src="{{ asset('assets/img/product/' . ($product->img ?? 'product_1_1.jpg')) }}" alt="{{ $product->name }}">
        @if ($product->isOutOfStock())
            <span class="badge bg-danger position-absolute top-0 start-0 m-2">Rupture</span>
        @elseif ($product->isOnPromo())
            <span class="badge product-promo-badge position-absolute top-0 start-0 m-2">-{{ $product->discountPercent() }}%</span>
        @endif
        <div class="product-action style1">
            @unless ($product->isOutOfStock())
                <a wire:click="addProduct('{{ $product->id }}')" href="javascript:void(0)"><span class="action-text">Ajouter</span><span class="icon"><i class="fa-regular fa-cart-shopping"></i></span></a>
            @endunless
        </div>
    </div>
    <div class="product-grid_wrapper">
        <div class="product-content">
            <h3 class="box-title"><span class="text-inherit">{{ $product->name }}</span></h3>
            <div class="product-category">{{ $product->category?->name }}</div>
        </div>
        <div class="product-grid_content">
            @if ($product->isOnPromo())
                <span class="price">
                    <del class="product-old-price">{{ number_format((float) $product->price, 0, ',', ' ') }}</del>
                    {{ number_format($product->promo_price, 0, ',', ' ') }} FCFA
                </span>
            @else
                <span class="price">{{ number_format((float) $product->price, 0, ',', ' ') }} FCFA</span>
            @endif
        </div>
    </div>
</div>
