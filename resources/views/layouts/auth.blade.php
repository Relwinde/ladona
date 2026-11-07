<!DOCTYPE html>
<html lang="fr" style="--theme-color: #a032a3;">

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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@400;500;700&display=swap"
    rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <meta name="theme-color" content="#ffffff">
    <style type="text/css">
        form input {
            margin-bottom: 10px !important;
        }
        .alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .alert button {
            border: none;
            outline: none;
            background: transparent;
        }
    </style>

    @yield('meta')
</head>

<body>
    @include('partials.header')

    <div class="container space-top space-extra-bottom">
        <div class="row">
            <div class="col-12 col-lg-6 mx-auto">
                @yield('content')
            </div>
        </div>
    </div>

    @include('partials.footer')

     <script src="{{ asset('assets/js/vendor/jquery-3.7.1.min.js') }}"></script>
     <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
     <script>
        (function($) {
            $('.alert button').click(function() {
                $('.alert').alert('close')
            })
        })(jQuery)
     </script>
</body>

</html>
