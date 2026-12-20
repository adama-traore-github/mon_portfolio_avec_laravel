<section id="projects" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 min-h-screen flex flex-col justify-center scroll-mt-20">
    <!-- En-tête de section -->
    <div class="text-center mb-12">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">
            {!! __('My Achievements') !!}
        </h2>
        <p class="text-slate-400 max-w-2xl mx-auto text-base">
            {{ __('Projects Subtitle') }}
        </p>
    </div>

    <!-- Filtres par catégorie -->
    <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 mb-12" id="project-filters" role="group" aria-label="{{ __('Projects') }}">
        <button type="button" data-filter="all" aria-pressed="true" class="filter-btn active px-5 py-2.5 rounded-full font-semibold text-sm transition-all shadow-md bg-cyan-500 text-slate-950 shadow-cyan-500/20">
            <i class="fa-solid fa-layer-group mr-1.5" aria-hidden="true"></i> {{ __('All') }}
            <span class="project-count-badge ml-1 text-xs px-2 py-0.5 rounded-full font-bold transition-all">{{ count($projects) }}</span>
        </button>

        <button type="button" data-filter="web" aria-pressed="false" class="filter-btn px-5 py-2.5 rounded-full font-semibold text-sm transition-all bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700">
            <i class="fa-solid fa-globe mr-1.5 text-cyan-400" aria-hidden="true"></i> {{ __('Web & SaaS') }}
        </button>

        <button type="button" data-filter="mobile" aria-pressed="false" class="filter-btn px-5 py-2.5 rounded-full font-semibold text-sm transition-all bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700">
            <i class="fa-solid fa-mobile-screen-button mr-1.5 text-purple-400" aria-hidden="true"></i> {{ __('Mobile') }}
        </button>

        <button type="button" data-filter="backend" aria-pressed="false" class="filter-btn px-5 py-2.5 rounded-full font-semibold text-sm transition-all bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white border border-slate-700">
            <i class="fa-solid fa-server mr-1.5 text-green-400" aria-hidden="true"></i> {{ __('APIs & Backend') }}
        </button>
    </div>

    <!-- Grille des projets -->
    <div class="relative overflow-hidden" id="projects-container">
        <div class="grid auto-rows-fr items-stretch grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 transition-all duration-500 ease-out" id="projects-grid">
            @foreach($projects as $project)
                <x-project-card
                    :id="$project['id']"
                    :title="__($project['title'])"
                    :tech="$project['tech']"
                    :color="$project['color']"
                    :category="$project['category']"
                    :categoryName="__($project['category_name'])"
                    :statusBadge="$project['status_badge']"
                    :statusLabel="__($project['status_label'])"
                    :icon="$project['icon']"
                    :desc="__($project['summary_key'] ?? $project['desc_key'])"
                    :link="$project['link']"
                    :deploy="$project['deploy'] ?? null"
                    :mobileLink="$project['mobile_link'] ?? null"
                    :showGithub="$project['show_github'] ?? true"
                    :isFeatured="$project['is_featured'] ?? false"
                />
            @endforeach
        </div>
    </div>

    <!-- Contrôles de pagination -->
    <div
        class="mt-10 flex items-center justify-center gap-3"
        id="projects-controls"
        data-prev-label="{{ __('Previous') }}"
        data-next-label="{{ __('Next') }}"
    ></div>
</section>
