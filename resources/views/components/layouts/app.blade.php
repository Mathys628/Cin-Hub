<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mon Application')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>


<x-header/>


<x-navigation/>

@if ($errors->any())
    <div class="bg-red-600 text-white p-3 rounded-lg mb-6 text-center">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


    {{$slot}}

<x-footer/>
</body>
</html>

