@extends('Layout')

@section('title', 'Login | MyBlog')

@section('content')
    <section class="px-6 pb-16 pt-10 lg:px-8 lg:pb-24">
        <div class="mx-auto grid max-w-6xl gap-8 lg:grid-cols-[0.95fr,1.05fr]">
            <div class="glass-panel-soft rounded-[2.2rem] px-7 py-10 sm:px-10">
                <p class="section-label text-xs font-semibold uppercase text-amber-200/70">Welcome back</p>
                <h1 class="mt-5 font-display text-5xl font-semibold text-white">Access the publishing desk.</h1>
                <p class="mt-5 text-base leading-8 text-slate-300">
                    Sign in to write stories, engage with readers, and manage your place inside the upgraded MyBlog experience.
                </p>
            </div>

            <div class="glass-panel luxury-border rounded-[2.2rem] px-7 py-10 sm:px-10">
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="field-shell mt-3 w-full rounded-[1.5rem] px-5 py-4 text-white placeholder:text-slate-500"
                            placeholder="your@email.com"
                            required
                        >
                        @error('email')
                            <span class="mt-2 block text-sm text-red-300">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="field-shell mt-3 w-full rounded-[1.5rem] px-5 py-4 text-white placeholder:text-slate-500"
                            placeholder="Your password"
                            required
                        >
                        @error('password')
                            <span class="mt-2 block text-sm text-red-300">{{ $message }}</span>
                        @enderror
                    </div>

                    <label for="remember" class="flex items-center gap-3 text-sm text-slate-400">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            class="h-4 w-4 rounded border-white/10 bg-slate-950 accent-amber-300"
                        >
                        Remember me
                    </label>

                    <button type="submit" class="cta-primary w-full rounded-full px-7 py-4 text-sm font-bold uppercase tracking-[0.2em] transition">
                        Login
                    </button>
                </form>

                <p class="mt-6 text-sm text-slate-400">
                    Need an account?
                    <a href="{{ route('register') }}" class="font-semibold text-amber-200 transition hover:text-white">Register here</a>
                </p>
            </div>
        </div>
    </section>
@endsection
