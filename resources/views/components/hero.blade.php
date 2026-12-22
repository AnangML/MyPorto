@props(['profile' => null])

@php
    $headlineParts = $profile?->headline_parts ?? [
        'prefix' => __('portfolio.hero.headline_prefix') . ' ' . __('portfolio.hero.headline_middle'),
        'accent' => __('portfolio.hero.headline_accent'),
        'suffix' => '',
    ];
    $displayName = $profile?->display_name ?? 'Anang Muhamad Lutfi';
    $location = $profile?->location ?? 'Jakarta Selatan, Indonesia';
@endphp

<section id="home" class="scroll-mt-24 w-full pt-28 sm:pt-32 pb-16 lg:pb-24 relative swiss-grid-bg">
    <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        
        <!-- Left Column: Swiss Architectural Editorial Typography -->
        <div class="lg:col-span-7 flex flex-col items-start gap-5 z-10 reveal-on-scroll">
            
            <!-- Availability & Spec Strip -->
            <div class="flex flex-wrap items-center gap-3">
                @if(!isset($profile) || $profile?->availability_status)
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-[11px] font-mono font-medium text-zinc-800 dark:text-zinc-200 tracking-wide">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>{{ __('portfolio.hero.availability') }}</span>
                    </div>
                @endif

                <span class="text-[11px] font-mono uppercase tracking-[0.14em] text-zinc-400 dark:text-zinc-500">
                    {{ $location }}
                </span>
            </div>

            <!-- Main Editorial Headline -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-[-0.03em] text-zinc-950 dark:text-zinc-50 leading-[1.06] max-w-2xl">
                <span>{{ $headlineParts['prefix'] }}</span>
                @if(!empty($headlineParts['accent']))
                    <span class="font-serif-accent italic font-normal text-zinc-600 dark:text-zinc-300 text-5xl sm:text-6xl lg:text-[4.25rem] tracking-normal inline-block ml-1 underline decoration-zinc-300 dark:decoration-zinc-700 decoration-1 underline-offset-8">
                        {{ $headlineParts['accent'] }}
                    </span>
                @endif
                @if(!empty($headlineParts['suffix']))
                    <span>{{ $headlineParts['suffix'] }}</span>
                @endif
            </h1>

            <!-- Bio Subtitle -->
            <p class="text-sm sm:text-[15px] text-zinc-600 dark:text-zinc-400 max-w-xl leading-relaxed border-l-2 border-zinc-200 dark:border-zinc-800 pl-4">
                {{ $profile?->bio ?: __('portfolio.hero.bio') }}
            </p>

            <!-- Action Buttons Group -->
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <!-- Primary CTA -->
                <a href="#work" class="inline-flex items-center gap-2 px-5 sm:px-6 py-3 rounded-lg bg-zinc-950 hover:bg-zinc-800 dark:bg-zinc-50 dark:hover:bg-zinc-200 text-white dark:text-zinc-950 font-semibold text-xs sm:text-sm transition-all duration-200 group">
                    <span>{{ __('portfolio.hero.cta_work') }}</span>
                    <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H7M17 7V17" />
                    </svg>
                </a>

                <!-- Secondary CTA -->
                <a href="#contact" class="inline-flex items-center gap-2 px-5 sm:px-6 py-3 rounded-lg bg-white dark:bg-[#09090B] border border-zinc-300 dark:border-zinc-700 text-zinc-900 dark:text-zinc-100 font-semibold text-xs sm:text-sm hover:border-zinc-950 dark:hover:border-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-900 transition-all duration-200">
                    <span>{{ __('portfolio.hero.cta_talk') }}</span>
                    <svg class="w-4 h-4 text-zinc-500 dark:text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </a>

                <!-- View Interactive CV -->
                <a href="{{ route('cv.view') }}" class="inline-flex items-center gap-2 px-4 sm:px-5 py-3 rounded-lg bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-zinc-100 font-semibold text-xs sm:text-sm hover:border-zinc-950 dark:hover:border-zinc-500 transition-all duration-200" title="Lihat &amp; Unduh CV">
                    <svg class="w-4 h-4 text-zinc-600 dark:text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>{{ __('portfolio.cv.view_cv') }}</span>
                </a>
            </div>
        </div>

        <!-- Right Column: Architectural Monochrome Portrait Frame -->
        <div class="lg:col-span-5 relative flex justify-center lg:justify-end reveal-on-scroll">
            <div class="w-full max-w-[340px] sm:max-w-[380px]">
                <div class="rounded-2xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/70 p-3 shadow-[0_12px_36px_rgba(9,9,11,0.06)] dark:shadow-none">
                    <!-- Top Architectural Spec Bar -->
                    <div class="flex items-center justify-between px-2 pb-2.5 text-[10px] font-mono uppercase tracking-[0.14em] text-zinc-400 dark:text-zinc-500">
                        <span>FIG. 01 // PORTRAIT</span>
                        <span>ID: AML-2026</span>
                    </div>

                    <!-- Clean Portrait Canvas -->
                    <div class="aspect-[4/5] w-full rounded-xl overflow-hidden bg-zinc-100 dark:bg-zinc-950 border border-zinc-200/80 dark:border-zinc-800 relative">
                        <img 
                            src="{{ $profile?->profile_photo_url ?? asset('images/portrait.jpg') }}" 
                            alt="{{ $displayName }} - Portrait" 
                            class="w-full h-full object-cover object-top grayscale-[15%] hover:grayscale-0 transition-all duration-500"
                            loading="eager"
                        />
                    </div>

                    <!-- Bottom Identity Caption -->
                    <div class="pt-3 px-2 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-bold text-zinc-950 dark:text-zinc-50 leading-tight">{{ $displayName }}</p>
                            <p class="text-[11px] font-mono text-zinc-500 dark:text-zinc-400 mt-0.5">Backend &amp; Web Engineer</p>
                        </div>
                        <span class="px-2 py-0.5 rounded border border-zinc-200 dark:border-zinc-700 text-[10px] font-mono text-zinc-600 dark:text-zinc-300">
                            PHP · Laravel
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
