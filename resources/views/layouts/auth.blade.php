<!doctype html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kirish — tm_guvohnoma</title>

    <link href="{{ asset('assets/tabler/css/tabler.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/tabler/css/tabler-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app-custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="page page-center">
    <div class="container container-tight py-4">
        <div class="text-center mb-4">
            <span class="navbar-brand navbar-brand-autodark fs-4 fw-bold text-primary">&ldquo;TRAKTORCHI-MASHINIST TALABI&rdquo; MChJ</span>
        </div>

        @yield('content')
    </div>
</div>

<script src="{{ asset('assets/tabler/js/tabler.min.js') }}"></script>
@stack('scripts')
</body>
</html>
