<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK SAW – Doel Laundry</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --orange:#F26B1D; --orange-deep:#CF5410; --peach:#FFF0E3; --ink:#1F2D4A; --line:#F3D9C4; }
        body.app-body { font-family:'Plus Jakarta Sans', system-ui, sans-serif; background:#FFF7F0; color:var(--ink); -webkit-font-smoothing:antialiased; }
        h1, h2, h3, .brand-title { font-family:'Fredoka','Plus Jakarta Sans',sans-serif; }
        :focus-visible { outline:3px solid var(--ink); outline-offset:2px; }

        /* sidebar */
        .sidebar-gradient { background:var(--orange); position:fixed; overflow:hidden; box-shadow:6px 0 24px rgba(207,84,16,.18); }
        .sidebar-gradient::before { content:""; position:absolute; left:0; right:0; top:0; height:12px; background:repeating-linear-gradient(90deg,#fff 0 24px,var(--orange-deep) 24px 48px); z-index:2; }
        .sidebar-gradient > div:first-child { padding-top:2.1rem; }
        .sidebar-gradient [class*="border-white"] { border-color:rgba(255,255,255,.28); }
        .sidebar-gradient nav p { color:rgba(255,255,255,.75); }
        .sidebar-gradient .nav-link { color:rgba(255,255,255,.94); position:relative; }
        .sidebar-gradient .nav-link:hover { background:rgba(255,255,255,.18); color:#fff; transform:translateX(3px); }
        .sidebar-gradient .nav-link svg { transition:transform .25s; }
        .sidebar-gradient .nav-link:hover svg { transform:rotate(-8deg) scale(1.12); }
        .nav-link-active, .sidebar-gradient .nav-link.nav-link-active { background:#fff !important; color:var(--orange-deep) !important; font-weight:700; box-shadow:0 4px 12px rgba(207,84,16,.25); }
        .nav-link-active svg { color:var(--orange-deep); }
        .sidebar-gradient .brand-mark { box-shadow:0 0 0 3px rgba(255,255,255,.35); }
        .sidebar-gradient [class*="text-stone-4"] { color:rgba(255,255,255,.82); }
        .sidebar-gradient form button { background:rgba(255,255,255,.18) !important; color:#fff !important; }
        .sidebar-gradient form button:hover { background:rgba(255,255,255,.32) !important; }

        /* header & konten */
        body header { box-shadow:0 3px 0 var(--orange) !important; border-bottom-color:var(--line); }
        main h1 { font-weight:600; letter-spacing:-.01em; }
        main .bg-white.rounded-2xl, main .bg-white.rounded-xl { transition:transform .2s ease, box-shadow .2s ease; }
        main .bg-white.rounded-2xl:hover, main .bg-white.rounded-xl:hover { transform:translateY(-3px); box-shadow:0 14px 30px rgba(207,84,16,.14); }
        main tbody tr { transition:background .15s; }
        main tbody tr:hover { background:var(--peach); }

        /* animasi */
        @keyframes rise { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:none; } }
        @keyframes slidein { from { opacity:0; transform:translateX(-16px); } to { opacity:1; transform:none; } }
        @keyframes pop { 0% { opacity:0; transform:scale(.92); } 70% { transform:scale(1.025); } 100% { opacity:1; transform:scale(1); } }
        .sidebar-gradient nav > * { animation:slidein .45s ease backwards; }
        main > * > * { animation:rise .55s ease backwards; }
        main .grid > * { animation:pop .55s ease backwards; }
        main tbody tr { animation:rise .4s ease backwards; }
        .sidebar-gradient nav > *:nth-child(1){animation-delay:.05s} .sidebar-gradient nav > *:nth-child(2){animation-delay:.10s} .sidebar-gradient nav > *:nth-child(3){animation-delay:.15s} .sidebar-gradient nav > *:nth-child(4){animation-delay:.20s} .sidebar-gradient nav > *:nth-child(5){animation-delay:.25s} .sidebar-gradient nav > *:nth-child(6){animation-delay:.30s} .sidebar-gradient nav > *:nth-child(7){animation-delay:.35s} .sidebar-gradient nav > *:nth-child(8){animation-delay:.40s} .sidebar-gradient nav > *:nth-child(9){animation-delay:.45s} .sidebar-gradient nav > *:nth-child(10){animation-delay:.50s}
        main > * > *:nth-child(2){animation-delay:.08s} main > * > *:nth-child(3){animation-delay:.16s} main > * > *:nth-child(4){animation-delay:.24s} main > * > *:nth-child(5){animation-delay:.32s}
        main .grid > *:nth-child(2){animation-delay:.08s} main .grid > *:nth-child(3){animation-delay:.16s} main .grid > *:nth-child(4){animation-delay:.24s}
        main tbody tr:nth-child(2){animation-delay:.04s} main tbody tr:nth-child(3){animation-delay:.08s} main tbody tr:nth-child(4){animation-delay:.12s} main tbody tr:nth-child(5){animation-delay:.16s} main tbody tr:nth-child(6){animation-delay:.20s} main tbody tr:nth-child(7){animation-delay:.24s} main tbody tr:nth-child(8){animation-delay:.28s} main tbody tr:nth-child(n+9){animation-delay:.32s}
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation:none !important; transition:none !important; } }
    </style>
</head>
<body class="app-body min-h-screen">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 sidebar-gradient text-white flex flex-col shadow-2xl fixed top-0 left-0 h-full z-30">

        <!-- Logo -->
        <div class="px-6 py-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-lg brand-mark">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <div>
                    <h1 class="brand-title text-lg font-semibold leading-tight">Doel Laundry</h1>
                    <p class="text-xs text-stone-400">SPK Metode SAW</p>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">

            @if(Auth::user()->role == 'admin')

                <p class="px-4 mb-2 text-xs font-semibold uppercase tracking-widest text-stone-500">Menu Utama</p>

                <a href="{{ route('dashboard') }}"
                   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-300 hover:bg-white/10 hover:text-white transition-all duration-200
                   {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <p class="px-4 pt-4 mb-2 text-xs font-semibold uppercase tracking-widest text-stone-500">Data Master</p>

                <a href="{{ route('karyawan.index') }}"
                   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-300 hover:bg-white/10 hover:text-white transition-all duration-200
                   {{ request()->routeIs('karyawan.*') ? 'nav-link-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Karyawan
                </a>

                <a href="{{ route('kriteria.index') }}"
                   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-300 hover:bg-white/10 hover:text-white transition-all duration-200
                   {{ request()->routeIs('kriteria.*') ? 'nav-link-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Kriteria
                </a>

                <p class="px-4 pt-4 mb-2 text-xs font-semibold uppercase tracking-widest text-stone-500">Evaluasi</p>

                <a href="{{ route('penilaian.index') }}"
                   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-300 hover:bg-white/10 hover:text-white transition-all duration-200
                   {{ request()->routeIs('penilaian.*') ? 'nav-link-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Penilaian
                </a>

                <a href="{{ route('perhitungan') }}"
                   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-300 hover:bg-white/10 hover:text-white transition-all duration-200
                   {{ request()->routeIs('perhitungan') ? 'nav-link-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    Perhitungan
                </a>

                <a href="{{ route('ranking.index') }}"
                   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-300 hover:bg-white/10 hover:text-white transition-all duration-200
                   {{ request()->routeIs('ranking.*') ? 'nav-link-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                    Ranking SAW
                </a>

                <a href="{{ url('/laporan') }}?periode={{ request('periode', now()->format('Y-m')) }}"
                   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-300 hover:bg-white/10 hover:text-white transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    Laporan PDF
                </a>

            @else

                <p class="px-4 mb-2 text-xs font-semibold uppercase tracking-widest text-stone-500">Menu Karyawan</p>

                <a href="{{ url('/dashboard-karyawan') }}"
                   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-300 hover:bg-white/10 hover:text-white transition-all duration-200
                   {{ request()->is('dashboard-karyawan') ? 'nav-link-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard Saya
                </a>

                <a href="{{ url('/ranking-karyawan') }}"
                   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-300 hover:bg-white/10 hover:text-white transition-all duration-200
                   {{ request()->is('ranking-karyawan') ? 'nav-link-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                    Ranking Saya
                </a>

                <a href="{{ url('/profil-karyawan') }}"
                   class="nav-link flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-stone-300 hover:bg-white/10 hover:text-white transition-all duration-200
                   {{ request()->is('profil-karyawan') ? 'nav-link-active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Profil Saya
                </a>

            @endif
        </nav>

        <!-- User & Logout -->
        <div class="px-4 py-4 border-t border-white/10">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-white text-orange-700 flex items-center justify-center text-sm font-bold shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-stone-400 capitalize">{{ Auth::user()->role }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-red-500/20 hover:bg-red-500/40 text-red-400 hover:text-red-300 py-2.5 rounded-xl text-sm font-medium transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- CONTENT AREA -->
    <div class="flex-1 ml-64">

        <!-- Header -->
        <header class="bg-white border-b border-stone-200 px-8 py-4 flex items-center justify-between sticky top-0 z-20 shadow-sm">
            <div>
                <h2 class="text-lg font-semibold text-stone-800">Sistem Pendukung Keputusan</h2>
                <p class="text-xs text-stone-400 mt-0.5">Doel Laundry Kiloan & Satuan — Metode SAW</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-xs text-stone-400">Hari ini</p>
                    <p class="text-sm font-medium text-stone-700">{{ now()->locale('id')->isoFormat('D MMMM Y') }}</p>
                </div>
            </div>
        </header>

        <!-- Main -->
        <main class="p-8">
            {{ $slot }}
        </main>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.querySelectorAll('main h2, main .text-3xl, main .text-4xl').forEach(function (el) {
        var t = el.textContent.trim();
        if (!/^\d{1,5}$/.test(t)) return;
        var end = parseInt(t, 10), dur = 900, t0 = performance.now();
        (function step(now) {
            var p = Math.min((now - t0) / dur, 1);
            el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step); else el.textContent = t;
        })(t0);
    });
});
</script>
</body>
</html>