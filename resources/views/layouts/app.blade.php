<!doctype html>
<html lang="uz" data-bs-navbar-position="vertical">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bosh sahifa') — tm_guvohnoma</title>

    <link href="{{ asset('assets/tabler/css/tabler.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/tabler/css/tabler-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/app-custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
<div class="page">
    @include('layouts.blocks.sidebar')
    @include('layouts.blocks.header')

    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">@yield('page-title', 'Bosh sahifa')</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div>{{ session('success') }}</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Yopish"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        @include('layouts.blocks.footer')
    </div>
</div>

<script src="{{ asset('assets/tabler/js/tabler.min.js') }}"></script>
@stack('scripts')
</body>
</html>
