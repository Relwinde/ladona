<!--==============================
Mobile Menu
============================== -->
<div class="th-menu-wrapper">
    <div class="th-menu-area">
        <div class="mobile-logo">
            <a href="/"><img src="{{ asset('assets/img/logo-rect-white.png') }}" alt="LA DONA"></a>
            <div class="close-menu">
                <button class="th-menu-toggle"><i class="fal fa-times"></i></button>
            </div>
        </div>
        <div class="th-mobile-menu">
            <ul>
                <li><a href="/">Acceuil</a></li>
                <li><a href="#about-sec">A propos de nous</a></li>
                <li><a href="#service-sec">Notre gamme de services</a></li>
                <li><a href="#contact-sec">Contactez-nous</a></li>
                @guest
                    <li><a href="{{ route('auth.login.view') }}">Connectez-vous</a></li>
                @endguest
            </ul>
        </div>
    </div>
</div>
