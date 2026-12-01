<div>
    <!--==============================
        Breadcumb
    ============================== -->
    <div class="breadcumb-wrapper breadcumb-compact" data-bg-src="assets/img/breadcumb/breadcumb-bg-2.jpg">
        <div class="container">
            <div class="breadcumb-content">
                <h2 class="breadcumb-title">Shop</h2>
                <div class="breadcumb-menu-wrapper">
                    <ul class="breadcumb-menu">
                        <li><a href="/">Acceuil</a></li>
                        <li>Shop</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!--==============================
    Product Area
    ==============================-->
    <section class="shop-products-section space-extra-bottom">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    @livewire('elements.products-list')
                </div>
            </div>
        </div>
    </section>

    @guest
        @include('partials.shop.signup-popup')
    @endguest
</div>
