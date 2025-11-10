<html>
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>À propos - CineHub</title>
    @vite('resources/css/app.css')
</head>
<body class="flex flex-col min-h-screen bg-gray-100 text-gray-900">

<x-header></x-header>
<x-navigation></x-navigation>

<main class="flex-grow container mx-auto px-6 py-12">
    <section class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-indigo-600 mb-6 text-center">À propos de nous</h1>
        <p class="text-lg text-gray-700 mb-4">
            CineHub est né de la passion du cinéma et du désir de créer une plateforme simple et élégante
            pour tous les amateurs de films. Notre objectif est de rendre la découverte et le partage de films
            aussi facile et agréable que possible.
        </p>
        <p class="text-lg text-gray-700 mb-4">
            Sur CineHub, vous pouvez explorer différents genres, consulter des avis, créer vos collections
            personnelles et suivre vos films préférés. Nous voulons que chaque visiteur trouve exactement
            ce qu’il cherche et vive une expérience immersive dans l’univers du cinéma.
        </p>
        <p class="text-lg text-gray-700">
            Nous croyons que le cinéma est une expérience universelle qui connecte les gens à travers les histoires,
            et nous faisons tout notre possible pour que CineHub soit un espace convivial et inspirant pour tous.
        </p>
    </section>
</main>

<x-footer></x-footer>

</body>
</html>
