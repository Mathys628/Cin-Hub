<html>
<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <title>Contact - CineHub</title>
    @vite('resources/css/app.css')
</head>
<body class="flex flex-col min-h-screen bg-gray-100 text-gray-900">

<x-header></x-header>
<x-navigation></x-navigation>

<main class="flex-grow container mx-auto px-6 py-12">
    <section class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-indigo-600 mb-6 text-center">Nous contacter</h1>

        <form action="/submit_contact" method="POST" class="space-y-4">
            {{-- Nom --}}
            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-1">Nom :</label>
                <input type="text" id="name" name="name" required
                       class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-gray-700 font-semibold mb-1">Email :</label>
                <input type="email" id="email" name="email" required
                       class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            {{-- Message --}}
            <div>
                <label for="message" class="block text-gray-700 font-semibold mb-1">Message :</label>
                <textarea id="message" name="message" rows="5" required
                          class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
            </div>

            {{-- Bouton --}}
            <div class="text-center">
                <button type="submit"
                        class="bg-indigo-600 text-white font-semibold px-6 py-2 rounded-lg shadow hover:bg-indigo-500 transition-colors">
                    Envoyer
                </button>
            </div>
        </form>
    </section>
</main>

<x-footer></x-footer>

</body>
</html>
