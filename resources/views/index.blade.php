<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
{{--    <meta name="viewport" content="width=device-width, initial-scale=1">--}}
    <meta name="viewport" content="user-scalable=no,initial-scale=1,maximum-scale=1,minimum-scale=1,width=device-width,interactive-widget=resizes-visual,viewport-fit=cover">

    <meta name="app-token" content="{{ max_make_app_token() }}">

    <!-- Obligatorily for MAX-->
    @if(app()->isProduction())
        <meta http-equiv="Content-Security-Policy" content="frame-ancestors 'self' https://trusted-platform.com;">
        <meta http-equiv="X-Frame-Options" content="ALLOW-FROM https://web.max.ru">
    @endif

    <title>{{ config('app.name', '') }}</title>

    <!-- Style -->
    <link href="{{ asset('vendor/violetsun/max/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/violetsun/max/css/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/violetsun/max/css/app.css') }}?{{ rand(1, 999999) }}" rel="stylesheet">
    <script>
        const app_is_production = {{ app()->isProduction() ? 'true' : 'false' }};
    </script>
</head>
<body>
<main>
    <div id="app">
        <div class="vh-100 d-flex justify-content-center align-items-center">
            <h1 class="text-center">Hello <span id="name"></span></h1>
        </div>
    </div>
</main>
</body>

<!-- Obligatorily for MAX-->
<script src="https://st.max.ru/js/max-web-app.js"></script>

<script src="{{ asset('vendor/violetsun/max/js/popper.min.js') }}"></script>
<script src="{{ asset('vendor/violetsun/max/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/violetsun/max/js/jquery-3.7.0.min.js') }}"></script>

<script src="{{ asset('vendor/violetsun/max/js/app.js') }}?{{ rand(1, 999999) }}"></script>
</html>
