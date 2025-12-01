<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{$title ?? 'Application'}}</title>

    @vite(['resources/css/guest.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="min-h-screen bg-linear-to-b from-lime-600 to-lime-400 antialiased">
<x-partials.header-guest />
@if (session('alert'))
    <div class="mx-auto max-w-8xl px-4 sm:px-6 lg:px-8 py-4">
        <x-partials.alert type="{{session('alert.type')}}" title="{{session('alert.title')}}" dismissible >

            {{ session('alert.message') }}

        </x-partials.alert>
    </div>
@elseif(($errors->any()))
    <div class="mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <x-partials.alert type="error" title="Il y a eu des erreurs lors de la soumission du formulaire." dismissible>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-partials.alert>
    </div>
@endif
<main class="min-h-screen flex justify-center items-center mx-auto">
    {{$slot}}
</main>

@stack('scripts')
</body>
</html>
