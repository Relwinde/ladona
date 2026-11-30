<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta property="og:url" content="https://ladona-empire28.com/" />
    <meta property="og:type" content="Web Site" />
    <meta property="og:title" content="LA DONA EMPIRE 28" />
    <meta property="og:description"
        content="Experte de la cosmétique, de la perte de poids et de la prise de forme. La qualité GARANTIE !" />
    <meta name="author" content="Relwindé" />
    <meta property="og:image" content="https://ladona-empire28.com/{{ asset('assets/img/icon.jpg') }}" />
    <meta name="googlebot" content="notranslate">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('assets/img/icon.jpg') }}">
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
    <link rel="manifest" href="assets/img/favicons/manifest.json">
    <meta name="theme-color" content="#ffffff">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" id="css-main" href="{{ asset('assets/admin/css/oneui.min.css') }}">

    <style>
        
        .sidebar-dark #sidebar .nav-main-item.open >.nav-main-link-submenu,
        .sidebar-dark #sidebar .nav-main-item.open >.nav-main-link-submenu > .nav-main-link-icon {
            color: rgba(255, 255, 255, .5);
        }

        .datatable-container {
            overflow-x: scroll;
        }

        .datatable-search {
            max-width: 100%;
            margin-bottom: .5rem;
        }

        @media(min-width: 576px) {
            .datatable-search {
                max-width: 300px;
                margin-bottom: 0px;
            }
        }

        @media(min-width: 1024px) {
            .datatable-container {
                overflow-x: initial;
            }
        }

        
    </style>

    @yield('meta')
    
    @isset($title)
        <title>{{ 'La Dona | ' . $title }}</title>
    @endisset
</head>

<body>
    <div id="page-container"
        class="sidebar-o sidebar-dark enable-page-overlay side-scroll page-header-fixed main-content-narrow">
        @include('partials.admin.sidebar')
        @include('partials.admin.header')

        <main id="main-container">
            @yield('content')
            
            {{-- Livewire slot --}}
            @isset($slot)
                {{ $slot }}
            @endisset
            {{-- End of Livewire slot --}}
        </main>
    </div>

	<script src="{{ asset('assets/admin/js/oneui.core.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/oneui.app.min.js') }}"></script>
	@yield('scripts')
    @stack('scripts')
</body>

</html>
