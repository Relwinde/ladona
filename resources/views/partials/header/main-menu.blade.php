@use('Illuminate\Support\Facades\Request')

<div class="sticky-wrapper">
    <!-- Main Menu Area -->
    <div class="menu-area">
        <div class="container th-container">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto">
                    <div class="header-logo">
                        <a href="/">
                            <img src="{{ asset('assets/img/logo-rect.png') }}" alt="LA DONA">
                        </a>
                    </div>
                </div>
                <div class="col-auto me-xl-auto">
                    <nav class="main-menu d-none d-xl-inline-block">
                        <ul>
                            <li><a href="/">Acceuil</a></li>
                            <li><a href="#about-sec">A propos de nous</a></li>
                            <li><a href="#service-sec">Notre gamme de services</a></li>
                            <li><a href="#contact-sec">Contactez-nous</a></li>
                            @guest
                                <li><a href="{{ route('auth.login.view') }}">Connectez-vous</a></li>
                            @endguest
                        </ul>
                    </nav>
                </div>
                <div class="col-auto">
                    <div class="header-button">
                        @auth
                            <div class="dropdown">
                                <button class="icon-btn dropdown-toggle"
                                    style="display: flex; align-items: center; padding: 0 8px; width: fit-content; color: white; border-radius: 24px;"
                                    type="button" id="user-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i style="font-size: 24px; margin-right: 6px;" class="far fa-user-circle"></i>
                                </button>

                                <ul class="dropdown-menu" aria-labelledby="user-dropdown">
                                    @if (!auth()->user()->hasRole('Client'))
                                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Ouvrir le tableau de bord</a></li>
                                    @else
                                        <li><a class="dropdown-item" href="{{ route('profile.view') }}">Consulter mon profil</a></li>
                                    @endif

                                    <form action="{{ route('auth.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Me deconnecter</button>
                                    </form>
                                </ul>
                            </div>
                        @endauth
                        
                        @if (Request::routeIs('shop'))
                            @livewire('elements.shoping-cart-icon')
                        @endif

                        @unless (request()->is('shop'))
                            <a href="/shop" class="th-btn style3"><i class="fa-light fa-cart-shopping"></i> Visitez notre
                                store<i class="fa-regular fa-arrow-right ms-2"></i></a>
                        @endunless
                        <button class="th-menu-toggle d-inline-block d-xl-none"><i class="far fa-bars"></i></button>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="logo-bg"></div>
</div>
