@php
    use App\Models\Product;
@endphp

<div>

    @switch($this->step_number)
        @case(1)
            <div id="shop-products">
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
                    {{ $this->products->links('vendor.livewire.shop', ['scrollTo' => '#shop-products']) }}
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
                    {{ $this->products->links('vendor.livewire.shop', ['scrollTo' => '#shop-products']) }}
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
                            @if (sizeof($cart_articles)==0)
                                <h3 class="widget_title">Votre panier est vide</h3>
                                
                            @else
                                <h3 class="widget_title">Votre panier</h3>
                            @endif
                            <div class="widget_shopping_cart_content">
                                <ul class="woocommerce-mini-cart cart_list product_list_widget ">
            
                                    @foreach ($cart_articles as $key => $value)
                                        <li class="woocommerce-mini-cart-item mini_cart_item">
                                            <a href="javascript:void(0)" wire:click.prevent="removeProduct('{{  Product::find($key)->id }}')" class="remove">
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
                                    @if (sizeof($cart_articles) > 0)
                                        <a href="javascript:void(0)" wire:click.prevent='set_step_number' class="th-btn wc-forward" >Passer à la caisse</a>    
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            
            </div>
            
            @break
    
        @case(2)
                <!--==============================
                Cart Area
                ==============================-->
            <div class="th-cart-wrapper">
                <div class="container">
                    <div class="woocommerce-notices-wrapper">
                        <div class="woocommerce-message">Votre commande :</div>
                    </div>
                    <form action="#" class="woocommerce-cart-form">
                        <table class="cart_table">
                            <thead>
                                <tr>
                                    <th class="cart-col-image">Image</th>
                                    <th class="cart-col-productname">Nom</th>
                                    <th class="cart-col-price">Prix</th>
                                    <th class="cart-col-quantity">Quantité</th>
                                    <th class="cart-col-total">Total</th>
                                    <th class="cart-col-remove">Supprimer</th>
                                </tr>
                            </thead>
                            <tbody>
    
                                @foreach ($cart_articles as $product => $number)
                                    <tr class="cart_item">
                                        <td data-title="Produit">
                                            <a class="cart-productimage" href="shop-detailis.html"><img width="91" height="91" src="{{ asset('assets/img/product/' . (Product::find($product)->img ?? 'product_1_1.jpg')) }}" alt="Image"></a>
                                        </td>
                                        <td data-title="Nom">
                                            <a class="cart-productname" href="shop-detailis.html">{{ Product::find($product)->name }}</a>
                                        </td>
                                        <td data-title="Prix">
                                            <span class="amount"><bdi>{{ number_format(Product::find($product)->price, 0, ',', ' ') }}<span> CFA</span></bdi></span>
                                        </td>
                                        <td data-title="Quantité">
                                            <div class="quantity">
                                                <button  wire:click.prevent="removeProduct('{{  Product::find($product)->id }}')" class="quantity-minus qty-btn"><i class="far fa-minus"></i></button>
                                                <input type="number" class="qty-input" value="{{ $number ?? 0 }}" min="1" max="99">
                                                <button  wire:click.prevent="addProduct('{{  Product::find($product)->id }}')" class="quantity-plus qty-btn"><i class="far fa-plus"></i></button>
                                            </div>
                                        </td>
                                        <td data-title="Total">
                                            <span class="amount"><bdi>{{ number_format(Product::find($product)->price * $number, 0, ',', ' ') }}<span>F CFA</span></bdi></span>
                                        </td>
                                        <td data-title="Remove">
                                            <a wire:click.prevent="deleteProduct('{{ Product::find($product)->id }}')" wire:confirm="Êtes-vous sûr de vouloir supprimer ce produit ?" href="javascript:void(0)" class="remove"><i class="fal fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
    
    
                            </tbody>
                        </table>
                    </form>
                    <div class="row justify-content-end">
                        <div class="col-md-8 col-lg-7 col-xl-6">
                            <h2 class="h4 summary-title">Cart Totals</h2>
                            <table class="cart_totals">
                                <tbody>
                                    <tr>
                                        <td>Total</td>
                                        <td data-title="Cart Subtotal">
                                            <span class="amount"><bdi>{{ number_format($amount, 0, ',', ' ') }}<span> FCFA</span></bdi></span>
                                        </td>
                                    </tr>
                                    <tr class="shipping">
                                        <th>Livraison</th>
                                        <td data-title="Shipping and Handling">
                                            <ul class="woocommerce-shipping-methods list-unstyled">
                                                <li>
                                                    <input type="radio" id="free_shipping" name="shipping_method" class="shipping_method">
                                                    <label for="free_shipping">À livrer</label>
                                                </li>
                                                <li>
                                                    <input type="radio" id="flat_rate" name="shipping_method" class="shipping_method" checked="checked">
                                                    <label for="flat_rate">À retirer</label>
                                                </li>
                                            </ul>
                                            {{-- <p class="woocommerce-shipping-destination">
                                                Shipping options will be updated during checkout.
                                            </p>
                                            <form action="#" method="post">
                                                <a href="#" class="shipping-calculator-button">Change address</a>
                                                <div class="shipping-calculator-form">
                                                    <p class="form-row">
                                                        <select class="form-select">
                                                            <option value="AR">Argentina</option>
                                                            <option value="AM">Armenia</option>
                                                            <option value="BD" selected="selected">Bangladesh</option>
                                                        </select>
                                                    </p>
                                                    <p>
                                                        <select class="form-select">
                                                            <option value="">Select an option…</option>
                                                            <option value="BD-05">Bagerhat</option>
                                                            <option value="BD-01">Bandarban</option>
                                                            <option value="BD-02">Barguna</option>
                                                            <option value="BD-06">Barishal</option>
                                                        </select>
                                                    </p>
                                                    <p class="form-row">
                                                        <input type="text" class="form-control" placeholder="Town / City">
                                                    </p>
                                                    <p class="form-row">
                                                        <input type="text" class="form-control" placeholder="Postcode / ZIP">
                                                    </p>
                                                    <p>
                                                        <button class="th-btn">Update</button>
                                                    </p>
                                                </div>
                                            </form> --}}
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="order-total">
                                        <td>Total de la commande</td>
                                        <td data-title="Total">
                                            <strong><span class="amount"><bdi>{{ number_format($amount, 0, ',', ' ') }}<span> FCFA</span></bdi></span></strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                            <div class="wc-proceed-to-checkout mb-30 d-flex align-items-center gap-2 flex-wrap">
                                <div class="btn-group">
                                    <a href="checkout.html" class="th-btn">Procéder au paiement</a>
                                </div>
                                <div class="btn-group">
                                    <a href="checkout.html" class="th-btn">Payer plus tard</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            @break
    
        @default
            
    @endswitch

</div>
