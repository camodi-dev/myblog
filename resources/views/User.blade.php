@extends('Layout')

@section('title', 'Community | MyBlog')

@section('content')
    <section class="px-6 pb-16 pt-10 lg:px-8 lg:pb-24">
        <div class="mx-auto max-w-7xl">
            <div class="glass-panel luxury-border rounded-[2.3rem] px-7 py-10 sm:px-10">
                <div class="max-w-3xl">
                    <p class="section-label text-xs font-semibold uppercase text-amber-200/70">Community</p>
                    <h1 class="mt-5 font-display text-5xl font-semibold text-white md:text-6xl">The people building the conversation.</h1>
                    <p class="mt-5 text-base leading-8 text-slate-300">
                        This member directory now matches the upgraded product: cleaner hierarchy, more confidence, and a stronger sense of platform credibility.
                    </p>
                </div>

                <div class="mt-10 overflow-hidden rounded-[2rem] border border-white/10">
                    <table class="min-w-full divide-y divide-white/10">
                        <thead class="bg-white/5">
                            <tr class="text-left text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">
                                <th class="px-6 py-5">ID</th>
                                <th class="px-6 py-5">Member</th>
                                <th class="px-6 py-5">Email</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5 bg-slate-950/35 text-sm text-slate-200">
                            @forelse ($users as $user)
                                <tr class="transition hover:bg-white/[0.03]">
                                    <td class="px-6 py-5 text-slate-400">{{ $user['id'] }}</td>
                                    <td class="px-6 py-5 font-semibold text-white">{{ $user['name'] }}</td>
                                    <td class="px-6 py-5">{{ $user['email'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-slate-400">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
