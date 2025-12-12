<nav class="bg-gray-900 text-white shadow-md">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">

        {{-- Menu principal centré --}}
        <ul class="flex space-x-12 text-lg justify-center flex-1">
            <li>
                <a href="{{ route('home') }}" class="relative group py-2 text-white hover:text-indigo-400">
                    Accueil
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="{{ route('presentation') }}" class="relative group py-2 text-white hover:text-indigo-400">
                    À propos
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="{{ route('contact') }}" class="relative group py-2 text-white hover:text-indigo-400">
                    Contact
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="{{ route('films.index') }}" class="relative group py-2 text-white hover:text-indigo-400">
                    Films
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full"></span>
                </a>
            </li>

            {{-- Bouton Users pour admin --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <li>
                        <a href="{{ route('users.index') }}" class="relative group py-2 text-white hover:text-indigo-400">
                            Users
                            <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full"></span>
                        </a>
                    </li>
                @endif
            @endauth
        </ul>

        {{-- Liens connexion / profil à droite --}}
        <div class="flex-1 flex justify-end items-center gap-6">
            @guest
                <a href="{{ route('register') }}" class="relative group py-2 text-white hover:text-indigo-400">
                    Inscription
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full"></span>
                </a>
                <a href="{{ route('login') }}" class="relative group py-2 text-white hover:text-indigo-400">
                    Connexion
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full"></span>
                </a>
            @endguest

            @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 text-white relative group py-2">
                        {{ Auth::user()->name }}
                        <i class="fa-solid fa-caret-down"></i>
                        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full"></span>
                    </button>

                    {{-- Dropdown Profil --}}
                    <div
                        x-show="open"
                        @click.away="open = false"
                        x-transition
                        class="absolute right-0 mt-2 w-48 bg-white text-gray-900 border border-gray-200 rounded-md shadow-lg z-10"
                    >
                        <a href="{{ route('profil.show') }}"
                           class="block px-4 py-2 hover:bg-gray-100">
                            Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>

    </div>
</nav>
