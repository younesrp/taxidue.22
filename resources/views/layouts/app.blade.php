<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Taxi DUE - Votre taxi à Villerupt et Thionville')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('styles')
</head>
<body>
    @yield('content')
    
    <script src="{{ asset('js/main.js') }}"></script>
    @yield('scripts')
</body>
</html>
