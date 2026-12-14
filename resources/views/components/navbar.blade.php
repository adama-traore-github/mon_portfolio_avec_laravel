@php
    $ownerData = $owner ?? config('portfolio.owner', []);
@endphp

<nav class="fixed top-0 w-full z-50 transition-all duration-300 bg-slate-900/80 backdrop-blur-md border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent transform hover:scale-105 transition-transform duration-300">
                    {{ $ownerData['short_name'] ?? 'Adama TRAORE' }}
                </a>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center space-x-8">
                <x-nav-link href="{{ route('home') }}#home" label="{{ __('Home') }}" />
                <x-nav-link href="{{ route('home') }}#projects" label="{{ __('Projects') }}" />
                <x-nav-link href="{{ route('home') }}#skills" label="{{ __('Skills') }}" />
                <x-nav-link href="{{ route('home') }}#experience" label="{{ __('Experience') }}" />
                <x-nav-link href="{{ route('home') }}#about" label="{{ __('About') }}" />
                <x-nav-link href="{{ route('home') }}#contact" label="{{ __('Contact') }}" />

                <!-- Bouton Thème Desktop -->
                <button
                    id="desktop-theme-btn"
                    type="button"
                    data-theme-toggle
                    class="text-gray-300 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded-lg p-1.5 transition-colors"
                    title="{{ __('Toggle theme') }}"
                    aria-label="{{ __('Toggle theme') }}"
                >
                    <i class="fas fa-sun text-xl" aria-hidden="true"></i>
                </button>

                <!-- Sélecteur de langue -->
                <a
                    href="{{ route('lang.switch', app()->getLocale() === 'fr' ? 'en' : 'fr') }}"
                    class="flex items-center space-x-2 text-gray-300 hover:text-white focus-visible:ring-2 focus-visible:ring-cyan-400 rounded-lg p-1.5 transition-colors"
                    title="{{ app()->getLocale() === 'fr' ? 'Switch to English' : 'Passer en Français' }}"
                    aria-label="{{ app()->getLocale() === 'fr' ? 'Switch to English' : 'Passer en Français' }}"
                >
                    <i class="fas fa-globe text-xl" aria-hidden="true"></i>
                    <span class="text-sm font-bold">{{ strtoupper(app()->getLocale()) }}</span>
                </a>
            </div>

            <!-- Bouton Menu Mobile -->
            <div class="md:hidden flex items-center">
                <button
                    id="mobile-menu-btn"
                    type="button"
                    class="text-gray-300 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded-lg p-1.5"
                    aria-label="{{ __('Open navigation menu') }}"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                >
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Panneau Menu Mobile -->
    <div id="mobile-menu" class="hidden md:hidden bg-slate-900 border-b border-white/10">
        <div class="px-2 pt-2 pb-4 space-y-1 sm:px-3 flex flex-col items-center">
            <x-mobile-nav-link href="{{ route('home') }}#home" label="{{ __('Home') }}" />
            <x-mobile-nav-link href="{{ route('home') }}#projects" label="{{ __('Projects') }}" />
            <x-mobile-nav-link href="{{ route('home') }}#skills" label="{{ __('Skills') }}" />
            <x-mobile-nav-link href="{{ route('home') }}#experience" label="{{ __('Experience') }}" />
            <x-mobile-nav-link href="{{ route('home') }}#about" label="{{ __('About') }}" />
            <x-mobile-nav-link href="{{ route('home') }}#contact" label="{{ __('Contact') }}" />

            <!-- Bouton Thème Mobile -->
            <button
                type="button"
                data-theme-toggle
                data-light-label="{{ __('Light Mode') }}"
                data-dark-label="{{ __('Dark Mode') }}"
                class="mt-4 px-4 py-2 rounded-full bg-white/10 text-white hover:bg-white/20 transition-colors flex items-center gap-2"
                aria-label="{{ __('Toggle theme') }}"
            >
                <i id="mobile-theme-icon" class="fas fa-sun" aria-hidden="true"></i>
                <span id="mobile-theme-text">{{ __('Light Mode') }}</span>
            </button>

            <!-- Sélecteur de langue Mobile -->
            <a
                href="{{ route('lang.switch', app()->getLocale() === 'fr' ? 'en' : 'fr') }}"
                class="mt-3 px-4 py-2 rounded-full bg-white/10 text-white hover:bg-white/20 transition-colors flex items-center gap-2"
            >
                <i class="fas fa-globe" aria-hidden="true"></i>
                <span>{{ app()->getLocale() === 'fr' ? 'English' : 'Français' }}</span>
            </a>
        </div>
    </div>
</nav>
