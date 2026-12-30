@php
    // Items whose product was deleted since they were added are skipped.
    $cartItems = $this->cart?->items->filter(fn ($item) => $item->product !== null) ?? collect();
@endphp

<div x-on:shop-step-changed.window="$el.scrollIntoView({ behavior: 'smooth', block: 'start' })"
     style="scroll-margin-top: 120px">

    @switch($this->step_number)
        @case(1)
            <div id="shop-products">
                <div class="th-sort-bar">
                    <div class="row justify-content-between align-items-end">
                        {{-- The search takes all the free width of the bar. --}}
                        <div class="col-md">
                            <label for="shop-search" class="woocommerce-result-count d-block">Recherche</label>
                            <div class="shop-search">
                                <i class="fa-regular fa-magnifying-glass shop-search__icon" aria-hidden="true"></i>
                                <input wire:model.live.debounce="search" id="shop-search" type="search"
                                       placeholder="Rechercher un produit : crème, savon, huile…" autocomplete="off">
                            </div>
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
                            <a style="margin: 5px;" href="javascript:void(0)" class="th-btn" x-on:click.prevent="$dispatch('open-cart')">Mon panier<i class="fa-regular fa-arrow-right ms-2"></i></a>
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
                <div class="row g-3">

                    @foreach ($this->products as $product)
                        {{-- 6 per row from 1400px (wide container), 4 below. --}}
                        <div class="col-xxl-2 col-xl-3 col-lg-3 col-md-4 col-6" wire:key="product-{{ $product->id }}">
                            @include('livewire.elements.partials.product-card', ['product' => $product])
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

                @if (blank($this->search) && $this->category === 'all' && $this->suggestions->isNotEmpty())
                    <div class="shop-suggestions mt-5">
                        <h2 class="h4 summary-title mb-3">Nos suggestions</h2>
                        <div class="row g-3">
                            {{-- Up to 6: one full row from 1400px; the 5th and 6th are hidden below, to keep one row of 4. --}}
                            @foreach ($this->suggestions as $product)
                                <div @class(['col-xxl-2 col-xl-3 col-lg-3 col-md-4 col-6', 'd-none d-xxl-block' => $loop->index >= 4])
                                     wire:key="suggestion-{{ $product->id }}">
                                    @include('livewire.elements.partials.product-card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Floating cart button: always visible, opens the cart side panel below. --}}
                @php $cartCount = $this->cart?->itemsCount() ?? 0; @endphp
                <button type="button" class="cart-fab"
                        x-data="{ bump: false }"
                        x-on:cart-updated.window="bump = true; setTimeout(() => bump = false, 600)"
                        x-bind:class="{ 'is-bumping': bump }"
                        x-on:click="$dispatch('open-cart')"
                        aria-label="Ouvrir mon panier ({{ $cartCount }} {{ $cartCount > 1 ? 'articles' : 'article' }})">
                    <i class="fa-regular fa-cart-shopping"></i>
                    @if ($cartCount > 0)
                        <span class="cart-fab__count">{{ $cartCount }}</span>
                    @endif
                </button>

                    <!--==============================
                Sidemenu
                ============================== -->
                <div class="sidemenu-wrapper shopping-cart"
                     wire:ignore.self
                     x-data="{ open: false }"
                     x-on:open-cart.window="open = true"
                     x-on:keydown.escape.window="open = false"
                     x-bind:class="{ 'show': open }"
                     x-on:click="open = false">
                    <div class="sidemenu-content" x-on:click.stop>
                        <button type="button" class="closeButton" x-on:click="open = false"><i class="far fa-times"></i></button>
                        <div class="widget woocommerce widget_shopping_cart">
                            @if ($cartItems->isEmpty())
                                <h3 class="widget_title">Votre panier est vide</h3>

                            @else
                                <h3 class="widget_title">Votre panier</h3>
                            @endif
                            <div class="widget_shopping_cart_content">
                                <ul class="woocommerce-mini-cart cart_list product_list_widget ">

                                    @foreach ($cartItems as $item)
                                        <li class="woocommerce-mini-cart-item mini_cart_item" wire:key="side-cart-{{ $item->id }}">
                                            <a href="javascript:void(0)" wire:click.prevent="removeProduct('{{ $item->product_id }}')" class="remove">
                                                <i class="far fa-times"></i>
                                            </a>
                                            <a href="javascript:void(0)">
                                                <img src="{{ asset('assets/img/product/' . ($item->product->img ?? 'product_1_1.jpg')) }}" alt="Cart Image">
                                                {{ $item->product->name }}
                                            </a>
                                            <span class="quantity">
                                                {{ $item->quantity }} ×
                                                <span class="woocommerce-Price-amount amount">
                                                    {{ number_format($item->unitPrice(), 0, ',', ' ') }} FCFA
                                                </span>
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                                <p class="woocommerce-mini-cart__total total">
                                    <strong>Total:</strong>
                                    <span class="woocommerce-Price-amount amount">
                                        <span class="woocommerce-Price-currencySymbol"></span>{{ number_format($this->amount, 0, ',', ' ') }} FCFA</span>
                                </p>
                                <p class="woocommerce-mini-cart__buttons buttons">
                                    @if ($cartItems->isNotEmpty())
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
                    @error('cart')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <form action="#" class="woocommerce-cart-form">
                        <table class="cart_table">
                            <thead>
                                <tr>
                                    <th class="cart-col-image">Produit</th>
                                    <th class="cart-col-productname">Nom</th>
                                    <th class="cart-col-price">Prix</th>
                                    <th class="cart-col-quantity">Quantité</th>
                                    <th class="cart-col-total">Total</th>
                                    <th class="cart-col-remove">Retirer</th>
                                </tr>
                            </thead>
                            <tbody>
    
                                @foreach ($cartItems as $item)
                                    <tr class="cart_item" wire:key="cart-row-{{ $item->id }}">
                                        <td data-title="Produit">
                                            <a class="cart-productimage" href="javascript:void(0)"><img width="91" height="91" src="{{ asset('assets/img/product/' . ($item->product->img ?? 'product_1_1.jpg')) }}" alt="Image"></a>
                                        </td>
                                        <td data-title="Nom">
                                            <a class="cart-productname" href="javascript:void(0)">{{ $item->product->name }}</a>
                                        </td>
                                        <td data-title="Prix">
                                            <span class="amount"><bdi>{{ number_format($item->unitPrice(), 0, ',', ' ') }}<span> FCFA</span></bdi></span>
                                        </td>
                                        <td data-title="Quantité">
                                            <div class="quantity">
                                                <button wire:click.prevent="removeProduct('{{ $item->product_id }}')" class="quantity-minus qty-btn"><i class="far fa-minus"></i></button>
                                                <input type="number" class="qty-input" value="{{ $item->quantity }}" min="1" max="99" readonly>
                                                <button wire:click.prevent="addProduct('{{ $item->product_id }}')" class="quantity-plus qty-btn" @disabled($item->quantity >= $item->product->stock)><i class="far fa-plus"></i></button>
                                            </div>
                                        </td>
                                        <td data-title="Total">
                                            <span class="amount"><bdi>{{ number_format($item->lineTotal(), 0, ',', ' ') }}<span> FCFA</span></bdi></span>
                                        </td>
                                        <td data-title="Retirer">
                                            <a wire:click.prevent="deleteProduct('{{ $item->product_id }}')" wire:confirm="Êtes-vous sûr de vouloir supprimer ce produit ?" href="javascript:void(0)" class="remove"><i class="fal fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
    
    
                            </tbody>
                        </table>
                    </form>

                    @if ($this->suggestions->isNotEmpty())
                        <div class="shop-suggestions mb-4">
                            <h2 class="h4 summary-title mb-3">Vous aimerez aussi</h2>
                            <div class="row g-3">
                                @foreach ($this->suggestions->take(4) as $product)
                                    <div class="col-xl-3 col-lg-3 col-md-4 col-6" wire:key="cart-suggestion-{{ $product->id }}">
                                        @include('livewire.elements.partials.product-card', ['product' => $product])
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="row justify-content-between">
                        <div class="col-md-6 col-lg-6">
                            <h2 class="h4 summary-title">Total du panier</h2>
                            <table class="cart_totals">
                                <tbody>
                                    <tr>
                                        <td>Sous-total</td>
                                        <td data-title="Sous-total">
                                            <span class="amount"><bdi>{{ number_format($this->amount, 0, ',', ' ') }}<span> FCFA</span></bdi></span>
                                        </td>
                                    </tr>
                                    <tr class="shipping">
                                        <th>Livraison</th>
                                        <td data-title="Shipping and Handling">
                                            <ul class="woocommerce-shipping-methods list-unstyled">
                                                @foreach ($fulfillments as $option)
                                                    <li>
                                                        <input wire:model.live="fulfillment" type="radio" id="fulfillment_{{ $option->value }}" value="{{ $option->value }}" class="shipping_method">
                                                        <label for="fulfillment_{{ $option->value }}">{{ $option->render() }}</label>
                                                    </li>
                                                @endforeach
                                            </ul>
                                            @error('fulfillment') <small class="text-danger">{{ $message }}</small> @enderror
                                        </td>
                                    </tr>
                                    @if ($fulfillment === \App\Enums\Fulfillment::DELIVERY->value)
                                        <tr class="shipping">
                                            <th>Adresse de livraison</th>
                                            <td data-title="Adresse de livraison">
                                                <select wire:model.live="delivery_address_id" class="form-control">
                                                    <option value="">Sélectionner une adresse</option>
                                                    @foreach ($delivery_addresses as $address)
                                                        <option value="{{ $address->id }}" wire:key="zone-{{ $address->id }}">
                                                            {{ $address->name }} — {{ number_format($address->fee, 0, ',', ' ') }} FCFA
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('delivery_address_id') <small class="text-danger">{{ $message }}</small> @enderror
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Frais de livraison</td>
                                            <td data-title="Frais de livraison">
                                                @if ($delivery_address_id)
                                                    <span class="amount"><bdi>{{ number_format($this->deliveryFee, 0, ',', ' ') }}<span> FCFA</span></bdi></span>
                                                @else
                                                    <small class="text-muted">Choisissez une adresse</small>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                    <tr class="coupon-row">
                                        <th>Code promo</th>
                                        <td data-title="Code promo">
                                            @if (auth()->guest())
                                                {{-- Promo codes are reserved to customers with an account. --}}
                                                <div class="coupon-guest">
                                                    <span>Vous avez un code promo ?</span>
                                                    <a href="javascript:void(0)" wire:click.prevent="loginForCoupon">Se connecter</a>
                                                    ou
                                                    <a href="javascript:void(0)" wire:click.prevent="registerForCoupon">créer un compte</a>
                                                    pour l’utiliser.
                                                </div>
                                            @elseif ($this->coupon)
                                                <div class="coupon-applied">
                                                    <span class="coupon-applied__pill">
                                                        <i class="fa-solid fa-ticket"></i>
                                                        {{ $this->coupon->code }} · {{ $this->coupon->label() }}
                                                    </span>
                                                    <a href="javascript:void(0)" wire:click.prevent="removeCoupon" class="coupon-applied__remove">Retirer</a>
                                                </div>
                                                @if ($this->coupon->type === \App\Enums\CouponType::FREE_DELIVERY && $fulfillment !== \App\Enums\Fulfillment::DELIVERY->value)
                                                    <small class="text-muted d-block mt-1">Ce code offre la livraison : choisissez « À livrer ».</small>
                                                @endif
                                            @else
                                                <form wire:submit="applyCoupon" class="coupon-form">
                                                    <input wire:model="coupon_input" type="text" class="form-control" placeholder="Votre code" autocomplete="off" aria-label="Code promo">
                                                    <button type="submit" class="th-btn" wire:loading.attr="disabled" wire:target="applyCoupon">Appliquer</button>
                                                </form>
                                            @endif
                                            @error('coupon_input') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                                        </td>
                                    </tr>
                                    @if ($this->discount > 0)
                                        <tr>
                                            <td>Réduction</td>
                                            <td data-title="Réduction">
                                                <span class="amount coupon-discount"><bdi>-{{ number_format($this->discount, 0, ',', ' ') }}<span> FCFA</span></bdi></span>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                                <tfoot>
                                    <tr class="order-total">
                                        <td>Total de la commande</td>
                                        <td data-title="Total">
                                            <strong><span class="amount"><bdi>{{ number_format($this->orderTotal, 0, ',', ' ') }}<span> FCFA</span></bdi></span></strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="col-md-6 col-lg-5">
                            <h2 class="h4 summary-title">Vos informations</h2>
                            <div class="woocommerce-checkout">
                                <div class="form-group mb-3">
                                    <label for="customer_name">Nom complet *</label>
                                    <input wire:model="customer_name" id="customer_name" type="text" class="form-control" placeholder="Votre nom">
                                    @error('customer_name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="form-group mb-3">
                                    <label for="customer_whatsapp">Numéro WhatsApp *</label>
                                    <input wire:model="customer_whatsapp" id="customer_whatsapp" type="tel" class="form-control" placeholder="+226 70 00 00 00" autocomplete="tel">
                                    <small class="text-muted d-block">Avec l'indicatif du pays (ex. +226, +225, +33). Nous vous contacterons sur WhatsApp pour le suivi de votre commande.</small>
                                    @error('customer_whatsapp') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="form-group mb-3">
                                    <label for="customer_phone">Autre numéro (si différent)</label>
                                    <input wire:model="customer_phone" id="customer_phone" type="tel" class="form-control" placeholder="Avec l'indicatif du pays">
                                    @error('customer_phone') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="form-group mb-3">
                                    <label for="notes">Remarque</label>
                                    <textarea wire:model="notes" id="notes" class="form-control" rows="2"></textarea>
                                    @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="wc-proceed-to-checkout mb-30 d-flex align-items-center gap-2 flex-wrap">
                                <div class="btn-group">
                                    <a href="javascript:void(0)" wire:click.prevent="placeOrder" wire:loading.attr="disabled" class="th-btn">Procéder au paiement</a>
                                </div>
                                <div class="btn-group">
                                    <a href="javascript:void(0)" wire:click.prevent="$set('step_number', 1)" class="th-btn style2">Retour à la boutique</a>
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
