<x-layouts.app title="404 — Halaman Tidak Ditemukan">
    <section class="min-h-[72vh] flex flex-col items-center justify-center text-center px-4 py-24 swiss-grid-bg">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 font-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-zinc-600 dark:text-zinc-400 mb-6">
            <span class="w-1.5 h-1.5 bg-blue-600 dark:bg-sky-400"></span>
            <span>ERROR <span class="text-blue-600 dark:text-sky-400">404</span> // NOT FOUND</span>
        </div>

        <h1 class="text-4xl sm:text-6xl font-bold tracking-[-0.03em] text-zinc-950 dark:text-zinc-50">
            Halaman Tidak Ditemukan
        </h1>

        <p class="text-sm sm:text-base text-zinc-500 dark:text-zinc-400 max-w-md mt-4 leading-relaxed">
            Halaman atau tautan yang Anda cari mungkin telah dipindahkan, dihapus, atau belum dipublikasikan.
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-zinc-950 hover:bg-zinc-800 dark:bg-zinc-50 dark:hover:bg-zinc-200 text-white dark:text-zinc-950 font-semibold text-xs transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Beranda</span>
            </a>

            <button
                type="button"
                onclick="window.dispatchEvent(new CustomEvent('open-command-palette'))"
                class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-white dark:bg-[#09090B] border border-zinc-300 dark:border-zinc-700 hover:border-zinc-950 dark:hover:border-zinc-400 text-zinc-900 dark:text-zinc-100 font-semibold text-xs font-mono transition-colors cursor-pointer"
            >
                <span>{{ __('portfolio.cmd.trigger_label') }}</span>
                <span class="text-blue-600 dark:text-sky-400">⌘K</span>
            </button>
        </div>
    </section>
</x-layouts.app>
