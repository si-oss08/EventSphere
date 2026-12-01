<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        try {
            if (sessionStorage.getItem('eventsphere:splash-seen') === '1') {
                document.documentElement.classList.add('splash-seen');
            }
        } catch (error) {
            // Storage bisa diblokir; splash tetap ditampilkan.
        }
    </script>

    {{-- Splash screen --}}
    <style>
        :root {
            --bg: #09090b;
            --s: 1;
        }

        
        #splash,
        #splash * {
            box-sizing: border-box;
        }

        #splash {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: grid;
            place-items: center;
            background: radial-gradient(circle at 50% 45%, rgba(251, 191, 36, .08), transparent 55%), var(--bg);
            color: #fafafa;
            font: 16px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            padding: env(safe-area-inset-top) env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left);
            transition: opacity .3s ease, visibility .3s;
        }

        #splash.done {
            opacity: 0;
            visibility: hidden;
        }

        html.splash-seen #splash {
            display: none;
        }

        #splash svg {
            width: min(78vmin, 720px);
            height: auto;
            aspect-ratio: 1;
            overflow: visible;
            animation: splash-fadein calc(var(--s) * .15s) ease-out both;
        }

        @keyframes splash-fadein {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        #splash .draw {
            stroke-dasharray: 1;
            stroke-dashoffset: 0;
            fill: none;
            stroke-linecap: round;
        }

        #splash .spoke {
            animation: splash-draw calc(var(--s) * .45s) cubic-bezier(.2, .7, .2, 1) calc(var(--s) * var(--i) * .02s) both;
        }

        #splash .ring {
            animation: splash-draw calc(var(--s) * .5s) cubic-bezier(.2, .7, .2, 1) calc(var(--s) * (.12s + var(--k) * .09s + var(--i) * .012s)) both;
        }

        @keyframes splash-draw {
            from { stroke-dashoffset: 1; }
            to { stroke-dashoffset: 0; }
        }

        #splash .node {
            transform-box: fill-box;
            transform-origin: center;
            animation: splash-pop calc(var(--s) * .3s) cubic-bezier(.3, 1.6, .5, 1) calc(var(--s) * var(--d)) both;
        }

        @keyframes splash-pop {
            from { transform: scale(0); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        #splash .bang {
            transform-box: fill-box;
            transform-origin: center;
            animation: splash-bangin calc(var(--s) * .45s) cubic-bezier(.3, 1.5, .5, 1) calc(var(--s) * .15s) both,
                       splash-beat calc(var(--s) * .45s) ease-in-out calc(var(--s) * .65s) 2;
        }

        @keyframes splash-bangin {
            from { transform: scale(.35); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        @keyframes splash-beat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.07); }
        }

        #splash .halo {
            animation: splash-halo calc(var(--s) * .45s) ease-in-out calc(var(--s) * .65s) 2,
                       splash-haloin calc(var(--s) * .5s) ease-out calc(var(--s) * .15s) both;
            transform-box: fill-box;
            transform-origin: center;
        }

        @keyframes splash-halo {
            0%, 100% { opacity: .55; }
            50% { opacity: 1; }
        }

        @keyframes splash-haloin {
            from { opacity: 0; }
            to { opacity: .55; }
        }

        #splash .shard {
            transform-box: fill-box;
            transform-origin: center;
            animation: splash-shard calc(var(--s) * .9s) cubic-bezier(.2, .8, .3, 1) calc(var(--s) * var(--d)) both;
        }

        @keyframes splash-shard {
            0% { transform: translate(var(--tx), var(--ty)) scale(.2); opacity: 0; }
            35% { transform: translate(0, 0) scale(1); opacity: 1; }
            100% { transform: translate(var(--ox), var(--oy)) rotate(var(--r)) scale(.9); opacity: .8; }
        }

        @media (prefers-reduced-motion: reduce) {
            #splash svg,
            #splash .spoke,
            #splash .ring,
            #splash .node,
            #splash .bang,
            #splash .halo,
            #splash .shard {
                animation: none !important;
            }
        }
    </style>

    <link rel="icon" href="/favicon/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/favicon/apple-touch-icon.png">
    <link rel="manifest" href="/favicon/site.webmanifest">

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            /* ====== Pengaturan ====== */
            const DURATION = 2000;
            const FADE = 300;

            const splash = document.getElementById('splash');

            if (! splash || document.documentElement.classList.contains('splash-seen')) {
                return;
            }

            const svg = document.getElementById('art');
            document.documentElement.style.setProperty('--s', DURATION / 2000);

            /* Angka acak yang konsisten (supaya tampilan selalu sama) */
            let seed = 7;
            const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;

            const C = 512, SPOKES = 12;
            const pt = (a, r) => [C + Math.cos(a) * r, C + Math.sin(a) * r];
            const f = n => n.toFixed(1);
            const deg = d => d * Math.PI / 180;
            const angles = Array.from({length: SPOKES}, (_, i) => -Math.PI / 2 + i * 2 * Math.PI / SPOKES);
            const rings = [105, 165, 235, 315, 385, 440];

            /* Dua area jaring yang "rusak": kanan-atas dan kiri-bawah */
            const damaged = [deg(-42), deg(138)];
            const inDamage = (a, span = 28) => damaged.some(c => {
                let d = Math.abs(((a - c) * 180 / Math.PI + 540) % 360 - 180);
                return d < span;
            });

            let defs = `
                <defs>
                    <linearGradient id="web" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#fcd34d"/><stop offset="1" stop-color="#f59e0b"/>
                    </linearGradient>
                    <linearGradient id="bang" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#fcd34d"/><stop offset="1" stop-color="#f59e0b"/>
                    </linearGradient>
                    <radialGradient id="halo">
                        <stop offset="0" stop-color="#fbbf24" stop-opacity=".35"/>
                        <stop offset="1" stop-color="#fbbf24" stop-opacity="0"/>
                    </radialGradient>
                    <filter id="glow" x="-50%" y="-50%" width="200%" height="200%">
                        <feGaussianBlur stdDeviation="7" result="b"/>
                        <feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge>
                    </filter>
                </defs>`;

            /* Garis jari-jari */
            let spokes = '';
            angles.forEach((a, i) => {
                let R = 440 + (rnd() - .5) * 20;
                if (inDamage(a, 30) && rnd() > .45) R *= .62;
                const [x1, y1] = pt(a, 70), [x2, y2] = pt(a, R);
                spokes += `<path class="draw spoke" pathLength="1" style="--i:${i}" d="M${f(x1)} ${f(y1)}L${f(x2)} ${f(y2)}"/>`;
            });

            /* Lingkaran jaring (melengkung ke dalam) + titik simpul */
            let ringsSvg = '', nodes = '';
            rings.forEach((r, k) => {
                for (let i = 0; i < SPOKES; i++) {
                    const a1 = angles[i], a2 = a1 + 2 * Math.PI / SPOKES, am = (a1 + a2) / 2;
                    if (k >= 2 && inDamage(am) && rnd() > .35) continue;
                    const [x1, y1] = pt(a1, r), [x2, y2] = pt(a2, r), [cx, cy] = pt(am, r * .88);
                    ringsSvg += `<path class="draw ring" pathLength="1" style="--k:${k};--i:${i}" d="M${f(x1)} ${f(y1)}Q${f(cx)} ${f(cy)} ${f(x2)} ${f(y2)}"/>`;
                }
                angles.forEach((a, i) => {
                    if (inDamage(a, 24) && k >= 2) return;
                    const show = (k === 5 && i % 2 === 0) || (k === 4 && i % 3 === 1) || (k === 2 && i % 4 === 0) || (k === 3 && rnd() > .8);
                    if (! show) return;
                    const [x, y] = pt(a, r);
                    const big = k >= 4;
                    nodes += `<circle class="node" style="--d:${(.55 + k * .05 + rnd() * .2).toFixed(2)}s" cx="${f(x)}" cy="${f(y)}" r="${big ? 11 : 8}" fill="#fcd34d"/>`;
                });
            });

            /* Serpihan emas */
            let shards = '';
            damaged.forEach(c => {
                for (let n = 0; n < 40; n++) {
                    const a = c + (rnd() - .5) * deg(64);
                    const r = 190 + Math.pow(rnd(), .8) * 250;
                    const [x, y] = pt(a, r);
                    const size = 7 + rnd() * 15;
                    const col = ['#fbbf24', '#f59e0b', '#fcd34d', '#d97706'][Math.floor(rnd() * 4)];
                    const tx = -Math.cos(a) * 70, ty = -Math.sin(a) * 70;
                    const ox = Math.cos(a) * (10 + rnd() * 26), oy = Math.sin(a) * (10 + rnd() * 26);
                    const sliver = rnd() > .82;
                    const w = sliver ? size * 1.8 : size, h = sliver ? size * .35 : size * (.7 + rnd() * .5);
                    shards += `<rect class="shard" style="--d:${(.7 + rnd() * .3).toFixed(2)}s;--tx:${f(tx)}px;--ty:${f(ty)}px;--ox:${f(ox)}px;--oy:${f(oy)}px;--r:${f((rnd() - .5) * 80)}deg"
                        x="${f(x - w / 2)}" y="${f(y - h / 2)}" width="${f(w)}" height="${f(h)}" fill="${col}" ${sliver ? `transform="rotate(${f(rnd() * 180)} ${f(x)} ${f(y)})"` : ''}/>`;
                }
            });

            /* Tanda seru */
            const bang = `
                <circle class="halo" cx="512" cy="512" r="190" fill="url(#halo)"/>
                <g class="bang" filter="url(#glow)">
                    <path d="M476 402Q476 368 512 368Q548 368 548 402L535 558Q533 584 512 584Q491 584 489 558Z" fill="url(#bang)"/>
                    <circle cx="512" cy="629" r="31" fill="url(#bang)"/>
                </g>`;

            svg.innerHTML = defs +
                `<g stroke="url(#web)" stroke-width="7" filter="url(#glow)">${spokes}${ringsSvg}</g>` +
                `<g filter="url(#glow)">${nodes}</g>` + shards + bang;

            /* ====== Selesai: pudar lalu lepas dari halaman ====== */
            const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
            const total = reduce ? 700 : DURATION;
            let finished = false;
            const finish = () => {
                if (finished) return;
                finished = true;
                splash.classList.add('done');
                setTimeout(() => {
                    splash.remove();
                    window.dispatchEvent(new Event('splash:done'));

                    try {
                        sessionStorage.setItem('eventsphere:splash-seen', '1');
                    } catch (error) {
                        // Storage bisa diblokir; splash akan muncul lagi saat berikutnya.
                    }
                }, FADE);
            };
            setTimeout(finish, total - FADE);
            splash.addEventListener('click', finish);
        });
    </script>

    <title>@yield('title', 'EventSphere — Platform Penyelenggaraan Event')</title>
    <meta name="description" content="@yield('description', 'EventSphere adalah sistem informasi penyelenggaraan event berbasis web. Temukan, kelola, dan hadiri event terbaik di seluruh Indonesia.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="relative isolate min-h-screen bg-canvas font-sans text-ink antialiased">
    <div id="splash" role="img" aria-label="Memuat">
        <svg id="art" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"></svg>
    </div>

    <x-ambient-background />

    @php
        $user = auth()->user();
    @endphp

    <div class="h-px w-full bg-accent/60"></div>

    <header class="sticky top-0 z-40 border-b border-line bg-canvas">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex size-9 items-center justify-center rounded-lg bg-accent text-zinc-950">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </span>
                <span class="font-display text-lg font-extrabold tracking-tight text-ink">Event<span class="text-accent">Sphere</span></span>
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                <a href="{{ route('home') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'text-accent' : 'text-zinc-400 hover:text-ink' }}">Beranda</a>
                <a href="{{ route('events.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('events.*') ? 'text-accent' : 'text-zinc-400 hover:text-ink' }}">Jelajahi Event</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('*.dashboard') ? 'text-accent' : 'text-zinc-400 hover:text-ink' }}">Dashboard</a>
                @endauth
            </nav>

            <div class="flex items-center gap-2">
                @guest
                    <a href="{{ route('login') }}" class="hidden rounded-md px-3 py-2 text-sm font-medium text-zinc-300 transition hover:text-ink sm:block">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary px-3 sm:px-4"><span class="sm:hidden">Daftar</span><span class="hidden sm:inline">Daftar Sekarang</span></a>
                @else
                    <details class="group relative" data-user-menu>
                        <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg border border-line bg-surface py-1 pl-1 pr-3 transition hover:border-line-strong">
                            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="size-8 rounded-md object-cover">
                            <span class="hidden max-w-28 truncate text-sm font-medium text-zinc-200 sm:block">{{ $user->name }}</span>
                            <svg class="size-4 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                        </summary>

                        <div class="absolute right-0 mt-2 w-60 overflow-hidden rounded-lg border border-line bg-surface">
                            <div class="border-b border-line bg-surface-2 px-4 py-3">
                                <p class="truncate text-sm font-semibold text-ink">{{ $user->name }}</p>
                                <p class="truncate text-xs text-zinc-500">{{ $user->email }}</p>
                                <span class="mt-2 inline-flex rounded-md px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $user->role->badgeClasses() }}">{{ $user->role->label() }}</span>
                            </div>
                            <div class="p-2">
                                <a href="{{ route('dashboard') }}" class="block rounded-md px-3 py-2 text-sm font-medium text-zinc-300 hover:bg-surface-2 hover:text-ink">Dashboard</a>
                                <a href="{{ route('profile.edit') }}" class="block rounded-md px-3 py-2 text-sm font-medium text-zinc-300 hover:bg-surface-2 hover:text-ink">Profil Saya</a>
                                @if ($user->isParticipant())
                                    <a href="{{ route('registrations.index') }}" class="block rounded-md px-3 py-2 text-sm font-medium text-zinc-300 hover:bg-surface-2 hover:text-ink">Tiket Saya</a>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-line p-2">
                                @csrf
                                <button type="submit" class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-rose-400 hover:bg-danger/10">Keluar</button>
                            </form>
                        </div>
                    </details>
                @endguest

                <button type="button" data-mobile-toggle="#mobile-menu" class="inline-flex size-10 items-center justify-center rounded-lg border border-line text-zinc-300 md:hidden">
                    <span class="sr-only">Buka menu</span>
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden border-t border-line bg-canvas px-4 py-3 md:hidden">
            <nav class="flex flex-col gap-1">
                <a href="{{ route('home') }}" class="rounded-md px-3 py-2 text-sm font-medium text-zinc-300 hover:bg-surface-2 hover:text-ink">Beranda</a>
                <a href="{{ route('events.index') }}" class="rounded-md px-3 py-2 text-sm font-medium text-zinc-300 hover:bg-surface-2 hover:text-ink">Jelajahi Event</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-md px-3 py-2 text-sm font-medium text-zinc-300 hover:bg-surface-2 hover:text-ink">Dashboard</a>
                    <a href="{{ route('profile.edit') }}" class="rounded-md px-3 py-2 text-sm font-medium text-zinc-300 hover:bg-surface-2 hover:text-ink">Profil Saya</a>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium text-zinc-300 hover:bg-surface-2 hover:text-ink">Masuk</a>
                @endguest
            </nav>
        </div>
    </header>

    <main class="relative z-10">
        <div class="mx-auto max-w-7xl space-y-4 px-4 pt-6 sm:px-6 lg:px-8">
            <x-flash />
        </div>

        @yield('content')
    </main>

    <footer class="relative z-10 mt-20 border-t border-line bg-surface">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-accent text-zinc-950">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                    </span>
                    <span class="font-display text-lg font-extrabold tracking-tight text-ink">Event<span class="text-accent">Sphere</span></span>
                </a>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-zinc-400">
                    Sistem informasi penyelenggaraan event berbasis web. Satu platform untuk menemukan event,
                    mendaftar sebagai peserta, dan mengelola acara Anda secara profesional.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-ink">Jelajahi</h3>
                <ul class="mt-3 space-y-2 text-sm text-zinc-400">
                    <li><a href="{{ route('events.index') }}" class="transition hover:text-accent-soft">Semua Event</a></li>
                    <li><a href="{{ route('events.index', ['sort' => 'popular']) }}" class="transition hover:text-accent-soft">Event Populer</a></li>
                    <li><a href="{{ route('register') }}" class="transition hover:text-accent-soft">Menjadi Penyelenggara</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-ink">Akun</h3>
                <ul class="mt-3 space-y-2 text-sm text-zinc-400">
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="transition hover:text-accent-soft">Dashboard</a></li>
                        <li><a href="{{ route('profile.edit') }}" class="transition hover:text-accent-soft">Profil</a></li>
                        <li><a href="{{ route('registrations.index') }}" class="transition hover:text-accent-soft">Tiket Saya</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="transition hover:text-accent-soft">Masuk</a></li>
                        <li><a href="{{ route('register') }}" class="transition hover:text-accent-soft">Daftar</a></li>
                    @endauth
                </ul>
            </div>
        </div>

        <div class="border-t border-line py-5">
            <p class="text-center text-xs text-zinc-500">&copy; {{ date('Y') }} EventSphere. Dibuat dengan Laravel &amp; Tailwind CSS.</p>
        </div>
    </footer>
</body>
</html>
