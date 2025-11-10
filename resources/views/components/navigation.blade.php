<nav class="bg-gray-900 text-white shadow-md">
    <div class="container mx-auto px-6 py-4 flex justify-center">
        {{-- Liens de navigation centrés --}}
        <ul class="flex space-x-12 text-lg">
            <li>
                <a href="{{ route('home') }}"
                   class="relative group py-2 transition-colors
                          {{ request()->routeIs('home') ? 'text-indigo-400' : 'text-white hover:text-indigo-400' }}">
                    Accueil
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full {{ request()->routeIs('home') ? 'w-full' : '' }}"></span>
                </a>
            </li>

            <li>
                <a href="{{ route('presentation') }}"
                   class="relative group py-2 transition-colors
                          {{ request()->routeIs('presentation') ? 'text-indigo-400' : 'text-white hover:text-indigo-400' }}">
                    À propos
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full {{ request()->routeIs('presentation') ? 'w-full' : '' }}"></span>
                </a>
            </li>

            <li>
                <a href="{{ route('contact') }}"
                   class="relative group py-2 transition-colors
                          {{ request()->routeIs('contact') ? 'text-indigo-400' : 'text-white hover:text-indigo-400' }}">
                    Contact
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full {{ request()->routeIs('contact') ? 'w-full' : '' }}"></span>
                </a>
            </li>

            <li>
                <a href="{{ route('film.index') }}"
                   class="relative group py-2 transition-colors
                          {{ request()->routeIs('film.index') ? 'text-indigo-400' : 'text-white hover:text-indigo-400' }}">
                    Films
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-400 transition-all group-hover:w-full {{ request()->routeIs('film.index') ? 'w-full' : '' }}"></span>
                </a>
            </li>
        </ul>
    </div>
</nav>
