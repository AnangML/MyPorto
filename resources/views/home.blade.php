<x-layouts.app>
    <!-- Hero Section -->
    <x-hero :profile="$profile" />

    <!-- Architectural Metrics Strip (Social Proof Bar) -->
    <section aria-label="Portfolio Metrics" class="border-y border-zinc-200 dark:border-zinc-800 bg-zinc-50/60 dark:bg-zinc-900/30 reveal-on-scroll">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-y lg:divide-y-0 divide-zinc-200 dark:divide-zinc-800">
            <div class="px-5 py-6 sm:px-7 sm:py-7 flex flex-col gap-1">
                <span class="text-[10px] font-mono uppercase tracking-[0.16em] text-blue-600 dark:text-sky-400 font-semibold">01 // Shipped</span>
                <span
                    class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-950 dark:text-zinc-50 font-mono"
                    data-count-target="{{ $projects->count() }}"
                    data-count-pad="2"
                    data-count-suffix="+"
                >
                    {{ str_pad((string) $projects->count(), 2, '0', STR_PAD_LEFT) }}+
                </span>
                <span class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">
                    {{ __('portfolio.metrics.projects_shipped') }}
                </span>
            </div>

            <div class="px-5 py-6 sm:px-7 sm:py-7 flex flex-col gap-1">
                <span class="text-[10px] font-mono uppercase tracking-[0.16em] text-blue-600 dark:text-sky-400 font-semibold">02 // Verified</span>
                <span
                    class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-950 dark:text-zinc-50 font-mono"
                    data-count-target="{{ $trainings->count() }}"
                    data-count-pad="2"
                >
                    {{ str_pad((string) $trainings->count(), 2, '0', STR_PAD_LEFT) }}
                </span>
                <span class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">
                    {{ __('portfolio.metrics.verified_credentials') }}
                </span>
            </div>

            <div class="px-5 py-6 sm:px-7 sm:py-7 flex flex-col gap-1">
                <span class="text-[10px] font-mono uppercase tracking-[0.16em] text-blue-600 dark:text-sky-400 font-semibold">03 // Academic</span>
                <span class="text-2xl sm:text-3xl font-bold tracking-tight text-zinc-950 dark:text-zinc-50 font-mono">
                    <span data-count-target="3.71" data-count-decimals="2">3.71</span><span class="text-sm font-medium text-zinc-400 dark:text-zinc-500"> / 4.00</span>
                </span>
                <span class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">
                    {{ __('portfolio.metrics.gpa_label') }}
                </span>
            </div>

            <div class="px-5 py-6 sm:px-7 sm:py-7 flex flex-col gap-1">
                <span class="text-[10px] font-mono uppercase tracking-[0.16em] text-blue-600 dark:text-sky-400 font-semibold">04 // Focus</span>
                <span class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-950 dark:text-zinc-50 font-mono leading-tight">
                    Laravel · PG
                </span>
                <span class="text-xs text-zinc-500 dark:text-zinc-400 font-medium">
                    {{ __('portfolio.metrics.core_focus') }}
                </span>
            </div>
        </div>
    </section>

    <!-- Horizontal Tech Stack Marquee -->
    @php
        $marqueeItems = [
            'PHP 8.3',
            'LARAVEL 13',
            'POSTGRESQL',
            'MYSQL',
            'RESTFUL API',
            'NEXT.JS 15',
            'TYPESCRIPT',
            'TAILWIND CSS',
            'ALPINE.JS',
            'NGINX & LINUX',
            'CCNA NETWORKING',
            'PHPUNIT',
        ];
    @endphp
    <div class="swiss-marquee border-b border-zinc-200 dark:border-zinc-800 bg-white dark:bg-[#09090B] py-3.5" aria-label="Core Technology Stack">
        <div class="swiss-marquee-track font-mono text-[11px] uppercase tracking-[0.18em] text-zinc-500 dark:text-zinc-400">
            @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                <div class="flex items-center shrink-0" @if($loopCopy === 1) aria-hidden="true" @endif>
                    @foreach($marqueeItems as $item)
                        <span class="px-5 whitespace-nowrap font-medium hover:text-zinc-950 dark:hover:text-white transition-colors">{{ $item }}</span>
                        <span class="w-1 h-1 rounded-full bg-blue-600 dark:bg-sky-400 shrink-0"></span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <!-- About & Engineering Matrix + Background Wrapper -->
    <div id="about" class="scroll-mt-24">
        <!-- Skills & Technology Matrix (Swiss Architectural Bento Grid) -->
        <section class="py-16 sm:py-20 reveal-on-scroll">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div class="max-w-2xl">
                    <span class="text-[11px] font-mono uppercase tracking-[0.16em] text-zinc-500 dark:text-zinc-400 font-semibold"><span class="text-blue-600 dark:text-sky-400">01</span> // Technical Matrix</span>
                    <h2 class="text-2xl sm:text-4xl font-bold tracking-[-0.025em] text-zinc-950 dark:text-zinc-50 mt-1.5">
                        Skills &amp; Engineering Stack
                    </h2>
                    <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 mt-2 leading-relaxed">
                        Teknologi dan spesialisasi arsitektur yang digunakan untuk merancang sistem yang aman, skalabel, dan efisien.
                    </p>
                </div>
                <span class="text-[11px] font-mono text-zinc-400 dark:text-zinc-500 uppercase tracking-widest">
                    Core Capabilities
                </span>
            </div>

            @php
                $bentoConfigs = [
                    'backend' => [
                        'num' => '01 // ARCHITECTURE',
                        'title' => 'Core Backend & Architecture',
                        'desc' => 'High-concurrency services, transactional integrity & robust modular design.',
                        'span' => 'lg:col-span-7',
                        'icon' => 'terminal',
                    ],
                    'database' => [
                        'num' => '02 // DATA ENGINES',
                        'title' => 'Databases & Storage',
                        'desc' => 'ACID guarantees, query indexing optimization & relational schema modeling.',
                        'span' => 'lg:col-span-5',
                        'icon' => 'database',
                    ],
                    'frontend' => [
                        'num' => '03 // INTERFACES',
                        'title' => 'Frontend & Interaction',
                        'desc' => 'Lightweight reactive components, accessible design systems & responsive styling.',
                        'span' => 'lg:col-span-5',
                        'icon' => 'layout',
                    ],
                    'tools' => [
                        'num' => '04 // DEVOPS & CI/CD',
                        'title' => 'DevOps, CI/CD & Tooling',
                        'desc' => 'Automated deployment pipelines, Linux server setups & modern version workflows.',
                        'span' => 'lg:col-span-7',
                        'icon' => 'cloud',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 reveal-stagger-group">
                @foreach($bentoConfigs as $key => $config)
                    <div class="{{ $config['span'] }} stagger-item swiss-spotlight rounded-2xl bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800 p-6 sm:p-7 hover:border-zinc-950 dark:hover:border-zinc-500 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between group">
                        <div>
                            <!-- Card Header -->
                            <div class="flex items-start justify-between gap-4 pb-4 border-b border-zinc-100 dark:border-zinc-800/80">
                                <div>
                                    <span class="text-[10px] font-mono tracking-[0.14em] text-zinc-500 dark:text-zinc-400 font-semibold block mb-1">
                                        {{ $config['num'] }}
                                    </span>
                                    <h3 class="text-base sm:text-lg font-bold text-zinc-950 dark:text-zinc-50 tracking-tight">
                                        {{ $config['title'] }}
                                    </h3>
                                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1 max-w-md leading-relaxed">
                                        {{ $config['desc'] }}
                                    </p>
                                </div>

                                <div class="w-9 h-9 rounded-lg bg-zinc-100 dark:bg-zinc-900 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-800 flex items-center justify-center shrink-0">
                                    @if($config['icon'] === 'terminal')
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    @elseif($config['icon'] === 'database')
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                                        </svg>
                                    @elseif($config['icon'] === 'layout')
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 00-9.78 2.096A4.001 4.001 0 003 15z" />
                                        </svg>
                                    @endif
                                </div>
                            </div>

                            <!-- Skills Chips Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mt-5">
                                @forelse($skills[$key] ?? [] as $skill)
                                    <div class="p-3 rounded-xl bg-zinc-50/70 dark:bg-zinc-900/50 border border-zinc-200/70 dark:border-zinc-800 hover:border-zinc-400 dark:hover:border-zinc-600 transition-colors flex flex-col justify-between">
                                        <div class="flex items-center gap-2">
                                            <span class="w-1.5 h-1.5 bg-zinc-950 dark:bg-zinc-50 shrink-0"></span>
                                            <span class="font-semibold text-xs text-zinc-950 dark:text-zinc-50">
                                                {{ $skill->name }}
                                            </span>
                                        </div>
                                        @if($skill->description)
                                            <span class="text-[11px] text-zinc-500 dark:text-zinc-400 font-mono mt-1.5 line-clamp-2 leading-relaxed" title="{{ $skill->description }}">
                                                {{ $skill->description }}
                                            </span>
                                        @endif
                                    </div>
                                @empty
                                    <div class="col-span-2 text-xs text-zinc-400 py-2">
                                        Stack info coming soon
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Experiences & Education Timeline -->
        <section class="py-16 border-t border-zinc-200 dark:border-zinc-800 reveal-on-scroll">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                <div class="lg:col-span-4">
                    <span class="text-[11px] font-mono uppercase tracking-[0.16em] text-zinc-500 dark:text-zinc-400 font-semibold"><span class="text-blue-600 dark:text-sky-400">02</span> // Background</span>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-[-0.025em] text-zinc-950 dark:text-zinc-50 mt-1.5">
                        Experience &amp; Education
                    </h2>
                    <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 mt-2 leading-relaxed">
                        Latar belakang akademik serta pengalaman rekayasa sistem secara terstruktur.
                    </p>
                </div>

                <div class="lg:col-span-8 space-y-6 reveal-stagger-group">
                    @forelse($experiences as $exp)
                        <div class="relative stagger-item pl-6 sm:pl-8 border-l border-zinc-300 dark:border-zinc-700 group">
                            <!-- Square Architectural Node -->
                            <div class="absolute -left-[5px] top-1.5 w-2.5 h-2.5 bg-white dark:bg-[#09090B] border-2 border-zinc-950 dark:border-zinc-50"></div>
                            
                            <div class="flex flex-wrap items-baseline justify-between gap-2 mb-1">
                                <h3 class="text-base font-bold text-zinc-950 dark:text-zinc-50 tracking-tight">
                                    {{ $exp->position }}
                                </h3>
                                <span class="text-[11px] font-mono px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 font-medium">
                                    {{ $exp->started_at->format('Y') }} — {{ $exp->is_current ? 'Present' : $exp->ended_at?->format('Y') }}
                                </span>
                            </div>

                            <div class="text-xs font-semibold text-zinc-500 dark:text-zinc-400 mb-2 flex items-center gap-1.5 flex-wrap">
                                <span class="text-zinc-800 dark:text-zinc-200">{{ $exp->organization }}</span>
                                <span>&bull;</span>
                                @if($exp->location_type === 'online')
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                @endif
                                <span>{{ $exp->location_display }}</span>
                            </div>

                            @if($exp->description)
                                <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
                                    {{ $exp->description }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <div class="text-xs text-zinc-400">No experiences listed yet.</div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>

    <!-- Featured Projects Showcase (Swiss Architectural Grid) -->
    <section
        id="work"
        class="scroll-mt-24 py-16 sm:py-20 border-t border-zinc-200 dark:border-zinc-800 reveal-on-scroll"
        x-data="{
            activeCategory: 'all',
            hoveredProject: null,
            previewX: 0,
            previewY: 0,
            showPreview(project, event) {
                this.hoveredProject = project;
                this.movePreview(event);
            },
            movePreview(event) {
                const width = 336;
                const height = 280;
                this.previewX = Math.min(Math.max(16, event.clientX + 24), window.innerWidth - width - 16);
                this.previewY = Math.min(Math.max(16, event.clientY + 24), window.innerHeight - height - 16);
            },
            hidePreview() {
                this.hoveredProject = null;
            }
        }"
    >
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
                <span class="text-[11px] font-mono uppercase tracking-[0.16em] text-zinc-500 dark:text-zinc-400 font-semibold"><span class="text-blue-600 dark:text-sky-400">03</span> // Featured Work</span>
                <h2 class="text-2xl sm:text-4xl font-bold tracking-[-0.025em] text-zinc-950 dark:text-zinc-50 mt-1.5">
                    Projects &amp; Case Studies
                </h2>
                <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 mt-2 max-w-xl leading-relaxed">
                    Koleksi arsitektur sistem, aplikasi web enterprise, dan layanan terdistribusi yang dibangun dengan standar performa dan reliabilitas tinggi.
                </p>
            </div>

            <!-- Category Filter Pills -->
            <div class="flex flex-wrap items-center gap-1.5">
                <button 
                    type="button"
                    @click="activeCategory = 'all'"
                    :class="activeCategory === 'all' ? 'bg-zinc-950 text-white dark:bg-zinc-50 dark:text-zinc-950 border-zinc-950 dark:border-zinc-50' : 'bg-white dark:bg-[#09090B] text-zinc-600 dark:text-zinc-400 border-zinc-200 dark:border-zinc-800 hover:border-zinc-950 dark:hover:border-zinc-500 hover:text-zinc-950 dark:hover:text-white'"
                    class="px-3.5 py-1.5 rounded-lg border text-xs font-semibold transition-all duration-150 cursor-pointer">
                    {{ __('portfolio.projects.all') }}
                </button>

                @foreach($categories as $category)
                    <button 
                        type="button"
                        @click="activeCategory = '{{ $category->slug }}'"
                        :class="activeCategory === '{{ $category->slug }}' ? 'bg-zinc-950 text-white dark:bg-zinc-50 dark:text-zinc-950 border-zinc-950 dark:border-zinc-50' : 'bg-white dark:bg-[#09090B] text-zinc-600 dark:text-zinc-400 border-zinc-200 dark:border-zinc-800 hover:border-zinc-950 dark:hover:border-zinc-500 hover:text-zinc-950 dark:hover:text-white'"
                        class="px-3.5 py-1.5 rounded-lg border text-xs font-semibold transition-all duration-150 cursor-pointer">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Floating Hover Preview (Editorial Index) -->
        <div
            x-show="hoveredProject"
            x-cloak
            aria-hidden="true"
            class="hidden lg:block fixed top-0 left-0 z-40 w-[336px] pointer-events-none"
            :style="`transform: translate3d(${previewX}px, ${previewY}px, 0)`"
        >
            <div class="rounded-2xl overflow-hidden border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-[#09090B] shadow-2xl shadow-zinc-950/20 dark:shadow-black/50">
                <div class="aspect-video bg-zinc-100 dark:bg-zinc-900 overflow-hidden relative flex items-center justify-center">
                    <template x-if="hoveredProject?.cover">
                        <img :src="hoveredProject.cover" :alt="hoveredProject.title" class="w-full h-full object-cover object-top">
                    </template>
                    <template x-if="!hoveredProject?.cover">
                        <div class="absolute inset-0 swiss-grid-bg flex flex-col items-center justify-center p-5 text-center">
                            <span class="font-mono text-3xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100" x-text="hoveredProject?.monogram"></span>
                            <span class="mt-1.5 font-mono text-[10px] uppercase tracking-[0.16em] text-zinc-500 dark:text-zinc-400" x-text="hoveredProject?.role"></span>
                        </div>
                    </template>
                </div>
                <div class="p-4">
                    <div class="flex items-center justify-between gap-2 text-[10px] font-mono uppercase tracking-[0.14em] text-zinc-400">
                        <span class="truncate" x-text="hoveredProject?.categories"></span>
                        <span class="shrink-0" x-text="hoveredProject?.year"></span>
                    </div>
                    <p class="mt-2 text-sm font-bold text-zinc-950 dark:text-zinc-50 leading-snug" x-text="hoveredProject?.title"></p>
                    <p class="mt-2 text-[10px] font-mono uppercase tracking-[0.16em] text-blue-600 dark:text-sky-400">
                        {{ __('portfolio.projects.view_case_study') }} &rarr;
                    </p>
                </div>
            </div>
        </div>

        <!-- Editorial Selected Work Index -->
        <div class="mb-10 lg:mb-12 border-t border-zinc-200 dark:border-zinc-800">
            @foreach($projectIndex as $item)
                <a
                    href="{{ $item['url'] }}"
                    class="group/index grid grid-cols-12 items-center gap-3 sm:gap-4 py-4 sm:py-5 px-1 sm:px-2 border-b border-zinc-200 dark:border-zinc-800 hover:bg-zinc-50/70 dark:hover:bg-zinc-900/40 transition-colors"
                    @mouseenter="showPreview(@js($item), $event)"
                    @mousemove="movePreview($event)"
                    @mouseleave="hidePreview()"
                >
                    <span class="col-span-2 sm:col-span-1 font-mono text-[11px] text-zinc-400 dark:text-zinc-500">{{ $item['number'] }}</span>

                    <div class="col-span-8 sm:col-span-5 min-w-0">
                        <h3 class="text-base sm:text-xl font-bold tracking-[-0.02em] text-zinc-950 dark:text-zinc-50 truncate group-hover/index:text-blue-600 dark:group-hover/index:text-sky-400 transition-colors">
                            {{ $item['title'] }}
                        </h3>
                        <p class="text-[11px] font-mono text-zinc-500 dark:text-zinc-400 truncate mt-0.5">
                            {{ $item['role'] }}
                        </p>
                    </div>

                    <div class="hidden sm:block sm:col-span-4 text-[11px] font-mono uppercase tracking-[0.12em] text-zinc-500 dark:text-zinc-400 truncate">
                        {{ $item['categories'] }}
                    </div>

                    <div class="col-span-2 sm:col-span-2 flex items-center justify-end gap-2 text-[11px] font-mono text-zinc-400 dark:text-zinc-500">
                        <span>{{ $item['year'] }}</span>
                        <svg class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover/index:translate-x-0.5 group-hover/index:-translate-y-0.5 text-zinc-400 group-hover/index:text-blue-600 dark:group-hover/index:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 17L17 7M17 7H7M17 7V17" />
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Project Cards Grid (Spotlight + Balanced 3-Column Row) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 reveal-stagger-group">
            @forelse($projects as $project)
                @php
                    $catSlugs = $project->categories->pluck('slug')->toArray();
                    $isSpotlight = $loop->first && $projects->count() >= 4;
                @endphp
                <div 
                    x-show="activeCategory === 'all' || {{ json_encode($catSlugs) }}.includes(activeCategory)"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    @if($isSpotlight)
                        :class="activeCategory === 'all' ? 'md:col-span-2 lg:col-span-3' : ''"
                    @endif
                    class="group stagger-item swiss-spotlight rounded-2xl bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800 hover:border-zinc-950 dark:hover:border-zinc-500 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between overflow-hidden">
                    
                    <!-- Minimalist Window Header Bar -->
                    <div class="px-4 py-2.5 bg-zinc-50 dark:bg-zinc-900/80 border-b border-zinc-200/80 dark:border-zinc-800 flex items-center justify-between text-[10px] font-mono text-zinc-400 dark:text-zinc-500">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                            <span class="w-2 h-2 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                            <span class="w-2 h-2 rounded-full bg-zinc-300 dark:bg-zinc-700"></span>
                        </div>
                        <span class="uppercase tracking-widest {{ $isSpotlight ? 'text-blue-600 dark:text-sky-400 font-semibold' : '' }}">
                            {{ $isSpotlight ? __('portfolio.projects.spotlight') : ($project->is_featured ? 'FEATURED' : 'CASE STUDY') }}
                        </span>
                    </div>

                    <div @if($isSpotlight) :class="activeCategory === 'all' ? 'lg:grid lg:grid-cols-12 flex-1' : 'flex-1 flex flex-col justify-between'" @else class="flex-1 flex flex-col justify-between" @endif>
                        <!-- Visual Window Anchor / Thumbnail -->
                        <a
                            href="{{ route('projects.show', $project->slug) }}"
                            @if($isSpotlight) :class="activeCategory === 'all' ? 'lg:col-span-7 lg:border-b-0 lg:border-r lg:min-h-[300px]' : ''" @endif
                            class="block aspect-video bg-zinc-100 dark:bg-zinc-900 border-b border-zinc-200/80 dark:border-zinc-800 overflow-hidden relative flex items-center justify-center p-5 group/thumb"
                        >
                            @if($project->cover_image_url)
                                <img 
                                    src="{{ $project->cover_image_url }}" 
                                    alt="{{ $project->title }}" 
                                    class="w-full h-full object-cover object-top grayscale-[20%] group-hover/thumb:grayscale-0 transition-all duration-500 group-hover/thumb:scale-[1.03]"
                                    loading="lazy"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/20 via-transparent to-transparent opacity-0 group-hover/thumb:opacity-100 transition-opacity duration-300"></div>
                            @else
                                <div class="absolute inset-0 swiss-grid-bg flex flex-col items-center justify-center p-5 text-center">
                                    <span class="font-mono text-3xl sm:text-4xl font-bold tracking-tight text-zinc-900 dark:text-zinc-100">
                                        {{ $project->monogram }}
                                    </span>
                                    <span class="mt-2 font-mono text-[10px] font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-widest">
                                        {{ $project->role ?? 'Backend Architecture' }}
                                    </span>
                                    <div class="mt-3 flex flex-wrap justify-center gap-1.5">
                                        @foreach($project->technologies->take(3) as $tech)
                                            <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-white/85 dark:bg-zinc-950/85 border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-300">
                                                {{ $tech->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </a>

                        <!-- Content + Footer Column -->
                        <div @if($isSpotlight) :class="activeCategory === 'all' ? 'lg:col-span-5' : ''" @endif class="flex flex-col justify-between flex-1">
                            <!-- Content Area -->
                            <div class="p-5 sm:p-6 {{ $isSpotlight ? 'lg:p-7' : '' }}">
                                <!-- Category & Stack Chips -->
                                <div class="flex flex-wrap items-center gap-1.5 mb-3">
                                    @foreach($project->categories as $category)
                                        <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-zinc-950 text-white dark:bg-zinc-100 dark:text-zinc-950 font-semibold">
                                            {{ $category->name }}
                                        </span>
                                    @endforeach

                                    @foreach($project->technologies->take(3) as $tech)
                                        <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-900 text-zinc-600 dark:text-zinc-400 border border-zinc-200/80 dark:border-zinc-800">
                                            {{ $tech->name }}
                                        </span>
                                    @endforeach
                                </div>

                                <!-- Title -->
                                <h3 class="text-base {{ $isSpotlight ? 'sm:text-xl' : 'sm:text-lg' }} font-bold text-zinc-950 dark:text-zinc-50 tracking-tight leading-snug">
                                    <a href="{{ route('projects.show', $project->slug) }}" class="swiss-link-underline">
                                        {{ $project->title }}
                                    </a>
                                </h3>

                                <!-- Role (subtle accent on spotlight) -->
                                @if($isSpotlight && $project->role)
                                    <p class="text-[11px] font-mono text-blue-600 dark:text-sky-400 font-medium mt-1.5">
                                        {{ $project->role }}
                                    </p>
                                @endif

                                <!-- Summary -->
                                <p class="text-xs sm:text-[13px] text-zinc-600 dark:text-zinc-400 mt-2.5 {{ $isSpotlight ? 'line-clamp-4' : 'line-clamp-3' }} leading-relaxed">
                                    {{ $project->summary }}
                                </p>
                            </div>

                            <!-- Direct Action Links Bar -->
                            <div class="px-5 sm:px-6 {{ $isSpotlight ? 'lg:px-7' : '' }} py-3.5 bg-zinc-50/70 dark:bg-zinc-900/40 border-t border-zinc-200/80 dark:border-zinc-800 flex items-center justify-between text-xs font-semibold">
                                <a href="{{ route('projects.show', $project->slug) }}" class="inline-flex items-center gap-1.5 text-zinc-950 dark:text-zinc-50 hover:text-blue-600 dark:hover:text-sky-400 transition-colors group/link">
                                    <span class="swiss-link-underline">{{ __('portfolio.projects.view_case_study') }}</span>
                                    <svg class="w-3.5 h-3.5 transition-transform group-hover/link:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>

                                <div class="flex items-center gap-2">
                                    @if($project->repository_url)
                                        <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="p-1.5 rounded-lg bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-600 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white transition-colors" title="Source Code">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                                        </a>
                                    @endif

                                    @if($project->project_url)
                                        <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-zinc-950 dark:bg-zinc-50 text-white dark:text-zinc-950 hover:bg-zinc-800 dark:hover:bg-zinc-200 transition-colors" title="{{ __('portfolio.projects.live_demo') }}">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                            <span class="text-[11px]">{{ __('portfolio.projects.live_demo') }}</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 text-zinc-400 text-sm">
                    No projects found.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Verified Credentials, Trainings & Certifications Section -->
    <section id="credentials" class="scroll-mt-24 py-16 sm:py-20 border-t border-zinc-200 dark:border-zinc-800 reveal-on-scroll" x-data="{ activeType: 'all', showAll: false }">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
                <div class="inline-flex items-center gap-2 text-[11px] font-mono uppercase tracking-[0.16em] text-zinc-500 dark:text-zinc-400 font-semibold mb-1.5">
                    <span><span class="text-blue-600 dark:text-sky-400">04</span> // {{ __('portfolio.credentials.badge') }}</span>
                </div>
                <h2 class="text-2xl sm:text-4xl font-bold tracking-[-0.025em] text-zinc-950 dark:text-zinc-50">
                    {{ __('portfolio.credentials.title') }}
                </h2>
                <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400 mt-2 max-w-xl leading-relaxed">
                    {{ __('portfolio.credentials.subtitle') }}
                </p>
            </div>

            <!-- Filter Pills by Activity Type -->
            <div class="flex flex-wrap items-center gap-1.5">
                <button 
                    type="button"
                    @click="activeType = 'all'"
                    :class="activeType === 'all' ? 'bg-zinc-950 text-white dark:bg-zinc-50 dark:text-zinc-950 border-zinc-950 dark:border-zinc-50' : 'bg-white dark:bg-[#09090B] text-zinc-600 dark:text-zinc-400 border-zinc-200 dark:border-zinc-800 hover:border-zinc-950 dark:hover:border-zinc-500 hover:text-zinc-950 dark:hover:text-white'"
                    class="px-3.5 py-1.5 rounded-lg border text-xs font-semibold transition-all duration-150 cursor-pointer">
                    {{ __('portfolio.credentials.all') }}
                    <span class="ml-1 opacity-70 font-mono">({{ $trainings->count() }})</span>
                </button>

                @php
                    $availableTypes = $trainings->pluck('type')->unique();
                @endphp
                @foreach($availableTypes as $type)
                    <button 
                        type="button"
                        @click="activeType = '{{ $type }}'"
                        :class="activeType === '{{ $type }}' ? 'bg-zinc-950 text-white dark:bg-zinc-50 dark:text-zinc-950 border-zinc-950 dark:border-zinc-50' : 'bg-white dark:bg-[#09090B] text-zinc-600 dark:text-zinc-400 border-zinc-200 dark:border-zinc-800 hover:border-zinc-950 dark:hover:border-zinc-500 hover:text-zinc-950 dark:hover:text-white'"
                        class="px-3.5 py-1.5 rounded-lg border text-xs font-semibold transition-all duration-150 cursor-pointer">
                        {{ \App\Models\Training::TYPES[$type][app()->getLocale()] ?? \App\Models\Training::TYPES[$type]['id'] ?? ucfirst($type) }}
                        <span class="ml-1 opacity-70 font-mono">({{ $trainings->where('type', $type)->count() }})</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Credentials Architectural Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 reveal-stagger-group">
            @forelse($trainings as $training)
                <div 
                    x-show="(activeType === 'all' && (showAll || {{ $loop->index }} < 6)) || activeType === '{{ $training->type }}'"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="group stagger-item rounded-2xl bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800 hover:border-zinc-950 dark:hover:border-zinc-500 p-6 transition-colors duration-200 flex flex-col justify-between">
                    
                    <div>
                        <!-- Header: Activity Type & Sub-Vocation Badges -->
                        <div class="flex items-start justify-between gap-2 mb-3.5">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded bg-zinc-950 text-white dark:bg-zinc-100 dark:text-zinc-950 text-[10px] font-mono font-semibold uppercase tracking-wider">
                                {{ $training->type_label }}
                            </span>

                            <span class="text-[10px] font-mono text-zinc-500 dark:text-zinc-400 uppercase tracking-wide px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 text-right truncate max-w-[150px]" title="{{ $training->sub_vocation_combined }}">
                                {{ $training->sub_vocation_label }}
                            </span>
                        </div>

                        <!-- Training / Certificate Title -->
                        <h3 class="text-sm sm:text-base font-bold text-zinc-950 dark:text-zinc-50 leading-snug tracking-tight">
                            {{ $training->title }}
                        </h3>

                        <!-- Meta Info: Organizer, Location, Date -->
                        <div class="mt-3.5 space-y-1.5 text-xs text-zinc-600 dark:text-zinc-400">
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-zinc-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span class="font-medium text-zinc-800 dark:text-zinc-200 truncate">{{ $training->organizer }}</span>
                            </div>

                            <div class="flex items-center gap-2">
                                @if($training->location_type === 'online')
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                    <span class="font-mono text-[11px]">{{ $training->location_display }}</span>
                                @else
                                    <svg class="w-3.5 h-3.5 text-zinc-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span class="text-[11px] truncate">{{ $training->location_display }}</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-2 font-mono text-[11px] text-zinc-500 dark:text-zinc-400">
                                <svg class="w-3.5 h-3.5 text-zinc-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>
                                    {{ $training->start_date?->translatedFormat('d M Y') ?? '-' }}
                                    @if($training->end_date && $training->end_date->format('Y-m-d') !== $training->start_date?->format('Y-m-d'))
                                        — {{ $training->end_date->translatedFormat('d M Y') }}
                                    @endif
                                </span>
                            </div>
                        </div>

                        @if($training->description)
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-3 pt-3 border-t border-zinc-100 dark:border-zinc-800/80 line-clamp-3 leading-relaxed">
                                {{ $training->description }}
                            </p>
                        @endif
                    </div>

                    <!-- Footer: Direct Certificate Link or Verified Badge -->
                    <div class="mt-5 pt-4 border-t border-zinc-100 dark:border-zinc-800/80 flex items-center justify-between">
                        @if($training->certificate_url_resolved)
                            <a 
                                href="{{ $training->certificate_url_resolved }}" 
                                target="_blank" 
                                rel="noopener noreferrer" 
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-zinc-950 hover:bg-zinc-800 dark:bg-zinc-50 dark:hover:bg-zinc-200 text-white dark:text-zinc-950 font-semibold text-xs transition-colors">
                                <span>{{ __('portfolio.credentials.view_credential') }}</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-mono font-medium text-emerald-600 dark:text-emerald-400">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ __('portfolio.credentials.verified') }}</span>
                            </span>
                        @endif

                        <span class="text-[10px] font-mono text-zinc-400 dark:text-zinc-500 uppercase tracking-widest">
                            #{{ str_pad($training->id, 3, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 rounded-2xl bg-zinc-50 dark:bg-zinc-900/40 border border-zinc-200 dark:border-zinc-800 text-zinc-400 text-sm">
                    {{ __('portfolio.credentials.empty') }}
                </div>
            @endforelse
        </div>

        @if($trainings->count() > 6)
            <div x-show="activeType === 'all'" class="mt-8 flex justify-center">
                <button
                    type="button"
                    @click="showAll = !showAll"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-[#09090B] hover:border-zinc-950 dark:hover:border-zinc-400 text-zinc-900 dark:text-zinc-100 text-xs font-semibold font-mono transition-colors cursor-pointer"
                >
                    <span x-show="!showAll">{{ __('portfolio.credentials.show_all', ['count' => $trainings->count()]) }}</span>
                    <span x-show="showAll" style="display: none;">{{ __('portfolio.credentials.show_less') }}</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="showAll ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
            </div>
        @endif
    </section>

    <!-- Engineering Notes & Blog Section -->
    <section id="blog" class="scroll-mt-24 py-16 border-t border-zinc-200 dark:border-zinc-800 reveal-on-scroll">
        <div class="flex items-end justify-between mb-8">
            <div>
                <span class="text-[11px] font-mono uppercase tracking-[0.16em] text-zinc-500 dark:text-zinc-400 font-semibold"><span class="text-blue-600 dark:text-sky-400">05</span> // Articles &amp; Writing</span>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-[-0.025em] text-zinc-950 dark:text-zinc-50 mt-1.5">
                    Engineering Notes
                </h2>
            </div>
            <span class="text-[11px] font-mono text-zinc-400 dark:text-zinc-500 uppercase tracking-wider">
                Insights &bull; Architecture
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 reveal-stagger-group">
            @forelse($posts as $post)
                <article class="stagger-item p-6 rounded-2xl bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800 hover:border-zinc-950 dark:hover:border-zinc-500 transition-colors flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex flex-wrap gap-1.5">
                                @forelse($post->categories as $category)
                                    <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 font-medium">
                                        {{ $category->name }}
                                    </span>
                                @empty
                                    <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-900 text-zinc-500 font-medium">
                                        Engineering
                                    </span>
                                @endforelse
                            </div>

                            @if($post->published_at)
                                <span class="text-[10px] font-mono text-zinc-400 dark:text-zinc-500">
                                    {{ $post->published_at->format('M d, Y') }}
                                </span>
                            @endif
                        </div>

                        <h3 class="text-base font-bold text-zinc-950 dark:text-zinc-50 tracking-tight leading-snug">
                            <a href="{{ route('posts.show', $post->slug) }}" class="swiss-link-underline focus:outline-hidden">
                                {{ $post->title }}
                            </a>
                        </h3>

                        @if($post->excerpt)
                            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-2 leading-relaxed line-clamp-2">
                                {{ $post->excerpt }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-5 pt-3 border-t border-zinc-100 dark:border-zinc-800/80 flex items-center justify-between text-[11px] text-zinc-500 dark:text-zinc-400 font-mono">
                        <span>{{ $post->reading_time }}</span>
                        <a href="{{ route('posts.show', $post->slug) }}" class="inline-flex items-center gap-1 text-zinc-950 dark:text-zinc-50 hover:text-blue-600 dark:hover:text-sky-400 font-semibold transition-colors group/link">
                            <span class="swiss-link-underline">Baca Catatan</span>
                            <svg class="w-3 h-3 transition-transform group-hover/link:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-2 text-center py-10 rounded-2xl bg-zinc-50 dark:bg-zinc-900/40 border border-zinc-200 dark:border-zinc-800 text-zinc-400 text-xs">
                    Belum ada artikel yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Interactive Contact Form Section -->
    <section id="contact" class="scroll-mt-24 py-16 sm:py-20 border-t border-zinc-200 dark:border-zinc-800 reveal-on-scroll">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            
            <!-- Left Column: Context & Contact Details -->
            <div class="lg:col-span-5 flex flex-col gap-6">
                <div>
                    <div class="text-[11px] font-mono uppercase tracking-[0.16em] text-zinc-500 dark:text-zinc-400 font-semibold mb-2">
                        <span class="text-blue-600 dark:text-sky-400">06</span> // {{ __('portfolio.contact.badge') }}
                    </div>

                    <h2 class="text-2xl sm:text-4xl font-bold tracking-[-0.025em] text-zinc-950 dark:text-zinc-50 leading-tight">
                        {{ __('portfolio.contact.heading') }}
                    </h2>

                    <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-3 leading-relaxed">
                        {{ __('portfolio.contact.description') }}
                    </p>
                </div>

                <!-- Direct Links Card -->
                <div class="p-6 rounded-2xl bg-zinc-50/70 dark:bg-zinc-900/50 border border-zinc-200 dark:border-zinc-800 space-y-4 text-xs">
                    @php
                        $publicEmail = $profile?->email_public ?? 'anang.developer@example.com';
                    @endphp
                    <div
                        x-data="{
                            copied: false,
                            copyEmail() {
                                const email = @js($publicEmail);
                                if (navigator.clipboard && navigator.clipboard.writeText) {
                                    navigator.clipboard.writeText(email).catch(() => {});
                                } else {
                                    const ta = document.createElement('textarea');
                                    ta.value = email;
                                    ta.style.position = 'fixed';
                                    ta.style.opacity = '0';
                                    document.body.appendChild(ta);
                                    ta.select();
                                    document.execCommand('copy');
                                    document.body.removeChild(ta);
                                }
                                this.copied = true;
                                setTimeout(() => { this.copied = false; }, 2000);
                            }
                        }"
                        class="flex items-center justify-between gap-3 text-zinc-700 dark:text-zinc-300"
                    >
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-8 h-8 rounded-lg bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-zinc-100 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <span class="text-zinc-400 dark:text-zinc-500 block text-[10px] font-mono uppercase">Email</span>
                                <span class="font-semibold text-zinc-950 dark:text-zinc-100 truncate block">{{ $publicEmail }}</span>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="copyEmail()"
                            :class="copied ? 'border-emerald-500 text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/40' : 'border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-300 bg-white dark:bg-zinc-950 hover:border-zinc-950 dark:hover:border-zinc-400 hover:text-zinc-950 dark:hover:text-white'"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-md border font-mono text-[10px] font-semibold transition-colors shrink-0 cursor-pointer"
                            aria-label="Copy Email Address"
                        >
                            <svg x-show="!copied" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <svg x-show="copied" style="display: none;" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            <span x-show="!copied">{{ __('portfolio.contact.copy_email') }}</span>
                            <span x-show="copied" style="display: none;">{{ __('portfolio.contact.copied') }} ✓</span>
                        </button>
                    </div>

                    @if(!empty($profile?->meta['whatsapp']))
                        @php
                            $rawWa = preg_replace('/[^0-9]/', '', (string)$profile->meta['whatsapp']);
                            $cleanWa = str_starts_with($rawWa, '0') ? '62' . substr($rawWa, 1) : $rawWa;
                        @endphp
                        <div class="flex items-center gap-3 text-zinc-700 dark:text-zinc-300">
                            <div class="w-8 h-8 rounded-lg bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.155.57 4.178 1.564 5.928l-1.664 6.088 6.257-1.642c1.705.932 3.659 1.464 5.843 1.464 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12zm0 21.656c-1.921 0-3.707-.566-5.215-1.541l-.374-.241-3.712.973.99-3.618-.264-.421c-1.077-1.714-1.645-3.707-1.645-5.808 0-5.33 4.338-9.667 9.668-9.667 5.33 0 9.668 4.337 9.668 9.667 0 5.33-4.338 9.667-9.668 9.667z"/></svg>
                            </div>
                            <div>
                                <span class="text-zinc-400 dark:text-zinc-500 block text-[10px] font-mono uppercase">WhatsApp</span>
                                <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-zinc-950 dark:text-zinc-100 hover:underline">
                                    {{ $profile->meta['whatsapp'] }}
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center gap-3 text-zinc-700 dark:text-zinc-300">
                        <div class="w-8 h-8 rounded-lg bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-zinc-100 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                        </div>
                        <div>
                            <span class="text-zinc-400 dark:text-zinc-500 block text-[10px] font-mono uppercase">GitHub</span>
                            <a href="{{ $profile?->github_url ?? 'https://github.com/AnangML' }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-zinc-950 dark:text-zinc-100 hover:underline">
                                {{ $profile?->github_url ? str_replace(['https://', 'http://', 'www.'], '', $profile->github_url) : 'github.com/AnangML' }}
                            </a>
                        </div>
                    </div>

                    @if($profile?->linkedin_url)
                        <div class="flex items-center gap-3 text-zinc-700 dark:text-zinc-300">
                            <div class="w-8 h-8 rounded-lg bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-zinc-100 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </div>
                            <div>
                                <span class="text-zinc-400 dark:text-zinc-500 block text-[10px] font-mono uppercase">LinkedIn</span>
                                <a href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-zinc-950 dark:text-zinc-100 hover:underline">
                                    {{ str_replace(['https://', 'http://', 'www.'], '', $profile->linkedin_url) }}
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center gap-3 text-zinc-700 dark:text-zinc-300">
                        <div class="w-8 h-8 rounded-lg bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-zinc-100 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-zinc-400 dark:text-zinc-500 block text-[10px] font-mono uppercase">Location</span>
                            <span class="font-semibold text-zinc-950 dark:text-zinc-100">{{ $profile?->location ?? 'Tangerang Selatan, Indonesia' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Form -->
            <div class="lg:col-span-7 p-6 sm:p-8 rounded-2xl bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800">
                
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-xs flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('info'))
                    <div class="mb-6 p-4 rounded-xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-800 dark:text-zinc-200 text-xs flex items-center gap-3">
                        <svg class="w-5 h-5 text-zinc-600 dark:text-zinc-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 text-xs space-y-1.5">
                        <p class="font-semibold">{{ __('portfolio.contact.validation_error_heading') }}</p>
                        <ul class="list-disc list-inside space-y-0.5 text-[11px]">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-4" x-data="{ submitting: false }" @submit="if (submitting) { $event.preventDefault(); return; } submitting = true">
                    @csrf

                    <!-- Honeypot anti-spam -->
                    <input type="text" name="website_hp" class="hidden" tabindex="-1" autocomplete="new-password" aria-hidden="true" />

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-semibold text-zinc-800 dark:text-zinc-200 mb-1.5">
                                {{ __('portfolio.contact.name_label') }} <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}" 
                                placeholder="{{ __('portfolio.contact.name_placeholder') }}" 
                                maxlength="100"
                                required
                                class="w-full px-3.5 py-2.5 rounded-lg border @error('name') border-red-400 @else border-zinc-200 dark:border-zinc-800 @enderror bg-zinc-50/50 dark:bg-zinc-900/60 text-zinc-950 dark:text-white text-xs focus:outline-hidden focus:border-zinc-950 dark:focus:border-zinc-400 transition-colors"
                            />
                            @error('name')
                                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-semibold text-zinc-800 dark:text-zinc-200 mb-1.5">
                                {{ __('portfolio.contact.email_label') }} <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                placeholder="{{ __('portfolio.contact.email_placeholder') }}" 
                                maxlength="150"
                                required
                                class="w-full px-3.5 py-2.5 rounded-lg border @error('email') border-red-400 @else border-zinc-200 dark:border-zinc-800 @enderror bg-zinc-50/50 dark:bg-zinc-900/60 text-zinc-950 dark:text-white text-xs focus:outline-hidden focus:border-zinc-950 dark:focus:border-zinc-400 transition-colors"
                            />
                            @error('email')
                                <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-xs font-semibold text-zinc-800 dark:text-zinc-200 mb-1.5">
                            {{ __('portfolio.contact.subject_label') }}
                        </label>
                        <input 
                            type="text" 
                            id="subject" 
                            name="subject" 
                            value="{{ old('subject') }}" 
                            placeholder="{{ __('portfolio.contact.subject_placeholder') }}" 
                            maxlength="200"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 dark:bg-zinc-900/60 text-zinc-950 dark:text-white text-xs focus:outline-hidden focus:border-zinc-950 dark:focus:border-zinc-400 transition-colors"
                        />
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-semibold text-zinc-800 dark:text-zinc-200 mb-1.5">
                            {{ __('portfolio.contact.message_label') }} <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="4" 
                            placeholder="{{ __('portfolio.contact.message_placeholder') }}" 
                            minlength="10"
                            maxlength="5000"
                            required
                            class="w-full px-3.5 py-2.5 rounded-lg border @error('message') border-red-400 @else border-zinc-200 dark:border-zinc-800 @enderror bg-zinc-50/50 dark:bg-zinc-900/60 text-zinc-950 dark:text-white text-xs focus:outline-hidden focus:border-zinc-950 dark:focus:border-zinc-400 transition-colors resize-none">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button 
                            type="submit" 
                            :disabled="submitting"
                            :class="submitting ? 'opacity-75 cursor-wait' : 'cursor-pointer'"
                            class="w-full sm:w-auto px-6 py-3 rounded-lg bg-zinc-950 hover:bg-zinc-800 dark:bg-zinc-50 dark:hover:bg-zinc-200 text-white dark:text-zinc-950 font-semibold text-xs transition-colors flex items-center justify-center gap-2">
                            <svg x-show="submitting" style="display: none;" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span x-show="!submitting">{{ __('portfolio.contact.submit_button') }}</span>
                            <span x-show="submitting" style="display: none;">{{ __('portfolio.contact.submitting_button') }}</span>
                            <svg x-show="!submitting" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
