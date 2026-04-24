@extends('Layout')

@section('title', 'MyBlog | Premium Stories')

@section('content')
    <section class="px-6 pb-16 pt-10 lg:px-8 lg:pb-24">
        <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[1.2fr,0.8fr]">
            <div class="glass-panel luxury-border relative overflow-hidden rounded-[2.4rem] px-7 py-12 sm:px-10 lg:px-12 lg:py-16">
                <div class="hero-orb right-10 top-10 h-36 w-36 bg-amber-300/25"></div>
                <p class="section-label text-xs font-semibold uppercase text-amber-200/75">Luxury Editorial Platform</p>
                <h1 class="headline-balance mt-6 max-w-4xl font-display text-6xl font-semibold leading-[0.92] text-white md:text-7xl xl:text-[5.7rem]">
                    Stories engineered to feel like a billion-dollar brand.
                </h1>
                <p class="mt-8 max-w-2xl text-lg leading-8 text-slate-300 md:text-xl">
                    MyBlog now reads like a modern media company: cinematic visuals, elegant contrast, elevated typography, and a product-first experience from homepage to publishing flow.
                </p>

                <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                    <a href="#latest" class="cta-primary inline-flex items-center justify-center rounded-full px-7 py-4 text-sm font-bold uppercase tracking-[0.2em] transition">
                        Explore stories
                    </a>
                    @auth
                        <a href="{{ route('posts.create') }}" class="cta-secondary inline-flex items-center justify-center rounded-full px-7 py-4 text-sm font-bold uppercase tracking-[0.2em] transition">
                            Publish now
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="cta-secondary inline-flex items-center justify-center rounded-full px-7 py-4 text-sm font-bold uppercase tracking-[0.2em] transition">
                            Create account
                        </a>
                    @endauth
                </div>

                <div class="mt-12 grid gap-4 md:grid-cols-3">
                    <div class="data-pill rounded-3xl px-5 py-5">
                        <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Design</p>
                        <p class="mt-3 text-2xl font-semibold text-white">C-suite polish</p>
                        <p class="mt-2 text-sm leading-6 text-slate-400">A sharper visual identity with depth, contrast, and premium motion-ready composition.</p>
                    </div>
                    <div class="data-pill rounded-3xl px-5 py-5">
                        <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Content</p>
                        <p class="mt-3 text-2xl font-semibold text-white">Built to publish</p>
                        <p class="mt-2 text-sm leading-6 text-slate-400">Home, listing, reading, writing, and auth flows all feel connected and intentional.</p>
                    </div>
                    <div class="data-pill rounded-3xl px-5 py-5">
                        <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Signal</p>
                        <p class="mt-3 text-2xl font-semibold text-white">Trust at first sight</p>
                        <p class="mt-2 text-sm leading-6 text-slate-400">The new visual system makes the project look funded, fast-moving, and mature.</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-8">
                <div class="glass-panel-soft rounded-[2rem] px-7 py-8">
                    <p class="section-label text-xs font-semibold uppercase text-cyan-200/70">Product signal</p>
                    <h2 class="mt-4 font-display text-4xl font-semibold text-white">The new standard for digital publishing.</h2>
                    <p class="mt-4 text-sm leading-7 text-slate-300">
                        The refreshed experience blends editorial elegance with product confidence, so every user touchpoint feels elevated rather than templated.
                    </p>
                </div>

                <div class="glass-panel-soft rounded-[2rem] px-7 py-8">
                    <p class="text-sm uppercase tracking-[0.35em] text-slate-500">What changed</p>
                    <div class="mt-5 grid gap-4">
                        <div class="rounded-3xl border border-white/8 bg-white/5 px-5 py-4">
                            <p class="text-white">A new navy-and-gold palette replaces the generic dark theme.</p>
                        </div>
                        <div class="rounded-3xl border border-white/8 bg-white/5 px-5 py-4">
                            <p class="text-white">Typography now feels editorial and premium, not boilerplate.</p>
                        </div>
                        <div class="rounded-3xl border border-white/8 bg-white/5 px-5 py-4">
                            <p class="text-white">Every page now shares the same high-end product language.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="latest" class="px-6 py-12 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="section-label text-xs font-semibold uppercase text-amber-200/75">Latest stories</p>
                    <h2 class="mt-4 font-display text-5xl font-semibold text-white">Recently published</h2>
                </div>
                <a href="{{ route('posts.index') }}" class="text-sm font-semibold uppercase tracking-[0.28em] text-slate-300 transition hover:text-white">
                    View all stories
                </a>
            </div>

            @if ($latestPosts->isNotEmpty())
                <div class="mt-12 grid gap-8 lg:grid-cols-3">
                    @foreach ($latestPosts as $post)
                        <article class="glass-panel-soft group rounded-[2rem] p-6 transition duration-300 hover:-translate-y-1 hover:border-white/15">
                            <div class="rounded-[1.7rem] bg-gradient-to-br from-amber-200/15 via-cyan-300/10 to-slate-900 px-6 py-8">
                                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-amber-100/70">Story</p>
                                <h3 class="mt-5 font-display text-4xl font-semibold leading-tight text-white">
                                    {{ $post->title }}
                                </h3>
                            </div>
                            <p class="mt-6 line-clamp-4 text-sm leading-7 text-slate-300">
                                {{ \Illuminate\Support\Str::limit($post->content, 170) }}
                            </p>
                            <div class="mt-6 flex flex-wrap gap-3 text-xs uppercase tracking-[0.22em] text-slate-500">
                                <span>{{ optional($post->author)->name ?? 'Unknown author' }}</span>
                                <span>{{ $post->likes_count }} likes</span>
                                <span>{{ $post->comments_count }} comments</span>
                            </div>
                            <a href="{{ route('posts.show', $post) }}" class="mt-7 inline-flex items-center text-sm font-semibold text-amber-200 transition hover:text-white">
                                Read full story
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="glass-panel-soft mt-12 rounded-[2rem] px-8 py-16 text-center">
                    <h3 class="font-display text-4xl font-semibold text-white">No stories are live yet</h3>
                    <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-slate-300">
                        The design is ready. As soon as a post is published, the editorial feed will populate here with the new premium presentation.
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
