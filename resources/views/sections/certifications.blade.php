@php
    $certThemes = [
        'cyan' => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20',
        'blue' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
        'purple' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
        'orange' => 'bg-orange-500/10 text-orange-400 border-orange-500/20',
        'red' => 'bg-red-500/10 text-red-400 border-red-500/20',
        'emerald' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
    ];
    $certList = $certifications ?? config('portfolio.certifications', []);
@endphp

<section id="certifications" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 scroll-mt-20">
    <div class="text-center mb-10">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">
            {{ __('Certifications & Training') }}
        </h2>
        <p class="text-slate-400 max-w-2xl mx-auto text-xs sm:text-sm">
            {{ __('Additional validation of my technical skills.') }}
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($certList as $cert)
            @php
                $badgeTheme = $certThemes[$cert['color'] ?? 'cyan'] ?? $certThemes['cyan'];
            @endphp
            <a href="{{ $cert['url'] }}" target="_blank" rel="noopener noreferrer"
               class="group bg-slate-900/80 rounded-xl p-4 border border-slate-800 hover:border-cyan-500/60 transition-all duration-300 flex items-center justify-between shadow-md">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg {{ $badgeTheme }} flex items-center justify-center text-base border group-hover:scale-105 transition-transform">
                        <i class="{{ ($cert['brand'] ?? false) ? 'fa-brands' : 'fa-solid' }} {{ $cert['icon'] }}" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white group-hover:text-cyan-400 transition-colors">{{ $cert['title'] }}</h3>
                        <span class="text-xs text-slate-400">{{ $cert['issuer'] }} • {{ $cert['year'] }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-arrow-up-right-from-square text-xs text-slate-500 group-hover:text-cyan-400 transition-colors" aria-hidden="true"></i>
            </a>
        @endforeach
    </div>
</section>
