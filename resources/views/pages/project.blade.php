@extends('layouts.app')

@section('title', __($project['title']))
@section('meta_description', __($project['desc_key']))

@push('structured_data')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => __('Home'), 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => __('Projects'), 'item' => route('home').'#projects'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => __($project['title']), 'item' => route('projects.show', ['id' => $project['id']])],
            ],
        ],
        [
            '@type' => 'CreativeWork',
            'name' => __($project['title']),
            'description' => __($project['desc_key']),
            'url' => route('projects.show', ['id' => $project['id']]),
            'keywords' => $project['tech'] ?? '',
            'genre' => __($project['category_name']),
            'inLanguage' => app()->getLocale(),
            'author' => [
                '@type' => 'Person',
                'name' => $owner['name'] ?? 'Adama Traoré',
                'url' => route('home'),
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $colorClasses = [
        'blue' => ['badge' => 'text-blue-400 bg-blue-500/20 border-blue-500/30', 'icon' => 'text-blue-400', 'gradient' => 'from-blue-600/20 via-slate-900 to-slate-900'],
        'green' => ['badge' => 'text-green-400 bg-green-500/20 border-green-500/30', 'icon' => 'text-green-400', 'gradient' => 'from-green-600/20 via-slate-900 to-slate-900'],
        'orange' => ['badge' => 'text-orange-400 bg-orange-500/20 border-orange-500/30', 'icon' => 'text-orange-400', 'gradient' => 'from-orange-600/20 via-slate-900 to-slate-900'],
        'red' => ['badge' => 'text-red-400 bg-red-500/20 border-red-500/30', 'icon' => 'text-red-400', 'gradient' => 'from-red-600/20 via-slate-900 to-slate-900'],
        'cyan' => ['badge' => 'text-cyan-400 bg-cyan-500/20 border-cyan-500/30', 'icon' => 'text-cyan-400', 'gradient' => 'from-cyan-600/20 via-slate-900 to-slate-900'],
        'purple' => ['badge' => 'text-purple-400 bg-purple-500/20 border-purple-500/30', 'icon' => 'text-purple-400', 'gradient' => 'from-purple-600/20 via-slate-900 to-slate-900'],
        'emerald' => ['badge' => 'text-emerald-400 bg-emerald-500/20 border-emerald-500/30', 'icon' => 'text-emerald-400', 'gradient' => 'from-emerald-600/20 via-slate-900 to-slate-900'],
        'indigo' => ['badge' => 'text-indigo-400 bg-indigo-500/20 border-indigo-500/30', 'icon' => 'text-indigo-400', 'gradient' => 'from-indigo-600/20 via-slate-900 to-slate-900'],
    ];
    $theme = $colorClasses[$project['color'] ?? 'cyan'] ?? $colorClasses['cyan'];
    $stackItems = array_filter(array_map('trim', explode('/', $project['tech'] ?? '')));
    $deploy = $project['deploy'] ?? null;
    $mobileLink = $project['mobile_link'] ?? null;
    $showGithub = $project['show_github'] ?? true;
    $link = $project['link'] ?? '#';
@endphp

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <a href="{{ route('home') }}#projects" class="inline-flex items-center gap-2 text-sm font-semibold text-cyan-400 hover:text-cyan-300 transition-colors">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <span>{{ __('Back to projects') }}</span>
        </a>
    </div>

    <div class="bg-slate-800/80 border border-slate-700/80 rounded-3xl overflow-hidden shadow-2xl">
        <!-- Bannière projet -->
        <div class="bg-gradient-to-br {{ $theme['gradient'] }} p-8 md:p-10 border-b border-slate-700/80">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <span class="text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full bg-slate-900/80 text-slate-300 border border-slate-700/60">
                    <i class="fa-solid {{ $project['icon'] }} mr-1.5 {{ $theme['icon'] }}" aria-hidden="true"></i>{{ __($project['category_name']) }}
                </span>
                <span class="text-xs font-semibold px-3 py-1 rounded-full border {{ $theme['badge'] }}">
                    {{ __($project['status_label']) }}
                </span>
            </div>

            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-slate-900/90 border border-slate-700/80 flex items-center justify-center text-3xl {{ $theme['icon'] }} shrink-0">
                    <i class="fa-solid {{ $project['icon'] }}" aria-hidden="true"></i>
                </div>
                <div>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-white">{{ __($project['title']) }}</h1>
                    <p class="text-sm text-slate-400 mt-1">{{ $project['tech'] }}</p>
                </div>
            </div>
        </div>

        <!-- Détails -->
        <div class="p-8 md:p-10 space-y-8">
            <div>
                <h2 class="text-xl font-bold text-white mb-3">{{ __('Project overview') }}</h2>
                <p class="text-slate-300 text-base leading-relaxed">
                    {{ __($project['desc_key']) }}
                </p>
            </div>

            @if(!empty($project['context_key']) || !empty($project['role_key']))
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if(!empty($project['context_key']))
                        <div class="bg-slate-900/70 border border-slate-700/70 rounded-2xl p-6">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-cyan-400 mb-3">{{ __('Context & Problem') }}</h3>
                            <p class="text-slate-300 text-sm leading-relaxed">{{ __($project['context_key']) }}</p>
                        </div>
                    @endif

                    @if(!empty($project['role_key']))
                        <div class="bg-slate-900/70 border border-slate-700/70 rounded-2xl p-6">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-cyan-400 mb-3">{{ __('My Contribution') }}</h3>
                            <p class="text-slate-300 text-sm leading-relaxed">{{ __($project['role_key']) }}</p>
                        </div>
                    @endif
                </div>
            @endif

            @if(!empty($project['features']))
                <div class="bg-slate-900/70 border border-slate-700/70 rounded-2xl p-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-cyan-400 mb-4">{{ __('Key Capabilities') }}</h3>
                    <ul class="space-y-3">
                        @foreach($project['features'] as $featureKey)
                            <li class="flex items-start gap-3 text-sm text-slate-300">
                                <i class="fa-solid fa-circle-check text-emerald-400 mt-1 shrink-0" aria-hidden="true"></i>
                                <span>{{ __($featureKey) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!empty($project['architecture_steps']))
                <div class="bg-slate-900/70 border border-slate-700/70 rounded-2xl p-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-cyan-400 mb-4">{{ __('Architecture & Pipeline') }}</h3>
                    <div class="flex flex-wrap items-center gap-3">
                        @foreach($project['architecture_steps'] as $index => $step)
                            <div class="inline-flex items-center gap-2.5 bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2 text-xs font-semibold text-white">
                                <span class="w-5 h-5 rounded-full bg-cyan-500/20 text-cyan-400 border border-cyan-500/30 flex items-center justify-center text-[11px] font-bold">
                                    {{ $index + 1 }}
                                </span>
                                <span>{{ $step }}</span>
                            </div>
                            @if(!$loop->last)
                                <i class="fa-solid fa-arrow-right text-xs text-slate-500" aria-hidden="true"></i>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Captures d'écran du projet (à décommenter lorsque les images WebP seront ajoutées dans public/images/projects/)
            @if(!empty($project['screenshots']))
                <div class="bg-slate-900/70 border border-slate-700/70 rounded-2xl p-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-cyan-400 mb-4">{{ __('Screenshots') }}</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($project['screenshots'] as $shot)
                            <img src="{{ asset($shot) }}" alt="{{ __($project['title']) }}" loading="lazy" class="rounded-xl border border-slate-700 w-full h-auto object-cover">
                        @endforeach
                    </div>
                </div>
            @endif
            --}}

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-slate-900/70 border border-slate-700/70 rounded-2xl p-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-cyan-400 mb-4">{{ __('Technical Stack') }}</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($stackItems as $item)
                            <span class="px-3 py-1.5 rounded-xl bg-slate-800 border border-slate-700 text-xs font-semibold text-slate-200">
                                {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="bg-slate-900/70 border border-slate-700/70 rounded-2xl p-6">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-cyan-400 mb-4">{{ __('Access & Links') }}</h3>
                    <div class="flex flex-wrap gap-3">
                        @if($deploy && $deploy !== 'soon')
                            <a href="{{ $deploy }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold rounded-lg text-xs inline-flex items-center gap-2 transition-all">
                                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                <span>{{ str_contains($deploy, 'npmjs.com') ? __('Package npm') : __('Visit site') }}</span>
                            </a>
                        @elseif($deploy === 'soon')
                            <span class="px-4 py-2 bg-slate-800 text-amber-400 border border-amber-500/30 rounded-lg text-xs font-semibold inline-flex items-center gap-2">
                                <i class="fa-solid fa-clock" aria-hidden="true"></i>
                                <span>{{ __('Coming soon') }}</span>
                            </span>
                        @endif

                        @if($mobileLink)
                            <a href="{{ $mobileLink }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 bg-purple-600 hover:bg-purple-500 text-white font-bold rounded-lg text-xs inline-flex items-center gap-2 transition-all">
                                <i class="fa-brands fa-google-play" aria-hidden="true"></i>
                                <span>{{ __('Play Store') }}</span>
                            </a>
                        @endif

                        @if($showGithub && $link && $link !== '#')
                            <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white border border-slate-700 rounded-lg text-xs inline-flex items-center gap-2 transition-all">
                                <i class="fa-brands fa-github" aria-hidden="true"></i>
                                <span>{{ __('Code') }}</span>
                            </a>
                        @else
                            <span class="px-4 py-2 bg-slate-800 text-slate-300 border border-slate-700 rounded-lg text-xs font-semibold inline-flex items-center gap-2">
                                <i class="fa-solid fa-lock text-amber-400" aria-hidden="true"></i>
                                <span>{{ __('Repo Privé') }}</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($relatedProjects))
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-white mb-6">{{ __('Related projects') }}</h2>
            <div class="grid auto-rows-fr items-stretch grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($relatedProjects as $related)
                    <x-project-card
                        :id="$related['id']"
                        :title="__($related['title'])"
                        :tech="$related['tech']"
                        :color="$related['color']"
                        :category="$related['category']"
                        :categoryName="__($related['category_name'])"
                        :statusBadge="$related['status_badge']"
                        :statusLabel="__($related['status_label'])"
                        :icon="$related['icon']"
                        :desc="__($related['summary_key'] ?? $related['desc_key'])"
                        :link="$related['link']"
                        :deploy="$related['deploy'] ?? null"
                        :mobileLink="$related['mobile_link'] ?? null"
                        :showGithub="$related['show_github'] ?? true"
                        :isFeatured="$related['is_featured'] ?? false"
                    />
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
