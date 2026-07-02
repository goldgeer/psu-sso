<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->


    <!-- Fonts -->

    <link
    href="{{ str_replace(
        Request::getSchemeAndHttpHost(),
        '',
        asset('plugins/googlefont/font.css')
    ) }}?v={{ filemtime(public_path('plugins/googlefont/font.css')) }}"
    rel="stylesheet">

<link
    href="{{ str_replace(
        Request::getSchemeAndHttpHost(),
        '',
        asset('plugins/mdi/css/materialdesignicons.min.css')
    ) }}?v={{ filemtime(public_path('plugins/mdi/css/materialdesignicons.min.css')) }}"
    rel="stylesheet">

<!-- Styles -->
<link
    href="{{ str_replace(
        Request::getSchemeAndHttpHost(),
        '',
        asset('css/app.css')
    ) }}?v={{ filemtime(public_path('css/app.css')) }}"
    rel="stylesheet">

<link
    href="{{ str_replace(
        Request::getSchemeAndHttpHost(),
        '',
        asset('fonts/vendor/tinymce/skins/lightgray/skin.min.css')
    ) }}?v={{ filemtime(public_path('fonts/vendor/tinymce/skins/lightgray/skin.min.css')) }}"
    rel="stylesheet">
</head>
<body>
    <div id="app">
        <App/>
    </div>
</body>
<script
    src="{{ str_replace(
        Request::getSchemeAndHttpHost(),
        '',
        asset(
            config('app.mode') === 'PROD'
                ? 'js/config-prod.js'
                : 'js/config-dev.js'
        )
    ) }}?v={{
        filemtime(
            public_path(
                config('app.mode') === 'PROD'
                    ? 'js/config-prod.js'
                    : 'js/config-dev.js'
            )
        )
    }}"
    defer>
</script>
<script
    src="{{ str_replace(
        Request::getSchemeAndHttpHost(),
        '',
        asset('js/app.js')
    ) }}?v={{ filemtime(public_path('js/app.js')) }}"
    defer>
</script>
</html>
