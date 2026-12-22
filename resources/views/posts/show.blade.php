<x-layouts.app :title="$post->title . ' — Anang Muhamad Lutfi'">
    <article class="px-2 sm:px-6 lg:px-8 pt-20 sm:pt-24 pb-16 max-w-3xl mx-auto">
        
        <!-- Navigation Back Link -->
        <div class="mb-8">
            <a href="{{ route('home') }}#blog" class="inline-flex items-center gap-2 text-xs font-semibold text-zinc-500 hover:text-zinc-950 dark:text-zinc-400 dark:hover:text-white transition-colors group">
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Engineering Notes</span>
            </a>
        </div>

        <!-- Article Header -->
        <header class="mb-10 reveal-on-scroll">
            <div class="flex flex-wrap items-center gap-2 mb-4 text-xs font-mono">
                @foreach($post->categories as $category)
                    <span class="px-2.5 py-0.5 rounded bg-zinc-950 text-white dark:bg-zinc-100 dark:text-zinc-950 font-semibold">
                        {{ $category->name }}
                    </span>
                @endforeach
                
                @if($post->published_at)
                    <span class="text-zinc-400 dark:text-zinc-500">
                        &bull; {{ $post->published_at->format('d M Y') }}
                    </span>
                @endif

                <span class="text-zinc-400 dark:text-zinc-500">
                    &bull; {{ $post->reading_time }}
                </span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-[-0.025em] text-zinc-950 dark:text-zinc-50 leading-tight">
                {{ $post->title }}
            </h1>

            @if($post->excerpt)
                <p class="text-base sm:text-lg text-zinc-600 dark:text-zinc-300 mt-4 leading-relaxed font-normal border-l-2 border-zinc-950 dark:border-zinc-400 pl-4 py-1 italic bg-zinc-50 dark:bg-zinc-900/50 rounded-r-lg">
                    {{ $post->excerpt }}
                </p>
            @endif
        </header>

        <!-- Cover Image (If Uploaded) -->
        @if($post->cover_image_url)
            <div class="mb-10 rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800 aspect-video bg-zinc-100 dark:bg-zinc-900">
                <img src="{{ $post->cover_image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <!-- Article Body Content -->
        <div class="prose prose-zinc dark:prose-invert max-w-none text-zinc-700 dark:text-zinc-300 leading-relaxed text-sm sm:text-base space-y-6 pt-2 pb-12 border-b border-zinc-200 dark:border-zinc-800 whitespace-pre-line">
            {{ $post->content }}
        </div>

        <!-- Related Notes / Bottom Explore -->
        @if($relatedPosts->isNotEmpty())
            <div class="mt-12 pt-6">
                <h3 class="text-base font-bold text-zinc-950 dark:text-zinc-50 mb-5">
                    Catatan Arsitektur Terkait
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($relatedPosts as $rel)
                        <a href="{{ route('posts.show', $rel->slug) }}" class="p-5 rounded-xl bg-white dark:bg-[#09090B] border border-zinc-200 dark:border-zinc-800 hover:border-zinc-950 dark:hover:border-zinc-500 transition-colors block group">
                            <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300 font-medium">
                                {{ $rel->categories->first()?->name ?? 'Note' }}
                            </span>
                            <h4 class="text-sm font-bold text-zinc-950 dark:text-zinc-50 group-hover:underline underline-offset-4 mt-2 leading-snug">
                                {{ $rel->title }}
                            </h4>
                            <span class="text-[11px] font-mono text-zinc-400 mt-2 block">
                                {{ $rel->reading_time }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
</x-layouts.app>

