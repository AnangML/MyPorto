@php
    $name = $profile?->display_name ?? 'Anang Muhamad Lutfi';
    $email = $profile?->email_public ?? 'ananglutfi2003@gmail.com';
    $phoneRaw = (string) ($profile?->meta['whatsapp'] ?? '082121830454');
    $phoneDigits = preg_replace('/[^0-9]/', '', $phoneRaw);
    $phoneFormatted = str_starts_with($phoneDigits, '0') ? '+62 '.substr($phoneDigits, 1) : ($phoneRaw ?: '+62 821-2183-0454');
    $location = $profile?->location ?? 'Jakarta Selatan, Indonesia';
    $githubUrl = $profile?->github_url ?? 'https://github.com/AnangML';
    $githubDisplay = str_replace(['https://', 'http://', 'www.'], '', $githubUrl);
    $linkedinUrl = $profile?->linkedin_url;
    $linkedinDisplay = $linkedinUrl ? str_replace(['https://', 'http://', 'www.'], '', $linkedinUrl) : null;
    $portfolioUrl = url('/');
    $portfolioDisplay = str_replace(['https://', 'http://', 'www.'], '', $portfolioUrl);
    $bio = $profile?->bio ?: __('portfolio.hero.bio');

    $categoryLabels = [
        'backend' => __('portfolio.cv.cat_backend'),
        'database' => __('portfolio.cv.cat_database'),
        'frontend' => __('portfolio.cv.cat_frontend'),
        'tools' => __('portfolio.cv.cat_tools'),
    ];
@endphp

<x-layouts.app
    :title="__('portfolio.cv.page_title', ['name' => $name])"
    :description="__('portfolio.cv.page_description', ['name' => $name])"
>
    <style>
        [x-cloak] {
            display: none !important;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 11mm 12mm;
            }

            html, body {
                background: #ffffff !important;
                color: #0f172a !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            header,
            footer,
            #scroll-progress-bar,
            .cv-no-print {
                display: none !important;
            }

            main {
                padding-top: 0 !important;
                margin: 0 !important;
            }

            .cv-sheet-wrapper {
                padding: 0 !important;
                margin: 0 !important;
            }

            .cv-paper {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                max-width: 100% !important;
            }

            .cv-avoid-break {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>

    @php
        $hasCvPdf = (bool) ($profile?->cv_file_path);
        $defaultViewMode = $hasCvPdf ? 'pdf' : 'web';
    @endphp

    <section class="cv-sheet-wrapper pt-24 sm:pt-28 pb-12 max-w-4xl mx-auto" x-data="{ viewMode: @js($defaultViewMode) }">
        <!-- Top Action Toolbar -->
        <div class="cv-no-print mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl bg-zinc-50 dark:bg-zinc-900/70 border border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-700 dark:text-zinc-200 hover:border-zinc-950 dark:hover:border-zinc-500 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>{{ __('portfolio.cv.back_home') }}</span>
                </a>
                <span class="hidden md:inline-flex items-center gap-1.5 text-[11px] font-mono text-zinc-500 dark:text-zinc-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>{{ __('portfolio.cv.sync_badge') }}</span>
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($profile?->cv_file_path)
                    <div class="inline-flex p-0.5 rounded-lg bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800">
                        <button
                            type="button"
                            @click="viewMode = 'web'"
                            :class="viewMode === 'web' ? 'bg-zinc-950 text-white dark:bg-zinc-50 dark:text-zinc-950' : 'text-zinc-600 dark:text-zinc-300 hover:text-zinc-950 dark:hover:text-white'"
                            class="px-3 py-1.5 rounded-md text-[11px] font-semibold transition-colors cursor-pointer"
                        >
                            {{ __('portfolio.cv.tab_web') }}
                        </button>
                        <button
                            type="button"
                            @click="viewMode = 'pdf'"
                            :class="viewMode === 'pdf' ? 'bg-zinc-950 text-white dark:bg-zinc-50 dark:text-zinc-950' : 'text-zinc-600 dark:text-zinc-300 hover:text-zinc-950 dark:hover:text-white'"
                            class="px-3 py-1.5 rounded-md text-[11px] font-semibold transition-colors cursor-pointer"
                        >
                            {{ __('portfolio.cv.tab_pdf') }}
                        </button>
                    </div>
                @endif

                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800 text-xs font-semibold text-zinc-700 dark:text-zinc-200 hover:border-zinc-950 dark:hover:border-zinc-500 transition-colors cursor-pointer">
                    <svg class="w-4 h-4 text-zinc-500 dark:text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>{{ __('portfolio.cv.print_button') }}</span>
                </button>

                @if($profile?->cv_file_path)
                    <a href="{{ route('cv.download') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-zinc-950 hover:bg-zinc-800 dark:bg-zinc-50 dark:hover:bg-zinc-200 text-white dark:text-zinc-950 text-xs font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>{{ __('portfolio.cv.download_pdf') }}</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Swiss Minimalist Architectural A4 Sheet -->
        <article @if($hasCvPdf) x-cloak @endif x-show="viewMode === 'web'" class="cv-paper bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800 rounded-2xl overflow-hidden">
            <!-- Top Editorial Monochrome Rule -->
            <div class="h-1 w-full bg-zinc-950 dark:bg-zinc-100"></div>

            <div class="p-6 sm:p-10 md:p-12 space-y-8">
                <!-- Header Identity & Contact Grid -->
                <header class="pb-6 border-b border-slate-200 dark:border-slate-800 flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div class="space-y-2">
                        <div class="inline-flex items-center gap-2 text-[11px] font-mono uppercase tracking-[0.18em] text-blue-600 dark:text-sky-400 font-semibold">
                            <span class="w-5 h-[2px] bg-blue-600 dark:bg-sky-400"></span>
                            <span>Curriculum Vitae</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0F172A] dark:text-[#F8FAFC] leading-none">
                            {{ $name }}
                        </h1>
                        <p class="text-sm sm:text-base font-medium text-slate-600 dark:text-slate-300">
                            {{ __('portfolio.cv.role_subtitle') }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-1 gap-1.5 text-xs text-slate-600 dark:text-slate-300 md:text-right font-mono">
                        <div class="flex items-center md:justify-end gap-2">
                            <span class="text-slate-400">{{ $location }}</span>
                            <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                            <span>{{ $phoneFormatted }}</span>
                        </div>
                        <div class="flex items-center md:justify-end gap-2">
                            <a href="mailto:{{ $email }}" class="text-blue-600 dark:text-sky-400 hover:underline font-semibold">{{ $email }}</a>
                        </div>
                        <div class="flex flex-wrap items-center md:justify-end gap-x-2.5 gap-y-1 text-[11px]">
                            <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="hover:text-blue-600 dark:hover:text-sky-400 transition-colors">{{ $githubDisplay }}</a>
                            <span class="text-slate-300 dark:text-slate-700">|</span>
                            <a href="{{ $portfolioUrl }}" class="hover:text-blue-600 dark:hover:text-sky-400 transition-colors">{{ $portfolioDisplay }}</a>
                            @if($linkedinUrl)
                                <span class="text-slate-300 dark:text-slate-700">|</span>
                                <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener noreferrer" class="hover:text-blue-600 dark:hover:text-sky-400 transition-colors">{{ $linkedinDisplay }}</a>
                            @endif
                        </div>
                    </div>
                </header>

                <!-- 1. Ringkasan Profil -->
                <section class="cv-avoid-break space-y-2.5">
                    <div class="flex items-center gap-3">
                        <span class="w-1 h-4 rounded-full bg-blue-600 dark:bg-sky-400"></span>
                        <h2 class="text-xs font-mono font-bold uppercase tracking-[0.14em] text-[#0F172A] dark:text-[#F8FAFC]">
                            {{ __('portfolio.cv.section_summary') }}
                        </h2>
                        <div class="flex-1 h-px bg-slate-100 dark:bg-slate-800"></div>
                    </div>
                    <p class="text-xs sm:text-[13px] text-slate-600 dark:text-slate-300 leading-relaxed text-justify">
                        {{ $bio }}
                    </p>
                </section>

                <!-- 2. Pengalaman & Pendidikan -->
                @if($experiences->isNotEmpty())
                    <section class="space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-1 h-4 rounded-full bg-blue-600 dark:bg-sky-400"></span>
                            <h2 class="text-xs font-mono font-bold uppercase tracking-[0.14em] text-[#0F172A] dark:text-[#F8FAFC]">
                                {{ __('portfolio.cv.section_experience') }}
                            </h2>
                            <div class="flex-1 h-px bg-slate-100 dark:bg-slate-800"></div>
                        </div>

                        <div class="space-y-4">
                            @foreach($experiences as $exp)
                                <div class="cv-avoid-break pl-4 border-l-2 border-slate-200 dark:border-slate-700/80 space-y-1">
                                    <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                                        <div>
                                            <h3 class="text-sm font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                                                {{ $exp->organization }}
                                            </h3>
                                            <p class="text-xs font-semibold text-blue-600 dark:text-sky-400">
                                                {{ $exp->position }}
                                                @if($exp->employment_type)
                                                    <span class="text-slate-400 dark:text-slate-500 font-normal">&middot; {{ $exp->employment_type }}</span>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400 sm:text-right shrink-0">
                                            <span>
                                                {{ $exp->started_at?->translatedFormat('M Y') }} &ndash;
                                                {{ $exp->is_current ? __('portfolio.cv.present') : ($exp->ended_at?->translatedFormat('M Y') ?? '-') }}
                                            </span>
                                            @if($exp->location_display)
                                                <span class="block text-[10px] text-slate-400">{{ $exp->location_display }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if($exp->description)
                                        <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed pt-0.5">
                                            {{ $exp->description }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- 3. Proyek Unggulan -->
                @if($projects->isNotEmpty())
                    <section class="space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-1 h-4 rounded-full bg-blue-600 dark:bg-sky-400"></span>
                            <h2 class="text-xs font-mono font-bold uppercase tracking-[0.14em] text-[#0F172A] dark:text-[#F8FAFC]">
                                {{ __('portfolio.cv.section_projects') }}
                            </h2>
                            <div class="flex-1 h-px bg-slate-100 dark:bg-slate-800"></div>
                        </div>

                        <div class="grid grid-cols-1 gap-3.5">
                            @foreach($projects as $project)
                                <div class="cv-avoid-break p-4 rounded-2xl bg-slate-50/70 dark:bg-[#1E293B]/50 border border-slate-200/70 dark:border-slate-800 space-y-2">
                                    <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                                        <h3 class="text-xs sm:text-sm font-bold text-[#0F172A] dark:text-[#F8FAFC]">
                                            <a href="{{ route('projects.show', $project->slug) }}" class="hover:text-blue-600 dark:hover:text-sky-400 transition-colors">
                                                {{ $project->title }}
                                            </a>
                                        </h3>
                                        @if($project->role)
                                            <span class="text-[11px] font-mono text-blue-600 dark:text-sky-400 font-semibold shrink-0">
                                                {{ $project->role }}
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                                        {{ $project->summary }}
                                    </p>

                                    @if($project->technologies->isNotEmpty())
                                        <div class="flex flex-wrap gap-1.5 pt-0.5">
                                            @foreach($project->technologies as $tech)
                                                <span class="text-[10px] font-mono px-2 py-0.5 rounded-md bg-white dark:bg-[#0F172A] border border-slate-200/80 dark:border-slate-700 text-slate-600 dark:text-slate-300">
                                                    {{ $tech->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- 4. Keahlian & Teknologi -->
                @if($skills->isNotEmpty())
                    <section class="cv-avoid-break space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="w-1 h-4 rounded-full bg-blue-600 dark:bg-sky-400"></span>
                            <h2 class="text-xs font-mono font-bold uppercase tracking-[0.14em] text-[#0F172A] dark:text-[#F8FAFC]">
                                {{ __('portfolio.cv.section_skills') }}
                            </h2>
                            <div class="flex-1 h-px bg-slate-100 dark:bg-slate-800"></div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($skills as $category => $items)
                                <div class="p-3.5 rounded-xl bg-slate-50/70 dark:bg-[#1E293B]/50 border border-slate-200/70 dark:border-slate-800">
                                    <span class="block text-[10px] font-mono uppercase tracking-wider text-blue-600 dark:text-sky-400 font-bold mb-1.5">
                                        {{ $categoryLabels[$category] ?? ucfirst($category) }}
                                    </span>
                                    <p class="text-xs text-slate-700 dark:text-slate-200 font-medium leading-relaxed">
                                        {{ $items->pluck('name')->implode(' · ') }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- 5. Sertifikasi & Pelatihan -->
                @if($certifications->isNotEmpty() || $otherTrainings->isNotEmpty())
                    <section class="space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-1 h-4 rounded-full bg-blue-600 dark:bg-sky-400"></span>
                            <h2 class="text-xs font-mono font-bold uppercase tracking-[0.14em] text-[#0F172A] dark:text-[#F8FAFC]">
                                {{ __('portfolio.cv.section_credentials') }}
                            </h2>
                            <div class="flex-1 h-px bg-slate-100 dark:bg-slate-800"></div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if($certifications->isNotEmpty())
                                <div class="cv-avoid-break space-y-2.5">
                                    <h3 class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400 font-semibold">
                                        {{ __('portfolio.cv.certifications_label') }}
                                    </h3>
                                    <ul class="space-y-2.5">
                                        @foreach($certifications as $cert)
                                            <li class="p-3 rounded-xl bg-slate-50/70 dark:bg-[#1E293B]/50 border border-slate-200/70 dark:border-slate-800">
                                                <div class="flex items-start justify-between gap-2">
                                                    <span class="text-xs font-bold text-[#0F172A] dark:text-[#F8FAFC] leading-snug">{{ $cert->title }}</span>
                                                    <span class="text-[10px] font-mono text-blue-600 dark:text-sky-400 shrink-0">{{ $cert->start_date?->translatedFormat('M Y') }}</span>
                                                </div>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-0.5">{{ $cert->organizer }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if($otherTrainings->isNotEmpty())
                                <div class="cv-avoid-break space-y-2.5">
                                    <h3 class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400 font-semibold">
                                        {{ __('portfolio.cv.trainings_label') }}
                                    </h3>
                                    <ul class="space-y-2">
                                        @foreach($otherTrainings->take(5) as $training)
                                            <li class="flex items-start justify-between gap-3 py-1.5 border-b border-slate-100 dark:border-slate-800/80 last:border-b-0">
                                                <div>
                                                    <span class="text-xs font-semibold text-slate-800 dark:text-slate-200 block leading-snug">{{ $training->title }}</span>
                                                    <span class="text-[11px] text-slate-500 dark:text-slate-400 block">{{ $training->organizer }}</span>
                                                </div>
                                                <span class="text-[10px] font-mono text-slate-400 shrink-0 pt-0.5">{{ $training->start_date?->translatedFormat('M Y') }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </section>
                @endif
            </div>
        </article>

        @if($profile?->cv_file_path)
            <div x-show="viewMode === 'pdf'" x-cloak class="cv-no-print rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/70 p-3 sm:p-4">
                <div class="flex flex-wrap items-center justify-between gap-3 px-1 pb-3">
                    <div class="flex items-center gap-2 text-[11px] font-mono uppercase tracking-[0.14em] text-zinc-500 dark:text-zinc-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>{{ __('portfolio.cv.pdf_active_label') }}</span>
                    </div>
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="text-[11px] font-mono text-zinc-400 truncate">{{ basename($profile->cv_file_path) }}</span>
                        <a
                            href="{{ route('cv.preview') }}?v={{ $profile->updated_at?->timestamp }}"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center px-2.5 py-1 rounded-md bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800 text-[11px] font-semibold text-zinc-700 dark:text-zinc-200 hover:border-zinc-950 dark:hover:border-zinc-500 transition-colors shrink-0"
                        >
                            {{ __('portfolio.cv.open_pdf') }}
                        </a>
                    </div>
                </div>

                <div class="rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800 bg-zinc-100/70 dark:bg-[#09090B]">
                    <div
                        id="cv-pdf-preview"
                        data-pdf-url="{{ route('cv.preview') }}?v={{ $profile->updated_at?->timestamp }}"
                        class="w-full min-h-[560px] p-3 sm:p-6 space-y-4"
                    >
                        <div class="flex items-center justify-center py-16 text-xs font-mono text-zinc-500 dark:text-zinc-400">
                            {{ __('portfolio.cv.pdf_loading') }}
                        </div>
                    </div>
                </div>

                <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-3 px-1">
                    {{ __('portfolio.cv.pdf_fallback_hint') }}
                </p>

                <script type="module">
                    (function () {
                        const container = document.getElementById('cv-pdf-preview');
                        if (!container) {
                            return;
                        }

                        const url = container.dataset.pdfUrl;

                        const renderNativeFallback = () => {
                            container.innerHTML = '';
                            container.classList.remove('p-3', 'sm:p-6', 'space-y-4');
                            const iframe = document.createElement('iframe');
                            iframe.src = url;
                            iframe.className = 'w-full h-[80vh] min-h-[560px]';
                            iframe.title = 'CV PDF';
                            container.appendChild(iframe);
                        };

                        (async () => {
                            try {
                                const pdfjs = await import('https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.min.mjs');
                                pdfjs.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@4.10.38/build/pdf.worker.min.mjs';

                                const pdf = await pdfjs.getDocument({ url }).promise;
                                container.innerHTML = '';

                                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                                const targetWidth = 1000;

                                for (let pageNumber = 1; pageNumber <= pdf.numPages; pageNumber++) {
                                    const page = await pdf.getPage(pageNumber);
                                    const baseViewport = page.getViewport({ scale: 1 });
                                    const viewport = page.getViewport({ scale: targetWidth / baseViewport.width });

                                    const canvas = document.createElement('canvas');
                                    canvas.width = Math.floor(viewport.width * dpr);
                                    canvas.height = Math.floor(viewport.height * dpr);
                                    canvas.style.width = '100%';
                                    canvas.style.height = 'auto';
                                    canvas.className = 'block w-full h-auto rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white shadow-sm';
                                    container.appendChild(canvas);

                                    await page.render({
                                        canvasContext: canvas.getContext('2d'),
                                        viewport,
                                        transform: dpr !== 1 ? [dpr, 0, 0, dpr, 0, 0] : null,
                                    }).promise;
                                }
                            } catch (error) {
                                console.error('PDF preview failed:', error);
                                renderNativeFallback();
                            }
                        })();
                    })();
                </script>
            </div>
        @endif
    </section>
</x-layouts.app>
