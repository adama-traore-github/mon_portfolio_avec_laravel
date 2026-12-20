@props([
    'id' => null,
    'title',
    'tech',
    'desc',
    'link' => '#',
    'category' => 'web',
    'categoryName' => 'Application',
    'statusBadge' => 'repo',
    'statusLabel' => 'Code Source',
    'icon' => 'fa-laptop-code',
    'mobileLink' => null,
    'deploy' => null,
    'color' => 'blue',
    'showGithub' => true,
    'isFeatured' => false,
])

@php
    $colorClasses = [
        'blue' => [
            'badge' => 'text-blue-400 bg-blue-500/20 border-blue-500/30',
            'gradient' => 'from-blue-600/30 via-slate-800 to-slate-900',
            'icon' => 'text-blue-400',
        ],
        'green' => [
            'badge' => 'text-green-400 bg-green-500/20 border-green-500/30',
            'gradient' => 'from-green-600/30 via-slate-800 to-slate-900',
            'icon' => 'text-green-400',
        ],
        'orange' => [
            'badge' => 'text-orange-400 bg-orange-500/20 border-orange-500/30',
            'gradient' => 'from-orange-600/30 via-slate-800 to-slate-900',
            'icon' => 'text-orange-400',
        ],
        'yellow' => [
            'badge' => 'text-yellow-400 bg-yellow-500/20 border-yellow-500/30',
            'gradient' => 'from-yellow-600/30 via-slate-800 to-slate-900',
            'icon' => 'text-yellow-400',
        ],
        'red' => [
            'badge' => 'text-red-400 bg-red-500/20 border-red-500/30',
            'gradient' => 'from-red-600/30 via-slate-800 to-slate-900',
            'icon' => 'text-red-400',
        ],
        'cyan' => [
            'badge' => 'text-cyan-400 bg-cyan-500/20 border-cyan-500/30',
            'gradient' => 'from-cyan-600/30 via-slate-800 to-slate-900',
            'icon' => 'text-cyan-400',
        ],
        'purple' => [
            'badge' => 'text-purple-400 bg-purple-500/20 border-purple-500/30',
            'gradient' => 'from-purple-600/30 via-slate-800 to-slate-900',
            'icon' => 'text-purple-400',
        ],
        'emerald' => [
            'badge' => 'text-emerald-400 bg-emerald-500/20 border-emerald-500/30',
            'gradient' => 'from-emerald-600/30 via-slate-800 to-slate-900',
            'icon' => 'text-emerald-400',
        ],
        'indigo' => [
            'badge' => 'text-indigo-400 bg-indigo-500/20 border-indigo-500/30',
            'gradient' => 'from-indigo-600/30 via-slate-800 to-slate-900',
            'icon' => 'text-indigo-400',
        ],
    ];
    $theme = $colorClasses[$color] ?? $colorClasses['cyan'];
@endphp

<article data-category="{{ $category }}" class="project-card group relative h-full w-full bg-slate-800 rounded-2xl overflow-hidden border border-slate-700 hover:border-cyan-500 transition-all duration-300 hover:shadow-2xl hover:shadow-cyan-500/20 flex flex-col transform hover:-translate-y-2 z-10">
    <!-- En-tête de carte -->
    <div class="h-44 w-full bg-gradient-to-br {{ $theme['gradient'] }} p-6 flex flex-col justify-between relative overflow-hidden">
        <!-- Badges catégorie & statut -->
        <div class="flex items-center justify-between gap-2 z-10">
            <span class="text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full bg-slate-900/80 text-slate-300 border border-slate-700/50 backdrop-blur-sm">
                <i class="fa-solid {{ $icon }} mr-1.5 {{ $theme['icon'] }}" aria-hidden="true"></i>{{ $categoryName }}
            </span>

            @if($statusBadge === 'live')
                <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full bg-green-500/20 text-green-400 border border-green-500/30 backdrop-blur-sm shadow-sm">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                    {{ $statusLabel }}
                </span>
            @elseif($statusBadge === 'mobile')
                <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full bg-purple-500/20 text-purple-300 border border-purple-500/30 backdrop-blur-sm">
                    <i class="fa-solid fa-mobile-screen" aria-hidden="true"></i> {{ $statusLabel }}
                </span>
            @elseif($statusBadge === 'npm')
                <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full bg-red-500/20 text-red-400 border border-red-500/30 backdrop-blur-sm">
                    <i class="fa-brands fa-npm text-sm" aria-hidden="true"></i> {{ $statusLabel }}
                </span>
            @elseif($statusBadge === 'private')
                <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full bg-amber-500/10 text-amber-400 border border-amber-500/20 backdrop-blur-sm">
                    <i class="fa-solid fa-lock text-amber-400 text-xs" aria-hidden="true"></i> {{ $statusLabel }}
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 backdrop-blur-sm">
                    <i class="fa-brands fa-github" aria-hidden="true"></i> {{ $statusLabel }}
                </span>
            @endif
        </div>

        <!-- Titre & Stack -->
        <div class="z-10 flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-slate-900/90 border border-slate-700/60 flex items-center justify-center text-2xl {{ $theme['icon'] }} shadow-md group-hover:scale-110 transition-transform shrink-0">
                <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
            </div>
            <div class="min-w-0">
                <h3 class="text-xl font-extrabold text-white group-hover:text-cyan-400 transition-colors line-clamp-1">
                    @if($id)
                        <a href="{{ route('projects.show', ['id' => $id]) }}" class="hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded">
                            {{ $title }}
                        </a>
                    @else
                        {{ $title }}
                    @endif
                </h3>
                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full border {{ $theme['badge'] }} inline-block truncate max-w-full">
                    {{ $tech }}
                </span>
            </div>
        </div>

        <i class="fa-solid {{ $icon }} absolute -right-4 -bottom-6 text-8xl text-white/5 pointer-events-none group-hover:scale-125 transition-transform duration-500" aria-hidden="true"></i>
    </div>

    <!-- Description & Actions -->
    <div class="p-6 flex-1 flex flex-col justify-between">
        <p class="text-slate-300 mb-6 text-sm leading-relaxed line-clamp-3 min-h-[4.3rem]">
            {{ $desc }}
        </p>

        <div class="pt-4 border-t border-slate-700/60 flex flex-wrap items-center justify-between gap-2 mt-auto">
            @if($deploy && $deploy !== 'soon')
                @if(str_contains($deploy, 'npmjs.com'))
                    <a href="{{ $deploy }}" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 bg-red-600 hover:bg-red-500 text-white font-bold rounded-lg transition-all text-xs inline-flex items-center gap-1.5 shadow-lg shadow-red-600/20 hover:-translate-y-0.5">
                        <i class="fa-brands fa-npm text-sm" aria-hidden="true"></i>
                        <span>{{ __('Package npm') }}</span>
                    </a>
                @else
                    <a href="{{ $deploy }}" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold rounded-lg transition-all text-xs inline-flex items-center gap-1.5 shadow-lg shadow-cyan-500/20 hover:-translate-y-0.5">
                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        <span>{{ __('Visit site') }}</span>
                    </a>
                @endif
            @elseif($deploy === 'soon')
                <span class="px-3 py-2 bg-slate-900/90 text-amber-400 border border-amber-500/30 rounded-lg text-xs inline-flex items-center gap-1.5 shadow-sm font-semibold">
                    <i class="fa-solid fa-clock text-amber-400 text-xs" aria-hidden="true"></i>
                    <span>{{ __('Coming soon') }}</span>
                </span>
            @endif

            @if($mobileLink)
                <a href="{{ $mobileLink }}" target="_blank" rel="noopener noreferrer" class="px-3.5 py-2 bg-purple-600 hover:bg-purple-500 text-white font-bold rounded-lg transition-all text-xs inline-flex items-center gap-1.5 shadow-lg shadow-purple-600/20 hover:-translate-y-0.5">
                    <i class="fa-brands fa-google-play" aria-hidden="true"></i>
                    <span>{{ __('Play Store') }}</span>
                </a>
            @endif

            <div class="flex items-center gap-2 ml-auto">
                @if($id)
                    <a href="{{ route('projects.show', ['id' => $id]) }}" class="px-3 py-2 bg-slate-900/90 hover:bg-slate-700 text-cyan-400 hover:text-white border border-slate-700 rounded-lg transition-colors text-xs inline-flex items-center gap-1.5 font-semibold">
                        <i class="fa-solid fa-circle-info text-xs" aria-hidden="true"></i>
                        <span>{{ __('Case study') }}</span>
                    </a>
                @endif

                @if($showGithub && $link && $link !== '#')
                    <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="px-3 py-2 bg-slate-900 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700 rounded-lg transition-colors text-xs inline-flex items-center gap-1.5">
                        <i class="fa-brands fa-github text-sm" aria-hidden="true"></i>
                        <span>{{ __('Code') }}</span>
                    </a>
                @else
                    <span class="px-3 py-1.5 bg-slate-900/80 text-slate-400 border border-slate-700/60 rounded-lg text-xs inline-flex items-center gap-1.5 cursor-help shadow-inner" title="{{ __('Private repository tooltip') }}">
                        <i class="fa-solid fa-lock text-amber-400 text-xs" aria-hidden="true"></i>
                        <span>{{ __('Repo Privé') }}</span>
                    </span>
                @endif
            </div>
        </div>
    </div>
</article>
