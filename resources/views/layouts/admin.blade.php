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

    @yield('meta')
</head>

<body>
    <div id="page-container"
        class="sidebar-o sidebar-dark enable-page-overlay side-scroll page-header-fixed main-content-narrow">
        @include('partials.admin.sidebar')
        @include('partials.admin.header')

        <main id="main-container">
            <div class="content content-full">
                @yield('conent')
            </div>
        </main>
    </div>

	<script src="{{ asset('assets/admin/js/oneui.core.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/oneui.app.min.js') }}"></script>
	@yield('scripts')
</body>

</html>
