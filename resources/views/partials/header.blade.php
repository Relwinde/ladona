@include('partials.header.mobile-menu')

@include('partials.header.side-menu-2')

@include('partials.header.side-menu')

<header class="th-header header-layout2 header-absolute onepage-nav">
    @include('partials.header.top-header')
    @include('partials.header.main-menu')
</header>

{{-- Fixed at the bottom of the screen, see the partial's styles. --}}
@include('partials.header.promo-bar')
