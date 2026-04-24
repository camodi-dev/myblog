<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyBlog')</title>
    <meta name="description" content="@yield('meta_description', 'A refined publishing platform for modern stories, ideas, and commentary.')">
    <meta name="author" content="MyBlog">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <script>
        window.tailwind = window.tailwind || {};
        window.tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Manrope', 'sans-serif'],
                        display: ['Cormorant Garamond', 'serif'],
                    },
                    boxShadow: {
                        aura: '0 30px 80px rgba(11, 17, 32, 0.45)',
                    },
                    colors: {
                        night: '#07111f',
                        ink: '#0d1b2a',
                        mist: '#d8e2f0',
                        gold: '#d6b36a',
                        cyan: '#7bdff2',
                    },
                },
            },
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            --bg-top: #06101d;
            --bg-bottom: #091a2f;
            --panel: rgba(10, 20, 37, 0.78);
            --panel-strong: rgba(8, 16, 29, 0.92);
            --border: rgba(255, 255, 255, 0.11);
            --border-soft: rgba(255, 255, 255, 0.07);
            --text-main: #f4f7fb;
            --text-muted: #9db0c7;
            --accent: #d6b36a;
            --accent-2: #7bdff2;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(123, 223, 242, 0.16), transparent 30%),
                radial-gradient(circle at 80% 10%, rgba(214, 179, 106, 0.18), transparent 28%),
                linear-gradient(180deg, var(--bg-top) 0%, var(--bg-bottom) 42%, #050b13 100%);
            color: var(--text-main);
            min-height: 100vh;
        }

        .site-shell::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
            background-size: 80px 80px;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.7), transparent 92%);
            opacity: 0.4;
        }

        .glass-panel {
            background: linear-gradient(180deg, rgba(12, 23, 40, 0.9), rgba(8, 16, 29, 0.78));
            border: 1px solid var(--border);
            box-shadow: 0 32px 80px rgba(3, 8, 18, 0.45);
            backdrop-filter: blur(20px);
        }

        .glass-panel-soft {
            background: var(--panel);
            border: 1px solid var(--border-soft);
            backdrop-filter: blur(16px);
        }

        .luxury-border {
            position: relative;
        }

        .luxury-border::before {
            content: '';
            position: absolute;
            inset: 0;
            padding: 1px;
            border-radius: inherit;
            background: linear-gradient(135deg, rgba(214, 179, 106, 0.45), rgba(123, 223, 242, 0.18), rgba(255, 255, 255, 0.06));
            -webkit-mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        .hero-orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(26px);
            opacity: 0.55;
            pointer-events: none;
        }

        .section-label {
            letter-spacing: 0.42em;
        }

        .headline-balance {
            text-wrap: balance;
        }

        .prose-rich {
            color: var(--text-muted);
        }

        .prose-rich p + p {
            margin-top: 1.5rem;
        }

        .field-shell {
            background: rgba(5, 12, 22, 0.76);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .field-shell:focus {
            outline: none;
            border-color: rgba(214, 179, 106, 0.72);
            box-shadow: 0 0 0 4px rgba(214, 179, 106, 0.12);
        }

        .cta-primary {
            background: linear-gradient(135deg, #f0d4a0 0%, #d6b36a 55%, #ab8743 100%);
            color: #08101d;
        }

        .cta-primary:hover {
            filter: brightness(1.03);
        }

        .cta-secondary {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #f4f7fb;
        }

        .data-pill {
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.03);
        }
    </style>
    @stack('styles')
</head>
<body class="selection:bg-amber-200/20 selection:text-white antialiased">
    <div class="site-shell relative overflow-x-hidden">
        <div class="hero-orb top-16 left-[-5rem] h-48 w-48 bg-cyan/25"></div>
        <div class="hero-orb right-[-6rem] top-64 h-64 w-64 bg-amber-300/20"></div>

        <x-navbar />

        <main class="relative min-h-[calc(100vh-160px)]">
            @if (session('success'))
                <div class="mx-auto max-w-6xl px-6 pt-8 lg:px-8">
                    <div class="glass-panel luxury-border rounded-[1.6rem] px-5 py-4 text-sm font-medium text-emerald-100">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <x-footer />
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const menuOpen = document.getElementById('menu-open');
            const menuClose = document.getElementById('menu-close');

            if (btn && menu) {
                btn.addEventListener('click', () => {
                    menu.classList.toggle('hidden');
                    menuOpen.classList.toggle('hidden');
                    menuClose.classList.toggle('hidden');

                    const expanded = !menu.classList.contains('hidden');
                    btn.setAttribute('aria-expanded', expanded);

                    if (expanded) {
                        menu.querySelector('a')?.focus();
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
                        btn.click();
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
