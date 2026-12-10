<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SPK Doel Laundry') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --orange: #F26B1D;
            --orange-deep: #CF5410;
            --peach: #FFF0E3;
            --denim: #1F2D4A;
            --denim-soft: #5A6784;
            --foam: #FFFFFF;
            --water: #BFE0FF;
            --sun: #FFC93C;
            --line: #F3D9C4;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--denim); background: var(--foam); line-height: 1.65; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, .brand-name { font-family: 'Fredoka', 'Plus Jakarta Sans', sans-serif; font-weight: 600; line-height: 1.15; letter-spacing: -0.01em; }
        a { color: inherit; text-decoration: none; }
        :focus-visible { outline: 3px solid var(--denim); outline-offset: 3px; border-radius: 8px; }

        /* kanopi toko laundry */
        .awning { height: 14px; background: repeating-linear-gradient(90deg, var(--orange) 0 36px, var(--foam) 36px 72px); border-bottom: 3px solid var(--orange); }

        .wrap { max-width: 1120px; margin: 0 auto; padding: 0 24px; }

        /* navbar */
        .nav { display: flex; align-items: center; justify-content: space-between; padding: 18px 0; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-mark { width: 42px; height: 42px; border-radius: 12px; background: var(--orange); display: grid; place-items: center; }
        .brand-mark span { width: 24px; height: 24px; border-radius: 50%; background: var(--water); border: 4px solid var(--foam); box-shadow: 0 0 0 2px var(--orange-deep); }
        .brand-name { font-size: 22px; }
        .brand-sub { display: block; font-size: 12.5px; color: var(--denim-soft); font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; margin-top: -2px; }
        .nav-actions { display: flex; gap: 10px; align-items: center; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border-radius: 999px; font-weight: 700; font-size: 15px; border: 2px solid transparent; cursor: pointer; transition: background .15s, color .15s, border-color .15s; }
        .btn-primary { background: var(--orange); color: #fff; }
        .btn-primary:hover { background: var(--orange-deep); }
        .btn-line { border-color: var(--denim); color: var(--denim); }
        .btn-line:hover { background: var(--denim); color: #fff; }
        .btn-sm { padding: 9px 18px; font-size: 14px; }

        /* hero */
        .hero { display: grid; grid-template-columns: 1.1fr .9fr; gap: 48px; align-items: center; padding-block: 56px 84px; }
        .hero h1 { font-size: clamp(38px, 5.4vw, 62px); margin-bottom: 20px; }
        .hero p { font-size: 18px; color: var(--denim-soft); max-width: 52ch; margin-bottom: 32px; }
        .hero-actions { display: flex; gap: 12px; flex-wrap: wrap; }

        /* mesin cuci (3D, dengan SVG sebagai cadangan) */
        .machine-wrap { width: 100%; max-width: 400px; justify-self: center; }
        .machine { width: 100%; aspect-ratio: 360 / 430; }
        .machine svg { width: 100%; height: 100%; display: block; }
        .machine-hint { display: none; text-align: center; font-size: 13px; color: var(--denim-soft); margin-top: 6px; }
        .machine-wrap.is-3d .machine-hint { display: block; }
        .drum { transform-origin: 180px 252px; animation: spin 14s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* cara kerja */
        .band { background: var(--peach); padding: 76px 0; }
        .sec-title { font-size: clamp(28px, 3.6vw, 40px); margin-bottom: 12px; }
        .sec-sub { color: var(--denim-soft); max-width: 58ch; margin-bottom: 44px; font-size: 17px; }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0; border-top: 3px dashed var(--orange); }
        .step { padding: 30px 28px 0 0; position: relative; }
        .step + .step { padding-left: 28px; border-left: 3px dashed var(--orange); margin-top: -3px; padding-top: 33px; }
        .step-no { font-family: 'Fredoka', sans-serif; font-size: 44px; font-weight: 700; color: var(--orange); line-height: 1; margin-bottom: 10px; }
        .step h3 { font-size: 22px; margin-bottom: 8px; }
        .step p { color: var(--denim-soft); font-size: 15.5px; }

        /* kriteria */
        .criteria { padding-block: 84px; display: grid; grid-template-columns: .9fr 1.1fr; gap: 56px; align-items: start; }
        .tag { background: var(--foam); border: 3px solid var(--denim); border-radius: 20px 20px 20px 4px; padding: 30px 30px 22px; position: relative; }
        .tag::before { content: ""; position: absolute; top: 14px; right: 22px; width: 16px; height: 16px; border-radius: 50%; border: 3px solid var(--denim); background: var(--peach); }
        .tag-title { font-family: 'Fredoka', sans-serif; font-size: 20px; margin-bottom: 18px; }
        .crit + .crit { margin-top: 18px; }
        .crit-top { display: flex; justify-content: space-between; font-weight: 700; font-size: 15.5px; margin-bottom: 6px; }
        .crit-bar { height: 14px; border-radius: 999px; background: var(--peach); overflow: hidden; }
        .crit-bar i { display: block; height: 100%; border-radius: 999px; background: var(--orange); }
        .tag-note { margin-top: 20px; font-size: 13.5px; color: var(--denim-soft); }

        /* fitur */
        .features { padding-bottom: 84px; }
        .feat-list { display: grid; grid-template-columns: 1fr 1fr; column-gap: 56px; }
        .feat { display: grid; grid-template-columns: 44px 1fr; gap: 16px; padding: 24px 0; border-top: 2px solid var(--line); }
        .feat-ic { width: 44px; height: 44px; border-radius: 50%; background: var(--peach); color: var(--orange-deep); display: grid; place-items: center; }
        .feat h3 { font-size: 19px; margin-bottom: 4px; }
        .feat p { color: var(--denim-soft); font-size: 15.5px; }

        /* cta */
        .cta { background: var(--orange); color: #fff; padding: 68px 0; text-align: center; }
        .cta h2 { font-size: clamp(28px, 4vw, 42px); margin-bottom: 12px; }
        .cta p { max-width: 52ch; margin: 0 auto 28px; opacity: .95; font-size: 17px; }
        .btn-white { background: #fff; color: var(--orange-deep); }
        .btn-white:hover { background: var(--denim); color: #fff; }

        .footer { padding: 26px 0; font-size: 14px; color: var(--denim-soft); }
        .footer .wrap { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; }

        @media (max-width: 860px) {
            .hero, .criteria { grid-template-columns: 1fr; gap: 36px; }
            .hero { padding-block: 36px 56px; }
            .machine-wrap { max-width: 300px; order: -1; }
            .steps { grid-template-columns: 1fr; border-top: 0; }
            .step, .step + .step { border-left: 0; padding: 22px 0; margin: 0; border-top: 3px dashed var(--orange); }
            .feat-list { grid-template-columns: 1fr; }
            .brand-sub { display: none; }
        }
        @media (prefers-reduced-motion: reduce) { .drum { animation: none; } html { scroll-behavior: auto; } }
    </style>
</head>
<body>
    <div class="awning" aria-hidden="true"></div>

    <header class="wrap">
        <nav class="nav">
            <a href="/" class="brand">
                <div class="brand-mark"><span></span></div>
                <div class="brand-name">Doel Laundry<small class="brand-sub">Sistem Penilaian Karyawan</small></div>
            </a>
            <div class="nav-actions">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-sm">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-line btn-sm">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>
    </header>

    <main>
        <section class="wrap hero">
            <div>
                <h1>Karyawan terbaik dipilih dari angka, bukan dari kira-kira.</h1>
                <p>Doel Laundry menilai kedisiplinan, kualitas cucian, ketepatan waktu, dan sikap setiap karyawan dengan metode SAW. Nilainya dihitung otomatis, hasilnya langsung jadi peringkat.</p>
                <div class="hero-actions">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Masuk ke Sistem</a>
                        <a href="#cara-kerja" class="btn btn-line">Lihat cara kerjanya</a>
                    @endauth
                </div>
            </div>

            <div class="machine-wrap">
                <div id="mesin-3d" class="machine">
                    <svg viewBox="0 0 360 430" role="img" aria-label="Ilustrasi mesin cuci">
                        <rect x="30" y="396" width="34" height="22" rx="6" fill="#CF5410"/>
                        <rect x="296" y="396" width="34" height="22" rx="6" fill="#CF5410"/>
                        <rect x="20" y="20" width="320" height="386" rx="32" fill="#F26B1D"/>
                        <rect x="20" y="20" width="320" height="92" rx="32" fill="#CF5410"/>
                        <rect x="20" y="80" width="320" height="32" fill="#CF5410"/>
                        <circle cx="70" cy="66" r="16" fill="#FFF0E3"/>
                        <rect x="66" y="52" width="8" height="14" rx="3" fill="#1F2D4A"/>
                        <circle cx="116" cy="66" r="16" fill="#FFF0E3"/>
                        <rect x="112" y="52" width="8" height="14" rx="3" fill="#1F2D4A" transform="rotate(50 116 66)"/>
                        <rect x="206" y="48" width="104" height="36" rx="10" fill="#1F2D4A"/>
                        <circle cx="224" cy="66" r="5" fill="#FFC93C"/>
                        <rect x="238" y="62" width="60" height="8" rx="4" fill="#BFE0FF"/>
                        <circle cx="180" cy="252" r="118" fill="#FFF0E3"/>
                        <circle cx="180" cy="252" r="104" fill="#1F2D4A"/>
                        <circle cx="180" cy="252" r="92" fill="#BFE0FF"/>
                        <clipPath id="porthole"><circle cx="180" cy="252" r="92"/></clipPath>
                        <g clip-path="url(#porthole)">
                            <g class="drum">
                                <rect x="118" y="200" width="70" height="46" rx="12" fill="#FFFFFF"/>
                                <rect x="176" y="268" width="74" height="42" rx="12" fill="#FFC93C"/>
                                <rect x="126" y="276" width="52" height="40" rx="12" fill="#F26B1D"/>
                                <rect x="196" y="204" width="56" height="44" rx="12" fill="#FFFFFF" opacity=".9"/>
                                <circle cx="160" cy="236" r="9" fill="#FFFFFF" opacity=".75"/>
                                <circle cx="218" cy="262" r="6" fill="#FFFFFF" opacity=".75"/>
                                <circle cx="146" cy="296" r="5" fill="#FFFFFF" opacity=".75"/>
                                <circle cx="236" cy="228" r="7" fill="#FFFFFF" opacity=".75"/>
                            </g>
                            <path d="M120 200 A92 92 0 0 1 200 162" stroke="#FFFFFF" stroke-width="8" stroke-linecap="round" fill="none" opacity=".55"/>
                        </g>
                    </svg>
                </div>
                <p class="machine-hint">Geser untuk memutar mesin cuci</p>
            </div>
        </section>

        <section class="band" id="cara-kerja">
            <div class="wrap">
                <h2 class="sec-title">Dari nilai mentah sampai peringkat</h2>
                <p class="sec-sub">Pemilik cukup memasukkan nilai. Normalisasi, pembobotan, dan perankingan dikerjakan sistem.</p>
                <div class="steps">
                    <div class="step">
                        <div class="step-no">1</div>
                        <h3>Masukkan nilai</h3>
                        <p>Isi nilai tiap karyawan untuk kedisiplinan, kualitas cucian, ketepatan waktu, dan sikap kerja.</p>
                    </div>
                    <div class="step">
                        <div class="step-no">2</div>
                        <h3>Sistem menghitung</h3>
                        <p>Nilai dinormalisasi lalu dikalikan bobot tiap kriteria, sesuai rumus Simple Additive Weighting.</p>
                    </div>
                    <div class="step">
                        <div class="step-no">3</div>
                        <h3>Lihat peringkat</h3>
                        <p>Karyawan diurutkan dari nilai preferensi tertinggi, lengkap dengan laporan yang bisa dicetak.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="wrap criteria">
            <div>
                <h2 class="sec-title">Empat hal yang dinilai</h2>
                <p class="sec-sub" style="margin-bottom:0">Bobot ditentukan bersama pemilik usaha. Kedisiplinan dan kualitas cucian dibuat lebih berat karena paling menentukan layanan.</p>
            </div>
            <div class="tag">
                <div class="tag-title">Bobot penilaian</div>
                <div class="crit"><div class="crit-top"><span>Kedisiplinan</span><span>30%</span></div><div class="crit-bar"><i style="width:100%"></i></div></div>
                <div class="crit"><div class="crit-top"><span>Kualitas cucian</span><span>30%</span></div><div class="crit-bar"><i style="width:100%"></i></div></div>
                <div class="crit"><div class="crit-top"><span>Ketepatan waktu</span><span>20%</span></div><div class="crit-bar"><i style="width:67%"></i></div></div>
                <div class="crit"><div class="crit-top"><span>Sikap kerja</span><span>20%</span></div><div class="crit-bar"><i style="width:67%"></i></div></div>
                <p class="tag-note">Total bobot 100%. Bisa diubah lewat menu kriteria.</p>
            </div>
        </section>

        <section class="wrap features" id="fitur">
            <h2 class="sec-title">Yang bisa dikerjakan di sini</h2>
            <p class="sec-sub">Semua urusan penilaian karyawan, dari data sampai laporan.</p>
            <div class="feat-list">
                <div class="feat"><div class="feat-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.4 3.2-5.5 6.5-5.5s5.9 2.1 6.5 5.5"/><path d="M16 5a3.5 3.5 0 0 1 0 6.5M18.5 14.8c1.7.8 2.8 2.5 3 4.7"/></svg></div><div><h3>Data karyawan</h3><p>Kelola daftar karyawan dalam satu tempat, rapi dan mudah dicari.</p></div></div>
                <div class="feat"><div class="feat-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 20h4V9H4zM10 20h4V4h-4zM16 20h4v-7h-4z"/></svg></div><div><h3>Penilaian kinerja</h3><p>Input nilai per kriteria, perhitungan SAW berjalan otomatis.</p></div></div>
                <div class="feat"><div class="feat-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0zM7 6H4v2a3 3 0 0 0 3 3M17 6h3v2a3 3 0 0 1-3 3"/></svg></div><div><h3>Peringkat karyawan</h3><p>Karyawan terbaik langsung terlihat dari urutan nilai preferensi.</p></div></div>
                <div class="feat"><div class="feat-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h9l4 4v14H6zM14 3v5h5M9 13h7M9 17h7"/></svg></div><div><h3>Laporan PDF</h3><p>Cetak hasil penilaian dan peringkat kapan saja dibutuhkan.</p></div></div>
                <div class="feat"><div class="feat-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/></svg></div><div><h3>Kriteria dan bobot</h3><p>Tambah atau ubah kriteria dan bobotnya sesuai kebutuhan usaha.</p></div></div>
                <div class="feat"><div class="feat-ic"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg></div><div><h3>Akses sesuai peran</h3><p>Pemilik dan karyawan melihat halaman yang berbeda, data tetap aman.</p></div></div>
            </div>
        </section>

        <section class="cta">
            <div class="wrap">
                <h2>Mulai nilai karyawan dengan adil</h2>
                <p>Masuk dan lihat siapa karyawan terbaik Doel Laundry berdasarkan data.</p>
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-white">Buka Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-white">Masuk Sekarang</a>
                @endauth
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="wrap">
            <span>&copy; {{ date('Y') }} Doel Laundry. Semua hak dilindungi.</span>
            <span>Sistem penunjang keputusan dengan metode SAW</span>
        </div>
    </footer>
</body>
</html>