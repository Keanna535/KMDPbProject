<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', config('app.name'))</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body data-requires-auth="{{ isset($sessionUser) ? '1' : '0' }}">
        <div class="kmp-atmosphere">
            <span class="kmp-blob kmp-blob-one"></span>
            <span class="kmp-blob kmp-blob-two"></span>
        </div>

        @include('components.header')

        @if (! request()->routeIs('login', 'login.page', 'login.authenticate', 'password.update.page', 'student.dashboard', 'studentDashboard'))
            @include('components.navigation')
        @endif

        <main class="kmp-main">
            <div class="kmp-container">
                <section class="kmp-page-head">
                    <h1>@yield('page-title', config('app.name'))</h1>
                    @hasSection('page-subtitle')
                        <p>@yield('page-subtitle')</p>
                    @endif
                </section>

                @include('components.alerts')

                @yield('content')
            </div>
        </main>

        @include('components.footer')

        <script>
            window.addEventListener('pageshow', function (event) {
                if (event.persisted && document.body.dataset.requiresAuth === '1') {
                    window.location.reload();
                }
            });
        </script>
    </body>
</html>
