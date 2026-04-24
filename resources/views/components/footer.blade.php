<footer class="px-6 pb-10 pt-20 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <div class="glass-panel luxury-border rounded-[2rem] px-6 py-10 md:px-10">
            <div class="grid gap-10 lg:grid-cols-[1.4fr,0.8fr,0.8fr,1fr]">
                <div>
                    <p class="section-label text-xs font-semibold uppercase text-amber-200/70">MyBlog</p>
                    <h2 class="mt-4 max-w-sm font-display text-4xl font-semibold text-white">
                        Built to make every story feel investment grade.
                    </h2>
                    <p class="mt-4 max-w-md text-sm leading-7 text-slate-300">
                        Editorial publishing, community interaction, and premium storytelling in one refined experience.
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">Explore</p>
                    <div class="mt-4 grid gap-3 text-sm text-slate-300">
                        <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
                        <a href="{{ route('posts.index') }}" class="transition hover:text-white">Stories</a>
                        <a href="{{ url('/about') }}" class="transition hover:text-white">About</a>
                        <a href="{{ url('/contact') }}" class="transition hover:text-white">Contact</a>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">Platform</p>
                    <div class="mt-4 grid gap-3 text-sm text-slate-300">
                        <span>Fast publishing</span>
                        <span>Reader comments</span>
                        <span>Post likes</span>
                        <span>User discovery</span>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">Newsletter</p>
                    <form class="mt-4 space-y-3">
                        <input
                            type="email"
                            placeholder="your@email.com"
                            class="field-shell w-full rounded-2xl px-4 py-3 text-sm text-white placeholder:text-slate-500"
                        >
                        <button type="submit" class="cta-primary w-full rounded-2xl px-4 py-3 text-sm font-semibold transition">
                            Join the private digest
                        </button>
                    </form>
                    <p class="mt-3 text-xs text-slate-500">Monthly notes. Zero noise.</p>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-4 border-t border-white/10 pt-6 text-sm text-slate-400 md:flex-row md:items-center md:justify-between">
                <p>&copy; 2026 MyBlog. Crafted for a premium publishing experience.</p>
                <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="font-medium text-slate-200 transition hover:text-white">
                    Back to top
                </button>
            </div>
        </div>
    </div>
</footer>
