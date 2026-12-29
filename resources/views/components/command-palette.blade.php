@props(['profile' => null])

@php
    $cmdProjects = \App\Models\Project::query()
        ->published()
        ->orderByDesc('is_featured')
        ->orderBy('sort_order', 'asc')
        ->get(['slug', 'title_id', 'title_en', 'role_id', 'role_en']);

    $cmdEmail = $profile?->email_public ?? 'ananglutfi2003@gmail.com';
    $switchLocale = app()->getLocale() === 'id' ? 'en' : 'id';

    $paletteItems = [
        [
            'group' => __('portfolio.cmd.group_nav'),
            'label' => __('portfolio.nav.home'),
            'meta' => '#home',
            'type' => 'link',
            'url' => route('home').'#home',
            'icon' => 'home',
        ],
        [
            'group' => __('portfolio.cmd.group_nav'),
            'label' => __('portfolio.nav.about'),
            'meta' => '#about',
            'type' => 'link',
            'url' => route('home').'#about',
            'icon' => 'layers',
        ],
        [
            'group' => __('portfolio.cmd.group_nav'),
            'label' => __('portfolio.nav.work'),
            'meta' => '#work',
            'type' => 'link',
            'url' => route('home').'#work',
            'icon' => 'briefcase',
        ],
        [
            'group' => __('portfolio.cmd.group_nav'),
            'label' => __('portfolio.nav.credentials'),
            'meta' => '#credentials',
            'type' => 'link',
            'url' => route('home').'#credentials',
            'icon' => 'shield',
        ],
        [
            'group' => __('portfolio.cmd.group_nav'),
            'label' => __('portfolio.nav.blog'),
            'meta' => '#blog',
            'type' => 'link',
            'url' => route('home').'#blog',
            'icon' => 'book',
        ],
        [
            'group' => __('portfolio.cmd.group_nav'),
            'label' => __('portfolio.nav.contact'),
            'meta' => '#contact',
            'type' => 'link',
            'url' => route('home').'#contact',
            'icon' => 'mail',
        ],
    ];

    foreach ($cmdProjects as $p) {
        $paletteItems[] = [
            'group' => __('portfolio.cmd.group_projects'),
            'label' => $p->title,
            'meta' => $p->role ?: 'Case Study',
            'type' => 'link',
            'url' => route('projects.show', $p->slug),
            'icon' => 'arrow-up-right',
        ];
    }

    $paletteItems[] = [
        'group' => __('portfolio.cmd.group_actions'),
        'label' => __('portfolio.cmd.action_view_cv'),
        'meta' => '/cv/view',
        'type' => 'link',
        'url' => route('cv.view'),
        'icon' => 'file',
    ];
    if ($profile?->cv_file_path) {
        $paletteItems[] = [
            'group' => __('portfolio.cmd.group_actions'),
            'label' => __('portfolio.cmd.action_download_cv'),
            'meta' => 'PDF',
            'type' => 'download',
            'url' => route('cv.download'),
            'icon' => 'download',
        ];
    }
    $paletteItems[] = [
        'group' => __('portfolio.cmd.group_actions'),
        'label' => __('portfolio.cmd.action_copy_email'),
        'meta' => $cmdEmail,
        'type' => 'copy',
        'value' => $cmdEmail,
        'icon' => 'copy',
    ];
    $paletteItems[] = [
        'group' => __('portfolio.cmd.group_actions'),
        'label' => __('portfolio.cmd.action_toggle_theme'),
        'meta' => 'Light / Dark',
        'type' => 'theme',
        'icon' => 'sun-moon',
    ];
    $paletteItems[] = [
        'group' => __('portfolio.cmd.group_actions'),
        'label' => __('portfolio.cmd.action_switch_lang'),
        'meta' => strtoupper($switchLocale),
        'type' => 'link',
        'url' => route('locale.switch', $switchLocale),
        'icon' => 'globe',
    ];
@endphp

<div
    x-data="{
        open: false,
        query: '',
        activeIndex: 0,
        toastMessage: '',
        items: @js($paletteItems),
        get filteredItems() {
            const q = this.query.trim().toLowerCase();
            if (!q) return this.items;
            return this.items.filter(item =>
                item.label.toLowerCase().includes(q) ||
                item.group.toLowerCase().includes(q) ||
                (item.meta && item.meta.toLowerCase().includes(q))
            );
        },
        get groupedItems() {
            const groups = [];
            const map = new Map();
            this.filteredItems.forEach((item, flatIndex) => {
                if (!map.has(item.group)) {
                    const entry = { name: item.group, items: [] };
                    map.set(item.group, entry);
                    groups.push(entry);
                }
                map.get(item.group).items.push({ ...item, flatIndex });
            });
            return groups;
        },
        openPalette() {
            this.open = true;
            this.query = '';
            this.activeIndex = 0;
            document.body.classList.add('overflow-hidden');
            this.$nextTick(() => this.$refs.cmdInput?.focus());
        },
        closePalette() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
        },
        moveDown() {
            if (!this.filteredItems.length) return;
            this.activeIndex = (this.activeIndex + 1) % this.filteredItems.length;
            this.scrollActiveIntoView();
        },
        moveUp() {
            if (!this.filteredItems.length) return;
            this.activeIndex = (this.activeIndex - 1 + this.filteredItems.length) % this.filteredItems.length;
            this.scrollActiveIntoView();
        },
        scrollActiveIntoView() {
            this.$nextTick(() => {
                const el = this.$el.querySelector(`[data-cmd-index='${this.activeIndex}']`);
                if (el) el.scrollIntoView({ block: 'nearest' });
            });
        },
        execute(item) {
            if (!item) return;
            if (item.type === 'link') {
                this.closePalette();
                window.location.href = item.url;
            } else if (item.type === 'download') {
                this.closePalette();
                window.open(item.url, '_blank', 'noopener');
            } else if (item.type === 'copy') {
                this.copyText(item.value);
                this.closePalette();
            } else if (item.type === 'theme') {
                if (typeof toggleTheme === 'function') toggleTheme();
                this.closePalette();
            }
        },
        copyText(text) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).catch(() => {});
            } else {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
            }
            this.toastMessage = '{{ __('portfolio.contact.copied') }}: ' + text;
            setTimeout(() => { this.toastMessage = ''; }, 2400);
        }
    }"
    x-on:keydown.window="
        if ((($event.metaKey || $event.ctrlKey) && $event.key.toLowerCase() === 'k')) {
            $event.preventDefault();
            open ? closePalette() : openPalette();
        } else if (open && $event.key === 'Escape') {
            $event.preventDefault();
            closePalette();
        }
    "
    x-on:open-command-palette.window="openPalette()"
>
    <!-- Command Palette Modal Overlay -->
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[120] bg-zinc-950/60 backdrop-blur-xs flex items-start justify-center pt-[12vh] px-4"
        @click.self="closePalette()"
        style="display: none;"
        role="dialog"
        aria-modal="true"
        aria-label="{{ __('portfolio.cmd.trigger_label') }}"
    >
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
            class="w-full max-w-xl rounded-2xl bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800 shadow-2xl overflow-hidden"
            @click.stop
        >
            <!-- Search Header -->
            <div class="flex items-center gap-3 px-4 py-3.5 border-b border-zinc-200 dark:border-zinc-800">
                <svg class="w-4 h-4 text-blue-600 dark:text-sky-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                </svg>
                <input
                    x-ref="cmdInput"
                    x-model="query"
                    @input="activeIndex = 0"
                    @keydown.down.prevent="moveDown()"
                    @keydown.up.prevent="moveUp()"
                    @keydown.enter.prevent="execute(filteredItems[activeIndex])"
                    type="text"
                    placeholder="{{ __('portfolio.cmd.placeholder') }}"
                    class="w-full bg-transparent text-sm text-zinc-950 dark:text-zinc-50 placeholder-zinc-400 dark:placeholder-zinc-500 focus:outline-hidden"
                    autocomplete="off"
                />
                <button
                    type="button"
                    @click="closePalette()"
                    class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 text-zinc-500 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white cursor-pointer"
                >
                    ESC
                </button>
            </div>

            <!-- Results List -->
            <div class="max-h-[55vh] overflow-y-auto p-2">
                <template x-if="filteredItems.length === 0">
                    <div class="py-10 text-center text-xs font-mono text-zinc-400 dark:text-zinc-500">
                        {{ __('portfolio.cmd.no_results') }}
                    </div>
                </template>

                <template x-for="group in groupedItems" :key="group.name">
                    <div class="mb-2 last:mb-0">
                        <div class="px-3 py-1.5 text-[10px] font-mono uppercase tracking-[0.14em] text-zinc-400 dark:text-zinc-500 font-semibold" x-text="group.name"></div>
                        <template x-for="item in group.items" :key="item.group + '-' + item.label">
                            <button
                                type="button"
                                :data-cmd-index="item.flatIndex"
                                @mouseenter="activeIndex = item.flatIndex"
                                @click="execute(item)"
                                :class="activeIndex === item.flatIndex
                                    ? 'bg-zinc-100 dark:bg-zinc-900 text-zinc-950 dark:text-white border-l-2 border-blue-600 dark:border-sky-400'
                                    : 'text-zinc-700 dark:text-zinc-300 border-l-2 border-transparent hover:bg-zinc-50 dark:hover:bg-zinc-900/60'"
                                class="w-full px-3 py-2.5 rounded-r-lg flex items-center justify-between gap-3 text-left text-xs transition-colors cursor-pointer"
                            >
                                <span class="flex items-center gap-2.5 min-w-0">
                                    <span class="font-mono text-[10px]" :class="activeIndex === item.flatIndex ? 'text-blue-600 dark:text-sky-400' : 'text-zinc-400'">
                                        <span x-show="item.type === 'link'">→</span>
                                        <span x-show="item.type === 'download'">↓</span>
                                        <span x-show="item.type === 'copy'">⌘</span>
                                        <span x-show="item.type === 'theme'">◐</span>
                                    </span>
                                    <span class="font-medium truncate" x-text="item.label"></span>
                                </span>
                                <span class="text-[10px] font-mono text-zinc-400 dark:text-zinc-500 truncate max-w-[160px] shrink-0" x-text="item.meta"></span>
                            </button>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Footer Hints -->
            <div class="px-4 py-2.5 bg-zinc-50 dark:bg-zinc-900/60 border-t border-zinc-200 dark:border-zinc-800 flex items-center justify-between text-[10px] font-mono text-zinc-500 dark:text-zinc-400">
                <span>{{ __('portfolio.cmd.shortcut_hint') }}</span>
                <span class="text-blue-600 dark:text-sky-400 font-semibold">CTRL+K</span>
            </div>
        </div>
    </div>

    <!-- Floating Inline Copy Toast -->
    <div
        x-show="toastMessage"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-6 right-6 z-[130] px-4 py-2.5 rounded-lg bg-zinc-950 dark:bg-zinc-50 text-white dark:text-zinc-950 text-xs font-mono shadow-xl flex items-center gap-2 border border-zinc-800 dark:border-zinc-200"
        style="display: none;"
    >
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 dark:bg-emerald-600"></span>
        <span x-text="toastMessage"></span>
    </div>
</div>
