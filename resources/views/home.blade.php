<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineHub - Accueil</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex flex-col min-h-screen bg-gray-100 text-gray-900">

{{-- Header et navigation --}}
<x-header />
<x-navigation />

{{-- Contenu principal --}}
<main class="flex-grow container mx-auto px-6 py-20 flex flex-col justify-center items-center text-center">
    <h2 class="text-4xl font-bold text-indigo-600 mb-6">Bienvenue sur CineHub 🎬</h2>
    <p class="text-lg text-gray-700 mb-4 max-w-2xl">
        CineHub est votre plateforme pour découvrir, partager et gérer vos films préférés.
        Explorez des milliers de films, consultez les avis et créez votre collection personnelle.
    </p>
    <p class="text-lg text-gray-700 max-w-2xl">
        Que vous soyez fan de cinéma classique, blockbusters récents ou films indépendants,
        CineHub vous offre une expérience simple et élégante pour naviguer dans l'univers du cinéma.
    </p>
</main>

{{-- Footer --}}
<x-footer />

</body>
</html>
