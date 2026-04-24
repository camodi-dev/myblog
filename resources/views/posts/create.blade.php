@extends('Layout')

@section('title', 'Write a Story | MyBlog')

@section('content')
    <section class="px-6 pb-16 pt-10 lg:px-8 lg:pb-24">
        <div class="mx-auto max-w-5xl">
            <div class="glass-panel luxury-border rounded-[2.3rem] px-7 py-10 sm:px-10 lg:px-12">
                <div class="max-w-3xl">
                    <p class="section-label text-xs font-semibold uppercase text-amber-200/70">Publishing desk</p>
                    <h1 class="mt-5 font-display text-5xl font-semibold text-white md:text-6xl">Create a story that looks ready for the front page.</h1>
                    <p class="mt-5 text-base leading-8 text-slate-300">
                        The editor has been redesigned to feel deliberate and premium, so the act of publishing matches the quality of the new brand.
                    </p>
                </div>

                <form method="POST" action="{{ route('posts.store') }}" class="mt-10 space-y-8">
                    @csrf

                    <div>
                        <label for="title" class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Story title</label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title') }}"
                            class="field-shell mt-3 w-full rounded-[1.7rem] px-5 py-4 text-white placeholder:text-slate-500"
                            placeholder="Give your article a sharp headline"
                            required
                        >
                        @error('title')
                            <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="content" class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Story body</label>
                        <textarea
                            id="content"
                            name="content"
                            rows="14"
                            class="field-shell mt-3 w-full rounded-[1.9rem] px-5 py-4 text-white placeholder:text-slate-500"
                            placeholder="Write the full story here..."
                            required
                        >{{ old('content') }}</textarea>
                        @error('content')
                            <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-4 sm:flex-row">
                        <button type="submit" class="cta-primary rounded-full px-7 py-4 text-sm font-bold uppercase tracking-[0.2em] transition">
                            Publish story
                        </button>
                        <a href="{{ route('posts.index') }}" class="cta-secondary inline-flex items-center justify-center rounded-full px-7 py-4 text-sm font-bold uppercase tracking-[0.2em] transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
