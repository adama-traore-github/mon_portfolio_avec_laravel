@php
    $ownerData = $owner ?? config('portfolio.owner', []);
@endphp

<section id="about" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 min-h-screen flex flex-col justify-center scroll-mt-20">
    <!-- En-tête -->
    <div class="text-center mb-12">
        <span class="text-xs font-extrabold uppercase tracking-widest text-cyan-400 block mb-2">{{ __('Journey & Vision') }}</span>
        <h2 class="text-4xl md:text-5xl font-extrabold text-white">
            {!! __('About Me Section') !!}
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
        <!-- Carte profil technique -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="relative w-full max-w-sm group">
                <div class="absolute inset-0 bg-gradient-to-tr from-cyan-500/20 via-blue-600/20 to-purple-600/20 rounded-3xl blur-2xl opacity-60 group-hover:opacity-90 transition-opacity"></div>

                <div class="relative z-10 bg-slate-900/90 border border-slate-700/80 rounded-3xl p-6 sm:p-7 backdrop-blur-xl shadow-2xl space-y-6 hover:border-cyan-500/50 transition-colors">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center text-cyan-400 text-xl font-bold">
                                <i class="fa-solid fa-terminal" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-extrabold text-base">{{ $ownerData['name'] ?? 'Adama Traoré' }}</h4>
                                <span class="text-xs text-cyan-400 font-semibold block">{{ __('Full-Stack Engineer') }}</span>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-[10px] font-extrabold uppercase tracking-wider">
                            {{ __('Certified') }}
                        </span>
                    </div>

                    <div class="space-y-3.5 text-xs">
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-800/50 border border-slate-800/80 gap-2">
                            <span class="text-slate-400 font-medium flex items-center gap-2">
                                <i class="fa-solid fa-graduation-cap text-cyan-400" aria-hidden="true"></i> {{ __('Degree') }}
                            </span>
                            <span class="text-white font-bold text-right">{{ __($ownerData['degree_key'] ?? 'owner_degree') }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-800/50 border border-slate-800/80 gap-2">
                            <span class="text-slate-400 font-medium flex items-center gap-2">
                                <i class="fa-solid fa-briefcase text-cyan-400" aria-hidden="true"></i> {{ __('Positions') }}
                            </span>
                            <span class="text-white font-bold text-right">{{ $ownerData['positions_summary'] ?? 'Safrimat (CDD) · ETP4A' }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-800/50 border border-slate-800/80 gap-2">
                            <span class="text-slate-400 font-medium flex items-center gap-2">
                                <i class="fa-solid fa-layer-group text-cyan-400" aria-hidden="true"></i> {{ __('Domain') }}
                            </span>
                            <span class="text-white font-bold text-right">{{ __('Web, Mobile & APIs') }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-800/50 border border-slate-800/80 gap-2">
                            <span class="text-slate-400 font-medium flex items-center gap-2">
                                <i class="fa-solid fa-shield-halved text-cyan-400" aria-hidden="true"></i> {{ __('Specialty') }}
                            </span>
                            <span class="text-white font-bold text-right">{{ __('Architecture & Security') }}</span>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-800">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block mb-2.5">{{ __('Core Stack') }}</span>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700/80 text-slate-300 text-xs font-bold flex items-center gap-1.5">
                                <i class="fa-brands fa-laravel text-red-400" aria-hidden="true"></i> Laravel
                            </span>
                            <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700/80 text-slate-300 text-xs font-bold flex items-center gap-1.5">
                                <i class="fa-solid fa-mobile-screen text-cyan-400" aria-hidden="true"></i> Flutter
                            </span>
                            <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700/80 text-slate-300 text-xs font-bold flex items-center gap-1.5">
                                <i class="fa-brands fa-node-js text-green-400" aria-hidden="true"></i> Node.js
                            </span>
                            <span class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700/80 text-slate-300 text-xs font-bold flex items-center gap-1.5">
                                <i class="fa-solid fa-database text-emerald-400" aria-hidden="true"></i> Postgres
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Présentation & Piliers -->
        <div class="lg:col-span-7 space-y-8">
            <div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-white">{{ $ownerData['name'] ?? 'Adama Traoré' }}</h3>
                <p class="text-base font-semibold text-cyan-400 mt-1">{{ __('Software Design Engineer · Full-Stack Developer') }}</p>
            </div>

            <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
                {!! __('About Intro') !!}
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2">
                <div class="bg-slate-800/60 border border-slate-700/80 rounded-2xl p-5 hover:border-cyan-500/60 transition-all group backdrop-blur-md flex flex-col justify-between space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center text-lg border border-cyan-500/20 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white mb-1.5 group-hover:text-cyan-400 transition-colors">{{ __('Architecture & Security by Design') }}</h4>
                        <p class="text-slate-300 text-xs leading-relaxed">{{ __('Pillar Security Desc') }}</p>
                    </div>
                </div>

                <div class="bg-slate-800/60 border border-slate-700/80 rounded-2xl p-5 hover:border-cyan-500/60 transition-all group backdrop-blur-md flex flex-col justify-between space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-lg border border-purple-500/20 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white mb-1.5 group-hover:text-purple-400 transition-colors">{{ __('Web & Mobile Multi-platform') }}</h4>
                        <p class="text-slate-300 text-xs leading-relaxed">{{ __('Pillar Mobile Desc') }}</p>
                    </div>
                </div>

                <div class="bg-slate-800/60 border border-slate-700/80 rounded-2xl p-5 hover:border-cyan-500/60 transition-all group backdrop-blur-md flex flex-col justify-between space-y-3">
                    <div class="w-10 h-10 rounded-xl bg-green-500/10 text-green-400 flex items-center justify-center text-lg border border-green-500/20 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-gears" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white mb-1.5 group-hover:text-green-400 transition-colors">{{ __('DevOps & Quality Assurance') }}</h4>
                        <p class="text-slate-300 text-xs leading-relaxed">{{ __('Pillar DevOps Desc') }}</p>
                    </div>
                </div>
            </div>

            <div class="pt-2 flex flex-wrap items-center gap-4">
                <a href="#contact" class="px-7 py-3.5 bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold rounded-xl transition-all text-sm inline-flex items-center gap-2 shadow-lg shadow-cyan-500/25 hover:-translate-y-0.5">
                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                    <span>{{ __('Contact me') }}</span>
                </a>
                <a href="{{ $ownerData['github'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="px-7 py-3.5 bg-slate-800 hover:bg-slate-700 text-white font-semibold border border-slate-700 hover:border-slate-500 rounded-xl transition-all text-sm inline-flex items-center gap-2 hover:-translate-y-0.5">
                    <i class="fa-brands fa-github text-lg" aria-hidden="true"></i>
                    <span>{{ __('GitHub Profile') }}</span>
                </a>
            </div>
        </div>
    </div>
</section>
