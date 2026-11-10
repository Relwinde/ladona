@php
    use App\Models\Product;
@endphp

<div>
    <div class="th-sort-bar">
        <div class="row justify-content-between align-items-center">
            <div class="col-md-auto">
                <p class="woocommerce-result-count">Recherche</p>
                <input wire:model.live.debounce="search" placeholder="Saisissez un mot clé" type="text" name="" id="">
            </div>
            <div class="col-md-auto">
                <form class="woocommerce-ordering" method="get">
                    <select wire:model.live="category" class="orderby" aria-label="Shop order">
                        <option value="all" selected="selected">Selectionner une catégorie</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($category->id === $this->category)>
                                {{ $category->name }}
                            </option> 
                        @endforeach
                    </select>

                </form>
            </div>
            <div class="col-md-auto">
                <a style="margin: 5px;" href="" class="th-btn sideMenuToggler2">Mon panier<i class="fa-regular fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
    <div class="text-center">
        {{ $this->products->links('vendor.pagination.bootstrap-5') }}
        {{-- <ul>
            <li><a href="blog.html"><i class="fa-solid fa-arrow-left"></i></a></li>
            <li><a href="blog.html">1</a></li>
            <li><a href="blog.html">2</a></li>
            <li><a href="blog.html"><i class="fa-solid fa-arrow-right"></i></a></li>
        </ul> --}}
    </div>
    <div class="row">

        @foreach ($this->products as $product)
            <div class="col-xl-4 col-md-4 col-sm-4 col-6">
                <div class="th-product product-grid">
                    <div class="product-img">
                        <img src="assets/img/product/{{ $product->img ?? "product_1_1.jpg" }}" alt="Product Image">
                        <div class="product-action style1">
                            <a wire:click="addProduct('{{ $product->id }}')" href="javascript:void(0)"><span class="action-text">Ajouter</span><span class="icon"><i class="fa-regular fa-cart-shopping"></i></span></a>
                            {{-- <a href="wishlist.html"><span class="action-text">wishlist</span><span class="icon"><i class="fal fa-heart"></i></span></a>

                            <a class="popup-content" href="#QuickView"><span class="action-text">Compare</span><span class="icon"><i class="fa-regular fa-eye"></i></span></a> --}}
                        </div>
                    </div>
                    <div class="product-grid_wrapper">
                        <div class="product-content">
                            <h3 class="box-title"><a wire:click='debug' class="text-inherit" href="javascript:void(0)">{{ $product->name }}</a>
                            </h3>
                            <div class="product-category">{{ $product->category->name }}</div>
                        </div>
                        <div class="product-grid_content">
                            <span class="price">{{ $product->price }} FCFA</span>
                            {{-- <div class="star-rating" role="img" aria-label="Rated 5.00 out of 5">
                                <span>Rated <strong class="rating">5.00</strong> out of 5 based on <span class="rating">1</span>
                                    customer rating</span>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>     
        @endforeach
    </div>                
    <div class="mt-4 text-center">
        {{ $this->products->links('vendor.pagination.bootstrap-5') }}
        {{-- <ul>
            <li><a href="blog.html"><i class="fa-solid fa-arrow-left"></i></a></li>
            <li><a href="blog.html">1</a></li>
            <li><a href="blog.html">2</a></li>
            <li><a href="blog.html"><i class="fa-solid fa-arrow-right"></i></a></li>
        </ul> --}}
    </div>   


        <!--==============================
    Sidemenu
    ============================== -->
    <div class="sidemenu-wrapper shopping-cart d-none d-lg-block ">
        <div class="sidemenu-content">
            <button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
            <div class="widget woocommerce widget_shopping_cart">
                <h3 class="widget_title">Votre panier</h3>
                <div class="widget_shopping_cart_content">
                    <ul class="woocommerce-mini-cart cart_list product_list_widget ">

                        @foreach ($cart_articles as $key => $value)
                            <li class="woocommerce-mini-cart-item mini_cart_item">
                                <a href="javascript:void(0)" wire:click.prevent='removeProduct({{  Product::find($key)->id }})' class="remove">
                                    <i class="far fa-times"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('assets/img/product/' . (Product::find($key)->img ?? 'product_1_1.jpg')) }}" alt="Cart Image">
                                    {{ Product::find($key)->name }}
                                </a>
                                <span class="quantity">
                                    {{ $value ?? 0 }} ×
                                    <span class="woocommerce-Price-amount amount">
                                        {{ number_format(Product::find($key)->price, 0, ',', ' ') }} FCFA
                                    </span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="woocommerce-mini-cart__total total">
                        <strong>Total:</strong>
                        <span class="woocommerce-Price-amount amount">
                            <span class="woocommerce-Price-currencySymbol"></span>{{ number_format($amount, 0, ',', ' ') }} FCFA</span>
                    </p>
                    <p class="woocommerce-mini-cart__buttons buttons">
                        <a href="cart.html" class="th-btn wc-forward">Voir ma commande</a>
                        <a href="checkout.html" class="th-btn checkout wc-forward">Payer</a>
                    </p>
                </div>
            </div>
        </div>
    </div>