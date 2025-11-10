<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CineHub')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen bg-gray-900 text-gray-100">

{{-- Header --}}
<x-header />

{{-- Navigation --}}
<x-navigation />

{{-- Contenu principal --}}
<main class="flex-grow">
    @yield('content')
</main>

{{-- Footer sticky en bas --}}
<x-footer />
</body>
</html>
