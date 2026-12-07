<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | {{ config('app.name', 'Impaxis Capital') }}</title>
    
    <!-- Fonts -->
    <link rel="icon" type="image/x-icon" href="{{ asset('front/assets/images/logo/favicon-impaxis-securities.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,500;1,600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="{{ asset('front/assets/css/bootstrap-5.1.3/css/bootstrap.min.css') }}">
    <link href="{{ asset('/dashboard/assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />

    <link href="{{ asset('/dashboard/assets/fonts/feather/feather.css') }}" rel="stylesheet" />
    <link href="{{ asset('/dashboard/assets/libs/simplebar/dist/simplebar.min.css" rel="stylesheet') }}" />
    <link rel="stylesheet" href="{{ asset('/dashboard/assets/css/theme.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('/dashboard/assets/css/admin.css') }}" />

    @stack('style')
    
</head>
<body class="admin-body">
    <div class="admin-shell">

        @include('layouts.back.partials._sidebar')

        <div class="admin-main">

            @include('layouts.back.partials._topbar')
            
            <main class="admin-content">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('/dashboard/assets/libs/@popperjs/core/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('/dashboard/assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/dashboard/assets/libs/simplebar/dist/simplebar.min.js') }}"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.body.classList.toggle('sidebar-open');
        });
    </script>
</body>

</html>