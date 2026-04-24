<header class="sticky top-0 z-50 px-4 pt-4 sm:px-6 lg:px-8">
    <nav class="mx-auto max-w-7xl rounded-[1.75rem] border border-white/10 bg-slate-950/70 px-5 py-4 shadow-aura backdrop-blur-2xl">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-200 via-amber-300 to-cyan-300 text-sm font-extrabold text-slate-950 shadow-lg shadow-amber-200/20">
                    MB
                </span>
                <div>
                    <p class="font-display text-3xl font-semibold leading-none text-white">MyBlog</p>
                    <p class="mt-1 text-[0.68rem] uppercase tracking-[0.45em] text-slate-400">Editorial Suite</p>
                </div>
            </a>

            <div class="hidden items-center gap-2 md:flex">
                <a href="{{ route('home') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">Home</a>
                <a href="{{ route('posts.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">Stories</a>
                <a href="{{ url('/about') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">About</a>
                <a href="{{ url('/contact') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">Contact</a>
                <a href="{{ url('/users') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">Community</a>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                @auth
                    <a href="{{ route('posts.create') }}" class="cta-secondary rounded-full px-5 py-3 text-sm font-semibold transition">
                        New story
                    </a>
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="cta-primary rounded-full px-5 py-3 text-sm font-semibold transition">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-semibold text-slate-200 transition hover:text-white">Login</a>
                    <a href="{{ route('register') }}" class="cta-primary rounded-full px-5 py-3 text-sm font-semibold transition">
                        Get access
                    </a>
                @endauth
            </div>

            <button id="mobile-menu-btn"
                    class="inline-flex h-12 w-12 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-slate-200 transition hover:bg-white/10 md:hidden"
                    aria-label="Toggle menu"
                    aria-expanded="false">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path id="menu-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                    <path id="menu-close" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden pt-5 md:hidden">
            <div class="glass-panel-soft rounded-[1.5rem] p-4">
                <div class="grid gap-2">
                    <a href="{{ route('home') }}" class="rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/5">Home</a>
                    <a href="{{ route('posts.index') }}" class="rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/5">Stories</a>
                    <a href="{{ url('/about') }}" class="rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/5">About</a>
                    <a href="{{ url('/contact') }}" class="rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/5">Contact</a>
                    <a href="{{ url('/users') }}" class="rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/5">Community</a>
                </div>

                <div class="mt-4 grid gap-3 border-t border-white/10 pt-4">
                    @auth
                        <a href="{{ route('posts.create') }}" class="cta-secondary rounded-2xl px-4 py-3 text-center text-sm font-semibold transition">New story</a>
                        <a href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();"
                           class="cta-primary rounded-2xl px-4 py-3 text-center text-sm font-semibold transition">
                            Logout
                        </a>
                        <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="cta-secondary rounded-2xl px-4 py-3 text-center text-sm font-semibold transition">Login</a>
                        <a href="{{ route('register') }}" class="cta-primary rounded-2xl px-4 py-3 text-center text-sm font-semibold transition">Get access</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
