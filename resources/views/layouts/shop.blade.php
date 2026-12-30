<!doctype html>
<html class="no-js" lang="fr" style="--theme-color: #a032a3;">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ $title ?? 'Shop' }}</title>
    <meta name="author" content="Relwindé">
    <meta name="description" content="Experte de la cosmétique, de la perte de poids et de la prise de forme. La qualité GARANTIE !">
    <meta name="keywords" content="dona - cosmétique - spa">
    <meta name="robots" content="{{ $robots ?? 'INDEX,FOLLOW' }}">
    @isset($referrer)
        <meta name="referrer" content="{{ $referrer }}">
    @endisset

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicons - Place favicon.ico in the root directory -->
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="icon" type="image/jpg" sizes="192x192" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="icon" type="image/jpg" sizes="32x32" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="icon" type="image/jpg" sizes="96x96" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="icon" type="image/jpg" sizes="16x16" href="{{ asset('assets/img/icon.jpg') }}">
    <link rel="manifest" href="{{ asset('assets/img/favicons/manifest.json') }}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('assets/img/icon.jpg') }}">
    <meta name="theme-color" content="#ffffff">

    <!--==============================
	  Google Fonts
	============================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

    <!--==============================
	    All CSS File
	============================== -->
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!-- Fontawesome Icon -->
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.min.css') }}">
    <!-- Slick Slider -->
    <link rel="stylesheet" href="{{ asset('assets/css/slick.min.css') }}">
    <!-- odometer -->
    <link rel="stylesheet" href="{{ asset('assets/css/odometer-theme-default.css') }}">
    <!-- flipster -->
    <link rel="stylesheet" href="{{ asset('assets/css/jquery.flipster.min.css') }}">
    <!-- datetimepicker -->
    <link rel="stylesheet" href="{{ asset('assets/css/jquery.datetimepicker.min.css') }}">
    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        .dropdown-item:active {
            background-color: #a032a3;
        }

        /* Shop banner: just enough room under the overlaid header, so products come sooner. */
        .breadcumb-wrapper.breadcumb-compact {
            padding: 125px 0 35px;
        }
        .breadcumb-compact .breadcumb-title {
            color: #fff;
        }
        .breadcumb-compact .breadcumb-menu {
            margin-top: 12px;
        }
        .shop-products-section {
            padding-top: 40px;
        }
        @media (max-width: 991px) {
            .breadcumb-wrapper.breadcumb-compact {
                padding: 105px 0 25px;
            }
        }
        @media (max-width: 575px) {
            .breadcumb-wrapper.breadcumb-compact {
                padding: 95px 0 20px;
            }
            .shop-products-section {
                padding-top: 24px;
            }
        }

        /* Compact product cards (shop grid) */
        .th-product.product-compact {
            height: 100%;
        }
        .th-product.product-compact .product-img img {
            aspect-ratio: 1 / 1;
            object-fit: cover;
        }
        .th-product.product-compact .product-grid_wrapper {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
            padding: 12px 14px;
        }
        .th-product.product-compact .product-grid_content {
            text-align: left;
        }
        .th-product.product-compact .box-title {
            font-size: 16px;
            line-height: 1.3;
        }
        .th-product.product-compact .product-category {
            font-size: 13px;
            margin-bottom: 0;
        }
        .th-product.product-compact .price {
            font-size: 16px;
            margin-bottom: 0;
        }
        /* Shop search bar: full width of its column, with a magnifying glass */
        #shop-products .th-sort-bar .row {
            --bs-gutter-x: 20px; /* the theme sets 0: keep a gap between search, category and cart button */
        }
        .shop-search {
            position: relative;
        }
        .shop-search input {
            width: 100%;
            max-width: none;
            height: 50px; /* same as the category select */
            padding-left: 48px;
        }
        .shop-search__icon {
            position: absolute;
            top: 50%;
            left: 18px;
            transform: translateY(-50%);
            color: var(--theme-color);
            pointer-events: none;
        }

        /* Promo code (checkout summary) */
        /* Field and button on one line; when the cell is too narrow, the button wraps below at full width. */
        .coupon-form {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            gap: 8px;
        }
        .coupon-form .form-control {
            flex: 999 1 140px; /* takes the free space first */
            min-width: 0;
            margin: 0;
            text-transform: uppercase;
        }
        .coupon-form .th-btn {
            flex: 1 0 auto; /* natural width, or full width once alone on its line */
            padding: 14px 18px;
            white-space: nowrap;
        }
        .coupon-applied {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .coupon-applied__pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 14px;
            color: color-mix(in srgb, var(--theme-color) 55%, #000);
            background-image: linear-gradient(135deg, #ffd27a, #f2a74b);
        }
        .coupon-applied__remove {
            font-size: 14px;
            text-decoration: underline;
        }
        .coupon-guest {
            font-size: 15px;
        }
        .coupon-guest span {
            display: block;
            font-weight: 600;
            color: var(--title-color);
        }
        .coupon-guest a {
            color: var(--theme-color);
            font-weight: 600;
            text-decoration: underline;
        }
        .coupon-discount {
            color: var(--theme-color);
            font-weight: 700;
        }

        /* Floating cart button (opens the cart side panel) */
        .cart-fab {
            position: fixed;
            right: 24px;
            top: 50%;
            margin-top: -30px; /* half the height: vertically centred, transform stays free for the animations */
            z-index: 9998;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 0;
            color: #fff;
            font-size: 22px;
            background-image: linear-gradient(135deg,
                color-mix(in srgb, var(--theme-color) 60%, #000),
                var(--theme-color),
                color-mix(in srgb, var(--theme-color) 65%, #ff4fa3));
            box-shadow: 0 8px 22px rgba(0, 0, 0, .3);
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .cart-fab:hover,
        .cart-fab:focus-visible {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, .35);
        }
        .cart-fab:focus-visible {
            outline: 3px solid #ffd27a;
            outline-offset: 3px;
        }
        .cart-fab__count {
            position: absolute;
            top: -6px;
            right: -6px;
            min-width: 24px;
            height: 24px;
            padding: 0 6px;
            border-radius: 12px;
            border: 2px solid #fff;
            font-size: 12px;
            font-weight: 700;
            line-height: 20px;
            color: color-mix(in srgb, var(--theme-color) 55%, #000);
            background-image: linear-gradient(135deg, #ffd27a, #f2a74b);
        }
        .cart-fab.is-bumping {
            animation: cart-fab-bump .6s ease;
        }
        @keyframes cart-fab-bump {
            0%, 100% { transform: scale(1); }
            30% { transform: scale(1.18); }
            60% { transform: scale(.94); }
        }
        @media (max-width: 575px) {
            .cart-fab {
                right: 16px;
                margin-top: -27px;
                width: 54px;
                height: 54px;
                font-size: 20px;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .cart-fab,
            .cart-fab.is-bumping {
                transition: none;
                animation: none;
            }
        }

        /* Product tags (promo / out of stock), same gold & purple accents as the promo bars */
        .th-product .product-tag {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 15px;
            font-weight: 700;
            line-height: 1;
            letter-spacing: .02em;
            box-shadow: 0 6px 16px rgba(0, 0, 0, .18);
            pointer-events: none;
        }
        .th-product .product-tag i {
            font-size: .85em;
        }
        .th-product .product-tag--promo {
            color: color-mix(in srgb, var(--theme-color) 55%, #000);
            background-image: linear-gradient(135deg, #ffd27a, #f2a74b);
            border: 2px solid #fff;
        }
        .th-product .product-tag--soldout {
            color: #fff;
            background-color: rgba(13, 13, 13, .82);
            border: 2px solid color-mix(in srgb, var(--theme-color) 70%, #fff);
            font-size: 13px;
            text-transform: uppercase;
        }
        .th-product.is-sold-out .product-img img {
            filter: grayscale(.85);
            opacity: .7;
        }
        @media (max-width: 575px) {
            .th-product .product-tag {
                top: 8px;
                left: 8px;
                padding: 5px 10px;
                font-size: 13px;
            }
            .th-product .product-tag--soldout {
                font-size: 11px;
            }
        }
        .th-product .product-old-price {
            color: var(--body-color);
            font-size: .85em;
            font-weight: 400;
            margin-right: 4px;
        }
        @media (max-width: 575px) {
            .th-product.product-compact .product-grid_wrapper {
                padding: 10px;
            }
            .th-product.product-compact .box-title,
            .th-product.product-compact .price {
                font-size: 14px;
            }
        }

        /* Cart side panel */
        .shopping-cart .sidemenu-content {
            width: 450px;
            max-width: 100%;
            overflow-y: auto;
        }
        @media (max-width: 575px) {
            .shopping-cart .sidemenu-content {
                width: 100%;
                padding: 70px 16px 24px;
            }
            .shopping-cart .closeButton {
                width: 40px;
                height: 40px;
                line-height: 36px;
                font-size: 20px;
                top: 15px;
                right: 15px;
            }
            .shopping-cart .widget_title {
                font-size: 22px;
                margin-bottom: 20px;
            }
            .shopping-cart .mini_cart_item {
                padding: 16px 32px 16px 68px;
            }
            .shopping-cart .cart_list img {
                width: 56px;
                height: 56px;
                top: 14px;
            }
            .shopping-cart .cart_list a:not(.remove) {
                font-size: 16px;
                line-height: 1.3;
            }
            .shopping-cart .cart_list a.remove {
                left: auto;
                right: 4px;
            }
            .shopping-cart .total {
                font-size: 16px;
            }
            .shopping-cart .buttons .th-btn {
                display: block;
                width: 100%;
                margin-right: 0;
                text-align: center;
            }
        }
    </style>

</head>

<body>


    <!--[if lte IE 9]>
    	<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
  <![endif]-->



    <!--********************************
   		Code Start From Here 
	******************************** -->

<!--==============================
     Preloader
==============================-->
<div class="preloader ">
    {{-- <button class="th-btn style3 preloaderCls">Cancel Preloader </button> --}}
    <div class="preloader-inner">
        <img src="{{ asset('assets/img/logo-rect-white.png') }}" alt="La Dona">
        <span class="loader"></span>
    </div>
</div>
@include('partials.header')

    {{ $slot }}

@include('partials.footer')

 <!--==============================
    All Js File
============================== -->
    <!-- Jquery -->
    <script src="{{ asset('assets/js/vendor/jquery-3.7.1.min.js') }}"></script>
    <!-- Slick Slider -->
    <script src="{{ asset('assets/js/slick.min.js') }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <!-- Magnific Popup -->
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!-- Range Slider -->
    <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
    <!-- imagesloaded  -->
    <script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
    <!-- Isotope Filter -->
    <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
    <!-- flipster Filter -->
    <script src="{{ asset('assets/js/jquery.flipster.min.js') }}"></script>
    <!-- odometer -->
    <script src="{{ asset('assets/js/odometer.js') }}"></script>
    <!-- appear -->
    <script src="{{ asset('assets/js/appear-2.js') }}"></script>
    <!-- Nice Select -->
    <script src="{{ asset('assets/js/nice-select.min.js') }}"></script>
    <!-- datetimepicker -->
    <script src="{{ asset('assets/js/jquery.datetimepicker.min.js') }}"></script>

    <!-- tilt -->
    <script src="{{ asset('assets/js/tilt.min.js') }}"></script>
    <!-- wow -->
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <!-- Main Js File -->
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>

</body>

</html>