<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Application')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 font-sans">

{{-- Header --}}
<x-header />

{{-- Navigation --}}
<x-navigation class="bg-gray-800 text-white" />

{{-- Messages d'erreurs --}}
@if ($errors->any())
    <div class="bg-red-600 text-white p-3 rounded-lg mb-6 text-center">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Message de succès --}}
@if (session('success'))
    <div class="bg-green-600 text-white p-3 rounded-lg mb-6 text-center">
        {{ session('success') }}
    </div>
@endif

{{-- Message d'erreur --}}
@if (session('error'))
    <div class="bg-red-600 text-white p-3 rounded-lg mb-6 text-center">
        {{ session('error') }}
    </div>
@endif

{{-- Contenu principal --}}
<main class="container mx-auto px-4 py-6">
    {{ $slot }}
</main>

{{-- Footer --}}
<x-footer />

</body>
</html>
