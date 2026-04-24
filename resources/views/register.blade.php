@extends('Layout')

@section('title', 'Register | MyBlog')

@section('content')
    <section class="px-6 pb-16 pt-10 lg:px-8 lg:pb-24">
        <div class="mx-auto grid max-w-6xl gap-8 lg:grid-cols-[0.95fr,1.05fr]">
            <div class="glass-panel-soft rounded-[2.2rem] px-7 py-10 sm:px-10">
                <p class="section-label text-xs font-semibold uppercase text-cyan-200/70">Membership</p>
                <h1 class="mt-5 font-display text-5xl font-semibold text-white">Create your account.</h1>
                <p class="mt-5 text-base leading-8 text-slate-300">
                    Join the publishing platform with a registration flow that now feels polished, premium, and brand-consistent.
                </p>
            </div>

            <div class="glass-panel luxury-border rounded-[2.2rem] px-7 py-10 sm:px-10">
                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Full name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="field-shell mt-3 w-full rounded-[1.5rem] px-5 py-4 text-white placeholder:text-slate-500"
                            placeholder="Jane Doe"
                            required
                        >
                        @error('name')
                            <span class="mt-2 block text-sm text-red-300">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="field-shell mt-3 w-full rounded-[1.5rem] px-5 py-4 text-white placeholder:text-slate-500"
                            placeholder="jane@example.com"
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
                            placeholder="Minimum 8 characters"
                            required
                        >
                        @error('password')
                            <span class="mt-2 block text-sm text-red-300">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Confirm password</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="field-shell mt-3 w-full rounded-[1.5rem] px-5 py-4 text-white placeholder:text-slate-500"
                            placeholder="Repeat your password"
                            required
                        >
                    </div>

                    <button type="submit" class="cta-primary w-full rounded-full px-7 py-4 text-sm font-bold uppercase tracking-[0.2em] transition">
                        Create account
                    </button>
                </form>

                <p class="mt-6 text-sm text-slate-400">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-semibold text-amber-200 transition hover:text-white">Login here</a>
                </p>
            </div>
        </div>
    </section>
@endsection
