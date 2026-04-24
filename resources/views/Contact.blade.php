@extends('Layout')

@section('title', 'Contact | MyBlog')

@section('content')
    <section class="px-6 pb-16 pt-10 lg:px-8 lg:pb-24">
        <div class="mx-auto max-w-6xl">
            <div class="grid gap-8 lg:grid-cols-[0.95fr,1.05fr]">
                <div class="glass-panel luxury-border rounded-[2.3rem] px-7 py-10 sm:px-10">
                    <p class="section-label text-xs font-semibold uppercase text-cyan-200/70">Contact</p>
                    <h1 class="mt-5 font-display text-5xl font-semibold text-white md:text-6xl">Open a line with the team behind the product.</h1>
                    <p class="mt-6 text-base leading-8 text-slate-300">
                        Whether it is partnerships, editorial opportunities, or product feedback, the contact page now looks like it belongs to a serious digital brand.
                    </p>

                    <div class="mt-8 space-y-4 text-sm text-slate-300">
                        <div class="rounded-3xl border border-white/8 bg-white/5 px-5 py-4">hello@myblog.com</div>
                        <div class="rounded-3xl border border-white/8 bg-white/5 px-5 py-4">Yaounde, Cameroon</div>
                        <div class="rounded-3xl border border-white/8 bg-white/5 px-5 py-4">Mon to Fri, 9:00 AM to 6:00 PM</div>
                    </div>
                </div>

                <div class="glass-panel-soft rounded-[2.3rem] px-7 py-10 sm:px-10">
                    <p class="text-sm font-semibold uppercase tracking-[0.28em] text-slate-400">Quick message</p>
                    <form class="mt-8 space-y-5">
                        <input type="text" placeholder="Your name" class="field-shell w-full rounded-[1.5rem] px-5 py-4 text-white placeholder:text-slate-500">
                        <input type="email" placeholder="Your email" class="field-shell w-full rounded-[1.5rem] px-5 py-4 text-white placeholder:text-slate-500">
                        <textarea rows="6" placeholder="How can we help?" class="field-shell w-full rounded-[1.7rem] px-5 py-4 text-white placeholder:text-slate-500"></textarea>
                        <button type="submit" class="cta-primary rounded-full px-7 py-4 text-sm font-bold uppercase tracking-[0.2em] transition">
                            Send message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
