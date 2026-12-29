@php
    $layoutProfile = \App\Models\ProfileSetting::current();
    $jsonLdSameAs = array_values(array_filter([
        $layoutProfile?->github_url ?? 'https://github.com/AnangML',
        $layoutProfile?->linkedin_url,
    ]));
    $jsonLd = json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $layoutProfile?->display_name ?? 'Anang Muhamad Lutfi',
        'jobTitle' => 'Backend & Web Developer',
        'alumniOf' => 'Universitas Pamulang',
        'url' => url('/'),
        'sameAs' => $jsonLdSameAs,
    ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Anang Muhamad Lutfi — Backend & Web Developer' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="description" content="{{ $description ?? 'Personal portfolio of Anang Muhamad Lutfi, a Backend and Web Developer crafting reliable web systems, robust APIs, and scalable architectures.' }}">
    <link rel="canonical" href="{{ url()->current() }}" />

    <!-- Open Graph & Social Metadata -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'Anang Muhamad Lutfi — Backend & Web Developer' }}">
    <meta property="og:description" content="{{ $description ?? 'Personal portfolio of Anang Muhamad Lutfi, a Backend and Web Developer crafting reliable web systems, robust APIs, and scalable architectures.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="Anang Muhamad Lutfi Portfolio">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'Anang Muhamad Lutfi — Backend & Web Developer' }}">
    <meta name="twitter:description" content="{{ $description ?? 'Personal portfolio of Anang Muhamad Lutfi, a Backend and Web Developer crafting reliable web systems, robust APIs, and scalable architectures.' }}">

    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
{!! $jsonLd !!}
    </script>

    <!-- Fonts: Inter, JetBrains Mono & Instrument Serif -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300..800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Theme Initialization: Default to pure white (Light Mode) -->
    <script>
        // Clean up legacy auto-dark key
        localStorage.removeItem('theme');
        if (localStorage.getItem('user_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-serif-accent {
            font-family: 'Instrument Serif', Georgia, serif;
        }
        
        .fade-bottom-mask {
            mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 68%, rgba(0,0,0,0) 100%);
            -webkit-mask-image: linear-gradient(to bottom, rgba(0,0,0,1) 68%, rgba(0,0,0,0) 100%);
        }

        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(16px);
            transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal-on-scroll.is-revealed {
            opacity: 1;
            transform: translateY(0);
        }

        /* Staggered card wave reveal (Point 2) */
        .reveal-stagger-group .stagger-item {
            opacity: 0;
            transform: translateY(22px) scale(0.98);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .reveal-stagger-group.is-revealed .stagger-item {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .reveal-stagger-group.is-revealed .stagger-item:nth-child(1) { transition-delay: 50ms; }
        .reveal-stagger-group.is-revealed .stagger-item:nth-child(2) { transition-delay: 120ms; }
        .reveal-stagger-group.is-revealed .stagger-item:nth-child(3) { transition-delay: 190ms; }
        .reveal-stagger-group.is-revealed .stagger-item:nth-child(4) { transition-delay: 260ms; }
        .reveal-stagger-group.is-revealed .stagger-item:nth-child(5) { transition-delay: 330ms; }
        .reveal-stagger-group.is-revealed .stagger-item:nth-child(6) { transition-delay: 400ms; }
        .reveal-stagger-group.is-revealed .stagger-item:nth-child(7) { transition-delay: 470ms; }
        .reveal-stagger-group.is-revealed .stagger-item:nth-child(8) { transition-delay: 540ms; }
        .reveal-stagger-group.is-revealed .stagger-item:nth-child(n+9) { transition-delay: 600ms; }

        @media (prefers-reduced-motion: reduce) {
            .reveal-on-scroll,
            .reveal-stagger-group .stagger-item {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-white dark:bg-[#09090B] min-h-screen text-zinc-950 dark:text-zinc-50 font-sans antialiased overflow-x-hidden max-w-full relative selection:bg-zinc-900 selection:text-white dark:selection:bg-white dark:selection:text-zinc-950 transition-colors duration-300">
    
    <!-- Top Reading Scroll Progress Bar (Monochrome Precision) -->
    <div 
        id="scroll-progress-bar" 
        class="fixed top-0 left-0 h-[2px] w-0 bg-zinc-950 dark:bg-zinc-50 z-[100] transition-[width] duration-75 ease-out pointer-events-none"
        role="progressbar"
        aria-label="Reading progress"
        aria-valuenow="0"
        aria-valuemin="0"
        aria-valuemax="100"
    ></div>
    
    <!-- Full Width Seamless Container with Subtle Swiss Architectural Border -->
    <div class="max-w-7xl mx-auto min-h-screen flex flex-col justify-between relative px-4 sm:px-6 lg:px-10 bg-white dark:bg-[#09090B] border-x border-zinc-200/70 dark:border-zinc-800/70">

        <div>
            <!-- Top Architectural Navigation Bar -->
            <x-navbar />

            <!-- Page Content -->
            <main class="w-full">
                {{ $slot }}
            </main>
        </div>

        <!-- Swiss Minimalist Architectural Footer -->
        <footer class="mt-20 border-t border-zinc-200 dark:border-zinc-800 py-8 text-xs text-zinc-500 dark:text-zinc-400 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-4 gap-y-1.5 font-mono text-[11px]">
                <span class="inline-flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-blue-600 dark:bg-sky-400"></span>
                    <span>{{ $layoutProfile?->display_name ?? 'Anang Muhamad Lutfi' }} &copy; {{ date('Y') }}. {{ __('portfolio.common.all_rights_reserved') }}</span>
                </span>
                <span class="hidden sm:inline text-zinc-300 dark:text-zinc-700">|</span>
                <span id="jakarta-swiss-clock" class="inline-flex items-center gap-1.5 text-zinc-600 dark:text-zinc-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>JAKARTA &middot; <span data-clock-time>--:--</span> WIB</span>
                </span>
            </div>
            
            <div class="flex flex-wrap items-center justify-center gap-5 sm:gap-6 font-medium">
                <a href="{{ route('cv.view') }}" class="hover:text-zinc-950 dark:hover:text-white transition-colors flex items-center gap-1.5 text-zinc-700 dark:text-zinc-200">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>{{ __('portfolio.cv.view_cv') }}</span>
                </a>
                @if($layoutProfile?->cv_file_path)
                    <a href="{{ route('cv.download') }}" target="_blank" class="hover:text-zinc-950 dark:hover:text-white transition-colors flex items-center gap-1.5 text-zinc-700 dark:text-zinc-200">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>CV (PDF)</span>
                    </a>
                @endif
                <a href="{{ $layoutProfile?->github_url ?? 'https://github.com/AnangML' }}" target="_blank" rel="noopener noreferrer" class="hover:text-zinc-950 dark:hover:text-white transition-colors">
                    GitHub
                </a>
                @if($layoutProfile?->linkedin_url)
                    <a href="{{ $layoutProfile->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="hover:text-zinc-950 dark:hover:text-white transition-colors">
                        LinkedIn
                    </a>
                @endif
                <a href="{{ route('home') }}#about" class="hover:text-zinc-950 dark:hover:text-white transition-colors">
                    {{ __('portfolio.nav.about') }}
                </a>
                <a href="{{ route('home') }}#work" class="hover:text-zinc-950 dark:hover:text-white transition-colors">
                    {{ __('portfolio.nav.work') }}
                </a>
                <a href="{{ route('home') }}#contact" class="hover:text-zinc-950 dark:hover:text-white transition-colors">
                    {{ __('portfolio.nav.contact') }}
                </a>
            </div>
        </footer>
    </div>

    <!-- Back to Top Button with SVG Scroll Progress Ring -->
    <button
        id="back-to-top-btn"
        type="button"
        aria-label="{{ __('portfolio.common.back_to_top') }}"
        title="{{ __('portfolio.common.back_to_top') }}"
        class="fixed bottom-6 right-6 z-40 w-10 h-10 rounded-full bg-white/95 dark:bg-zinc-950/95 border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-zinc-100 shadow-lg backdrop-blur-xs flex items-center justify-center opacity-0 translate-y-3 pointer-events-none transition-all duration-200 hover:border-blue-600 dark:hover:border-sky-400 cursor-pointer"
    >
        <svg class="absolute inset-0 w-full h-full -rotate-90" viewBox="0 0 40 40" aria-hidden="true">
            <circle cx="20" cy="20" r="18" fill="none" stroke="currentColor" stroke-opacity="0.12" stroke-width="2" />
            <circle
                id="back-to-top-ring"
                cx="20"
                cy="20"
                r="18"
                fill="none"
                stroke="#2563EB"
                stroke-width="2"
                stroke-linecap="round"
                stroke-dasharray="113.097"
                stroke-dashoffset="113.097"
            />
        </svg>
        <svg class="w-4 h-4 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
        </svg>
    </button>

    <!-- Global Command Palette (Ctrl+K / ⌘K) -->
    <x-command-palette :profile="$layoutProfile" />

    <!-- Scroll Reveal & Utility Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Real-time Swiss Clock (Asia/Jakarta WIB)
            const clockEl = document.querySelector('#jakarta-swiss-clock [data-clock-time]');
            if (clockEl) {
                const updateClock = () => {
                    try {
                        clockEl.textContent = new Intl.DateTimeFormat('en-GB', {
                            timeZone: 'Asia/Jakarta',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: false,
                        }).format(new Date());
                    } catch (e) {
                        clockEl.textContent = '--:--';
                    }
                };
                updateClock();
                setInterval(updateClock, 15000);
            }

            // Top Reading Scroll Progress Bar + Back to Top Ring
            const progressBar = document.getElementById('scroll-progress-bar');
            const backToTopBtn = document.getElementById('back-to-top-btn');
            const backToTopRing = document.getElementById('back-to-top-ring');
            const ringCircumference = 113.097;

            if (backToTopBtn) {
                backToTopBtn.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
                });
            }

            if (progressBar || backToTopBtn) {
                let ticking = false;
                const updateScrollIndicators = () => {
                    const scrollTop = window.scrollY || document.documentElement.scrollTop;
                    const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                    const rawRatio = scrollHeight > 0 ? Math.min(1, Math.max(0, scrollTop / scrollHeight)) : 0;
                    const progress = rawRatio * 100;

                    if (progressBar) {
                        progressBar.style.width = `${progress}%`;
                        progressBar.setAttribute('aria-valuenow', Math.round(progress));
                    }

                    if (backToTopBtn) {
                        const showBtn = scrollTop > 420;
                        backToTopBtn.classList.toggle('opacity-0', !showBtn);
                        backToTopBtn.classList.toggle('translate-y-3', !showBtn);
                        backToTopBtn.classList.toggle('pointer-events-none', !showBtn);
                        if (backToTopRing) {
                            backToTopRing.style.strokeDashoffset = String(ringCircumference * (1 - rawRatio));
                        }
                    }

                    ticking = false;
                };

                window.addEventListener('scroll', () => {
                    if (!ticking) {
                        window.requestAnimationFrame(updateScrollIndicators);
                        ticking = true;
                    }
                }, { passive: true });
                updateScrollIndicators();
            }

            // Subtle Cursor Spotlight on Bento & Project Cards (fine pointers only)
            if (!prefersReducedMotion && window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
                document.querySelectorAll('.swiss-spotlight').forEach(card => {
                    card.addEventListener('pointermove', (event) => {
                        const rect = card.getBoundingClientRect();
                        card.style.setProperty('--spot-x', `${event.clientX - rect.left}px`);
                        card.style.setProperty('--spot-y', `${event.clientY - rect.top}px`);
                    }, { passive: true });
                });
            }

            // Metrics Strip Count-Up Animation
            const formatMetricValue = (val, decimals, pad, suffix) => {
                if (decimals > 0) {
                    return val.toFixed(decimals) + suffix;
                }
                const intStr = String(Math.round(val));
                return (pad > 0 ? intStr.padStart(pad, '0') : intStr) + suffix;
            };

            const countElements = document.querySelectorAll('[data-count-target]');
            if (countElements.length > 0) {
                if (prefersReducedMotion) {
                    countElements.forEach(el => {
                        el.textContent = formatMetricValue(
                            parseFloat(el.dataset.countTarget || '0'),
                            parseInt(el.dataset.countDecimals || '0', 10),
                            parseInt(el.dataset.countPad || '0', 10),
                            el.dataset.countSuffix || ''
                        );
                    });
                } else {
                    const countObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (!entry.isIntersecting) return;
                            const el = entry.target;
                            const target = parseFloat(el.dataset.countTarget || '0');
                            const decimals = parseInt(el.dataset.countDecimals || '0', 10);
                            const pad = parseInt(el.dataset.countPad || '0', 10);
                            const suffix = el.dataset.countSuffix || '';
                            const duration = 700;
                            const start = performance.now();

                            const step = (now) => {
                                const elapsed = now - start;
                                const progress = Math.min(1, elapsed / duration);
                                const eased = 1 - Math.pow(1 - progress, 3);
                                el.textContent = formatMetricValue(target * eased, decimals, pad, suffix);
                                if (progress < 1) {
                                    window.requestAnimationFrame(step);
                                } else {
                                    el.textContent = formatMetricValue(target, decimals, pad, suffix);
                                }
                            };

                            window.requestAnimationFrame(step);
                            countObserver.unobserve(el);
                        });
                    }, { threshold: 0.4 });

                    countElements.forEach(el => countObserver.observe(el));
                }
            }

            // Staggered Wave & Scroll Reveal Observer
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.08,
                rootMargin: '0px 0px -40px 0px'
            });

            document.querySelectorAll('.reveal-on-scroll, .reveal-stagger-group').forEach(el => observer.observe(el));
        });

        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('user_theme', isDark ? 'dark' : 'light');
        }
    </script>
</body>
</html>
