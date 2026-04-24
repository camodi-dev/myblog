@extends('Layout')

@section('title', 'Stories | MyBlog')

@section('content')
    <section class="px-6 pb-16 pt-10 lg:px-8 lg:pb-24">
        <div class="mx-auto max-w-7xl">
            <div class="glass-panel luxury-border rounded-[2.3rem] px-7 py-10 sm:px-10">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl">
                        <p class="section-label text-xs font-semibold uppercase text-amber-200/70">Story archive</p>
                        <h1 class="mt-5 font-display text-5xl font-semibold text-white md:text-6xl">A premium library of published ideas.</h1>
                        <p class="mt-5 max-w-2xl text-base leading-8 text-slate-300">
                            Discover the full collection of articles with cleaner hierarchy, stronger readability, and a visual rhythm that feels like a serious product.
                        </p>
                    </div>

                    @auth
                        <a href="{{ route('posts.create') }}" class="cta-primary inline-flex items-center justify-center rounded-full px-7 py-4 text-sm font-bold uppercase tracking-[0.2em] transition">
                            Write a story
                        </a>
                    @endauth
                </div>
            </div>

            @if ($posts->count())
                <div class="mt-10 grid gap-8 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($posts as $post)
                        <article class="glass-panel-soft rounded-[2rem] p-6 transition duration-300 hover:-translate-y-1 hover:border-white/15">
                            <div class="rounded-[1.6rem] bg-gradient-to-br from-slate-800 via-slate-900 to-cyan-300/10 px-6 py-8">
                                <p class="text-xs uppercase tracking-[0.35em] text-cyan-200/65">Published</p>
                                <h2 class="mt-4 font-display text-4xl font-semibold leading-tight text-white">
                                    <a href="{{ route('posts.show', $post) }}" class="transition hover:text-amber-200">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                            </div>

                            <p class="mt-6 text-sm leading-7 text-slate-300">
                                {{ \Illuminate\Support\Str::limit($post->content, 180) }}
                            </p>

                            <div class="mt-6 flex flex-wrap gap-3 text-xs uppercase tracking-[0.22em] text-slate-500">
                                <span>{{ optional($post->author)->name ?? 'Unknown author' }}</span>
                                <span>{{ $post->likes_count }} likes</span>
                                <span>{{ $post->comments_count }} comments</span>
                            </div>

                            <a href="{{ route('posts.show', $post) }}" class="mt-7 inline-flex items-center text-sm font-semibold text-amber-200 transition hover:text-white">
                                Open article
                            </a>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10 rounded-[1.5rem] border border-white/10 bg-slate-950/40 px-5 py-5">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="glass-panel-soft mt-10 rounded-[2rem] px-8 py-16 text-center">
                    <h2 class="font-display text-4xl font-semibold text-white">No published posts found</h2>
                    <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-slate-300">
                        This archive will automatically fill with every published article. The design system is already prepared for the full catalog.
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
