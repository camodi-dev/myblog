@extends('Layout')

@section('title', 'About | MyBlog')

@section('content')
    <section class="px-6 pb-16 pt-10 lg:px-8 lg:pb-24">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-8 lg:grid-cols-[1.1fr,0.9fr]">
                <div class="glass-panel luxury-border rounded-[2.3rem] px-7 py-10 sm:px-10">
                    <p class="section-label text-xs font-semibold uppercase text-amber-200/70">About the platform</p>
                    <h1 class="mt-5 font-display text-5xl font-semibold text-white md:text-6xl">A modern blog reimagined as a premium media product.</h1>
                    <p class="mt-6 max-w-2xl text-base leading-8 text-slate-300">
                        MyBlog is designed for thoughtful publishing, community engagement, and clean storytelling. The refreshed identity focuses on trust, elegance, and product maturity from the first click.
                    </p>
                </div>

                <div class="grid gap-8">
                    <div class="glass-panel-soft rounded-[2rem] px-7 py-8">
                        <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Positioning</p>
                        <p class="mt-4 text-lg leading-8 text-slate-200">
                            Less template, more flagship product. The goal is to make the project feel capital-backed, editorially confident, and built for growth.
                        </p>
                    </div>
                    <div class="glass-panel-soft rounded-[2rem] px-7 py-8">
                        <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Experience</p>
                        <p class="mt-4 text-lg leading-8 text-slate-200">
                            Premium palette, refined typography, strong spacing, and a consistent visual system across content, auth, and community pages.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
