@extends('Layout')

@section('title', $post->title . ' | MyBlog')

@section('content')
    <section class="px-6 pb-16 pt-10 lg:px-8 lg:pb-24">
        <div class="mx-auto max-w-5xl">
            <a href="{{ route('posts.index') }}" class="text-sm font-semibold uppercase tracking-[0.28em] text-slate-300 transition hover:text-white">
                Back to stories
            </a>

            <article class="glass-panel luxury-border mt-6 rounded-[2.4rem] px-7 py-10 sm:px-10 lg:px-12 lg:py-14">
                <div class="flex flex-wrap gap-3 text-xs uppercase tracking-[0.24em] text-slate-400">
                    <span>{{ optional($post->author)->name ?? 'Unknown author' }}</span>
                    <span>{{ $post->created_at->format('M d, Y') }}</span>
                    <span>{{ $post->likes_count }} likes</span>
                    <span>{{ $post->comments_count }} comments</span>
                </div>

                <h1 class="headline-balance mt-6 font-display text-5xl font-semibold leading-tight text-white md:text-6xl">
                    {{ $post->title }}
                </h1>

                <div class="prose-rich mt-10 whitespace-pre-line text-lg leading-9">
                    {{ $post->content }}
                </div>

                <div class="mt-10 flex flex-wrap items-center gap-4 border-t border-white/10 pt-8">
                    @auth
                        <form method="POST" action="{{ route('posts.like', $post) }}">
                            @csrf
                            <button type="submit" class="{{ $hasLiked ? 'cta-primary text-slate-950' : 'cta-secondary text-white' }} rounded-full px-6 py-3 text-sm font-semibold transition">
                                {{ $hasLiked ? 'Unlike story' : 'Like story' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="cta-secondary rounded-full px-6 py-3 text-sm font-semibold transition">
                            Login to like
                        </a>
                    @endauth
                </div>
            </article>

            <section class="glass-panel-soft mt-10 rounded-[2.3rem] px-7 py-10 sm:px-10">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="section-label text-xs font-semibold uppercase text-cyan-200/70">Conversation</p>
                        <h2 class="mt-3 font-display text-4xl font-semibold text-white">Reader comments</h2>
                    </div>
                    <p class="text-sm text-slate-400">{{ $post->comments_count }} total</p>
                </div>

                @auth
                    <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="mt-8">
                        @csrf
                        <label for="content" class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Leave a comment</label>
                        <textarea
                            id="content"
                            name="content"
                            rows="5"
                            class="field-shell mt-3 w-full rounded-[1.8rem] px-5 py-4 text-white placeholder:text-slate-500"
                            placeholder="Share a smart take on this story..."
                        >{{ old('content') }}</textarea>
                        @error('content')
                            <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="cta-primary mt-4 rounded-full px-6 py-3 text-sm font-semibold transition">
                            Post comment
                        </button>
                    </form>
                @else
                    <div class="mt-8 rounded-[1.7rem] border border-white/8 bg-slate-950/50 px-6 py-5 text-sm text-slate-300">
                        <a href="{{ route('login') }}" class="font-semibold text-amber-200 transition hover:text-white">Login</a>
                        to join the discussion.
                    </div>
                @endauth

                <div class="mt-10 space-y-5">
                    @forelse ($post->comments->sortByDesc('created_at') as $comment)
                        <article class="rounded-[1.8rem] border border-white/8 bg-slate-950/55 px-6 py-5">
                            <div class="flex flex-wrap items-center gap-3 text-xs uppercase tracking-[0.22em] text-slate-500">
                                <span class="text-sm font-semibold normal-case tracking-normal text-white">
                                    {{ optional($comment->author)->name ?? 'Anonymous' }}
                                </span>
                                <span>{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-4 whitespace-pre-line text-sm leading-7 text-slate-300">{{ $comment->content }}</p>
                        </article>
                    @empty
                        <div class="rounded-[1.8rem] border border-dashed border-white/10 px-6 py-10 text-center text-sm text-slate-400">
                            No comments yet. Be the first reader to add perspective.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </section>
@endsection
