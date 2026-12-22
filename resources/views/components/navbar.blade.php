@php
    $activeNav = 'home';
    if (request()->routeIs('projects.show')) {
        $activeNav = 'work';
    } elseif (request()->routeIs('posts.show')) {
        $activeNav = 'blog';
    }

    $desktopActiveClasses = 'nav-spy-link nav-anchor px-3 py-1.5 rounded-lg text-xs sm:text-[13px] font-semibold transition-all duration-200 bg-zinc-950 text-white dark:bg-zinc-50 dark:text-zinc-950';
    $desktopInactiveClasses = 'nav-spy-link nav-anchor px-3 py-1.5 rounded-lg text-xs sm:text-[13px] font-medium transition-all duration-200 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-zinc-900';

    $mobileActiveClasses = 'mobile-spy-link nav-anchor px-3.5 py-2.5 rounded-lg transition-all duration-200 bg-zinc-100 dark:bg-zinc-900 text-zinc-950 dark:text-white font-semibold border-l-2 border-zinc-950 dark:border-zinc-50';
    $mobileInactiveClasses = 'mobile-spy-link nav-anchor px-3.5 py-2.5 rounded-lg transition-all duration-200 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white hover:bg-zinc-50 dark:hover:bg-zinc-900/60 font-medium';
@endphp

<header class="fixed top-0 inset-x-0 z-50 border-b border-zinc-200/80 dark:border-zinc-800/80 bg-white/90 dark:bg-[#09090B]/90 backdrop-blur-md">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 h-16 flex items-center justify-between gap-4">
        
        <!-- Architectural Brand Mark -->
        <a href="{{ route('home') }}#home" data-target="home" class="nav-anchor inline-flex items-center gap-2.5 group shrink-0" title="Anang Muhamad Lutfi">
            <span class="w-8 h-8 rounded-lg bg-zinc-950 dark:bg-zinc-50 text-white dark:text-zinc-950 flex items-center justify-center font-mono font-bold text-xs tracking-tight transition-transform group-hover:scale-105">
                A<span class="text-blue-600 dark:text-blue-600">.</span>
            </span>
            <span class="hidden md:inline-block font-mono text-[11px] uppercase tracking-[0.16em] text-zinc-500 dark:text-zinc-400 group-hover:text-zinc-950 dark:group-hover:text-white transition-colors">
                Anang.Dev
            </span>
        </a>

        <!-- Desktop Navigation Links (Architectural Precision) -->
        <div id="desktop-nav-links" class="hidden sm:flex items-center gap-1 text-sm">
            <a href="{{ route('home') }}#home" data-target="home" class="{{ $activeNav === 'home' ? $desktopActiveClasses : $desktopInactiveClasses }}">
                {{ __('portfolio.nav.home') }}
            </a>
            <a href="{{ route('home') }}#about" data-target="about" class="{{ $activeNav === 'about' ? $desktopActiveClasses : $desktopInactiveClasses }}">
                {{ __('portfolio.nav.about') }}
            </a>
            <a href="{{ route('home') }}#work" data-target="work" class="{{ $activeNav === 'work' ? $desktopActiveClasses : $desktopInactiveClasses }}">
                {{ __('portfolio.nav.work') }}
            </a>
            <a href="{{ route('home') }}#credentials" data-target="credentials" class="{{ $activeNav === 'credentials' ? $desktopActiveClasses : $desktopInactiveClasses }}">
                {{ __('portfolio.nav.credentials') }}
            </a>
            <a href="{{ route('home') }}#blog" data-target="blog" class="{{ $activeNav === 'blog' ? $desktopActiveClasses : $desktopInactiveClasses }}">
                {{ __('portfolio.nav.blog') }}
            </a>
            <a href="{{ route('home') }}#contact" data-target="contact" class="{{ $activeNav === 'contact' ? $desktopActiveClasses : $desktopInactiveClasses }}">
                {{ __('portfolio.nav.contact') }}
            </a>
        </div>

        <!-- Utilities: Command Palette, Language, Theme & Mobile Menu -->
        <div class="flex items-center gap-2 text-xs font-medium">
            <!-- Command Palette Trigger (Ctrl+K / ⌘K) -->
            <button
                type="button"
                onclick="window.dispatchEvent(new CustomEvent('open-command-palette'))"
                aria-label="{{ __('portfolio.cmd.trigger_label') }}"
                title="{{ __('portfolio.cmd.trigger_label') }} (Ctrl+K)"
                class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/70 hover:border-blue-600 dark:hover:border-sky-400 text-zinc-500 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white font-mono text-[11px] transition-colors cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                </svg>
                <span>⌘K</span>
            </button>

            <!-- Language Switcher -->
            <div class="flex items-center rounded-lg bg-zinc-100 dark:bg-zinc-900 p-0.5 border border-zinc-200 dark:border-zinc-800 font-mono text-[11px]">
                <a href="{{ route('locale.switch', 'id') }}" class="px-2 py-1 rounded-md transition-colors {{ app()->getLocale() === 'id' ? 'bg-zinc-950 text-white dark:bg-zinc-50 dark:text-zinc-950 font-semibold' : 'text-zinc-500 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white' }}">
                    ID
                </a>
                <a href="{{ route('locale.switch', 'en') }}" class="px-2 py-1 rounded-md transition-colors {{ app()->getLocale() === 'en' ? 'bg-zinc-950 text-white dark:bg-zinc-50 dark:text-zinc-950 font-semibold' : 'text-zinc-500 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white' }}">
                    EN
                </a>
            </div>

            <!-- Mobile Command Palette Trigger -->
            <button
                type="button"
                onclick="document.getElementById('mobile-menu')?.classList.add('hidden'); window.dispatchEvent(new CustomEvent('open-command-palette'))"
                aria-label="{{ __('portfolio.cmd.trigger_label') }}"
                class="sm:hidden p-2 rounded-lg border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-900 hover:text-zinc-950 dark:hover:text-white transition-colors"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                </svg>
            </button>

            <!-- Theme Switcher Button -->
            <button onclick="toggleTheme()" type="button" aria-label="{{ __('portfolio.common.switch_theme') }}" class="p-2 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-900 text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white transition-colors cursor-pointer">
                <svg class="w-4 h-4 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <svg class="w-4 h-4 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
            </button>

            <!-- Mobile Menu Toggle Button -->
            <button id="mobile-menu-btn" type="button" aria-label="Toggle Mobile Menu" class="sm:hidden p-2 rounded-lg border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-200 hover:bg-zinc-100 dark:hover:bg-zinc-900 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    </nav>
</header>

<!-- Mobile Menu Drawer -->
<div id="mobile-menu" class="hidden sm:hidden fixed inset-x-4 top-[72px] z-50 bg-white/95 dark:bg-[#09090B]/95 backdrop-blur-lg border border-zinc-200 dark:border-zinc-800 rounded-xl shadow-lg p-3 transition-all duration-300">
    <div class="flex flex-col gap-1 text-sm font-medium">
        <a href="{{ route('home') }}#home" data-target="home" class="{{ $activeNav === 'home' ? $mobileActiveClasses : $mobileInactiveClasses }}">
            {{ __('portfolio.nav.home') }}
        </a>
        <a href="{{ route('home') }}#about" data-target="about" class="{{ $activeNav === 'about' ? $mobileActiveClasses : $mobileInactiveClasses }}">
            {{ __('portfolio.nav.about') }}
        </a>
        <a href="{{ route('home') }}#work" data-target="work" class="{{ $activeNav === 'work' ? $mobileActiveClasses : $mobileInactiveClasses }}">
            {{ __('portfolio.nav.work') }}
        </a>
        <a href="{{ route('home') }}#credentials" data-target="credentials" class="{{ $activeNav === 'credentials' ? $mobileActiveClasses : $mobileInactiveClasses }}">
            {{ __('portfolio.nav.credentials') }}
        </a>
        <a href="{{ route('home') }}#blog" data-target="blog" class="{{ $activeNav === 'blog' ? $mobileActiveClasses : $mobileInactiveClasses }}">
            {{ __('portfolio.nav.blog') }}
        </a>
        <a href="{{ route('home') }}#contact" data-target="contact" class="{{ $activeNav === 'contact' ? $mobileActiveClasses : $mobileInactiveClasses }}">
            {{ __('portfolio.nav.contact') }}
        </a>
        <button
            type="button"
            onclick="document.getElementById('mobile-menu')?.classList.add('hidden'); window.dispatchEvent(new CustomEvent('open-command-palette'))"
            class="mt-1 px-3.5 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/60 text-zinc-700 dark:text-zinc-200 text-xs font-mono font-medium flex items-center justify-between"
        >
            <span>{{ __('portfolio.cmd.trigger_label') }}</span>
            <span class="text-blue-600 dark:text-sky-400 font-semibold">⌘K</span>
        </button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }

        const sectionIds = ['home', 'about', 'work', 'credentials', 'blog', 'contact'];
        const isSinglePage = Boolean(document.getElementById('home') && document.getElementById('work'));

        const DESKTOP_ACTIVE = ['bg-zinc-950', 'text-white', 'dark:bg-zinc-50', 'dark:text-zinc-950', 'font-semibold'];
        const DESKTOP_INACTIVE = ['text-zinc-600', 'dark:text-zinc-400', 'hover:text-zinc-950', 'dark:hover:text-white', 'hover:bg-zinc-100', 'dark:hover:bg-zinc-900', 'font-medium'];

        const MOBILE_ACTIVE = ['bg-zinc-100', 'dark:bg-zinc-900', 'text-zinc-950', 'dark:text-white', 'font-semibold', 'border-l-2', 'border-zinc-950', 'dark:border-zinc-50'];
        const MOBILE_INACTIVE = ['text-zinc-600', 'dark:text-zinc-400', 'hover:text-zinc-950', 'dark:hover:text-white', 'hover:bg-zinc-50', 'dark:hover:bg-zinc-900/60', 'font-medium'];

        let activeSection = '{{ $activeNav }}';
        let isManualScrolling = false;
        let manualScrollTimer = null;

        function setActive(targetId) {
            if (!sectionIds.includes(targetId)) return;
            if (activeSection === targetId && document.querySelector(`.nav-spy-link[data-target="${targetId}"].bg-zinc-950`)) return;

            activeSection = targetId;

            document.querySelectorAll('.nav-spy-link').forEach(link => {
                const target = link.getAttribute('data-target');
                if (target === targetId) {
                    DESKTOP_INACTIVE.forEach(c => link.classList.remove(c));
                    DESKTOP_ACTIVE.forEach(c => link.classList.add(c));
                } else {
                    DESKTOP_ACTIVE.forEach(c => link.classList.remove(c));
                    DESKTOP_INACTIVE.forEach(c => link.classList.add(c));
                }
            });

            document.querySelectorAll('.mobile-spy-link').forEach(link => {
                const target = link.getAttribute('data-target');
                if (target === targetId) {
                    MOBILE_INACTIVE.forEach(c => link.classList.remove(c));
                    MOBILE_ACTIVE.forEach(c => link.classList.add(c));
                } else {
                    MOBILE_ACTIVE.forEach(c => link.classList.remove(c));
                    MOBILE_INACTIVE.forEach(c => link.classList.add(c));
                }
            });
        }

        function scrollToTarget(targetId) {
            const targetEl = document.getElementById(targetId);
            if (!targetEl) return false;

            isManualScrolling = true;
            setActive(targetId);

            if (menu && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
            }

            const navOffset = 76;
            const elementPosition = targetEl.getBoundingClientRect().top + window.pageYOffset;
            const offsetPosition = Math.max(0, elementPosition - navOffset);

            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });

            if (history.pushState) {
                history.pushState(null, '', '#' + targetId);
            }

            clearTimeout(manualScrollTimer);
            manualScrollTimer = setTimeout(() => {
                isManualScrolling = false;
            }, 850);

            return true;
        }

        document.addEventListener('click', (e) => {
            const anchor = e.target.closest('a[href*="#"]');
            if (!anchor) return;

            const href = anchor.getAttribute('href');
            const hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;

            const targetId = href.substring(hashIndex + 1);
            if (!sectionIds.includes(targetId)) return;

            const targetEl = document.getElementById(targetId);
            if (targetEl) {
                e.preventDefault();
                scrollToTarget(targetId);
            }
        });

        if (isSinglePage) {
            let scrollTicking = false;
            function onScroll() {
                if (isManualScrolling) return;

                const scrollY = window.pageYOffset || document.documentElement.scrollTop;
                const windowHeight = window.innerHeight;
                const documentHeight = document.documentElement.scrollHeight;

                if (scrollY + windowHeight >= documentHeight - 60) {
                    setActive('contact');
                    return;
                }

                if (scrollY < 120) {
                    setActive('home');
                    return;
                }

                const navOffset = 120;
                let current = 'home';

                for (const id of sectionIds) {
                    const el = document.getElementById(id);
                    if (el) {
                        const top = el.offsetTop - navOffset;
                        if (scrollY >= top) {
                            current = id;
                        }
                    }
                }

                setActive(current);
            }

            window.addEventListener('scroll', () => {
                if (!scrollTicking) {
                    window.requestAnimationFrame(() => {
                        onScroll();
                        scrollTicking = false;
                    });
                    scrollTicking = true;
                }
            }, { passive: true });

            if (window.location.hash) {
                const hashTarget = window.location.hash.substring(1);
                if (sectionIds.includes(hashTarget)) {
                    setTimeout(() => {
                        scrollToTarget(hashTarget);
                    }, 100);
                }
            }
        }
    });
</script>
