<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SPK Doel Laundry') }} — Masuk</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --orange: #F26B1D; --orange-deep: #CF5410; --peach: #FFF0E3; --line: #F3D9C4;
            --denim: #1F2D4A; --denim-soft: #5A6784; --water: #BFE0FF; --sun: #FFC93C;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--denim); min-height: 100vh; background: var(--peach); -webkit-font-smoothing: antialiased; }
        .awning { height: 14px; background: repeating-linear-gradient(90deg, var(--orange) 0 36px, #fff 36px 72px); border-bottom: 3px solid var(--orange); }
        :focus-visible { outline: 3px solid var(--denim); outline-offset: 3px; border-radius: 8px; }

        .page-wrapper { max-width: 960px; min-height: calc(100vh - 17px); margin: 0 auto; padding: 32px 20px; display: grid; grid-template-columns: 1fr 1fr; align-items: stretch; align-content: center; }
        @media (min-width: 701px) { .page-wrapper { padding: 48px 20px; } }

        /* panel kiri */
        .panel-left { background: var(--orange); color: #fff; border-radius: 28px 0 0 28px; padding: 40px 36px; position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; gap: 32px; min-height: 520px; }
        .panel-left::after { content: ""; position: absolute; right: -110px; bottom: -110px; width: 280px; height: 280px; border-radius: 50%; background: var(--water); border: 26px solid var(--peach); box-shadow: 0 0 0 10px var(--orange-deep); opacity: .95; }
        .panel-left > * { position: relative; z-index: 1; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon { width: 42px; height: 42px; border-radius: 12px; background: #fff; display: grid; place-items: center; font-size: 0; }
        .brand-icon::before { content: ""; width: 22px; height: 22px; border-radius: 50%; background: var(--water); border: 4px solid var(--orange); }
        .brand-name { font-family: 'Fredoka', sans-serif; font-weight: 600; font-size: 22px; line-height: 1.1; }
        .brand-tagline { font-size: 13px; opacity: .92; }
        .headline-badge { display: inline-block; background: #fff; color: var(--orange-deep); font-weight: 700; font-size: 13px; padding: 5px 14px; border-radius: 999px; margin-bottom: 16px; }
        .headline h1 { font-family: 'Fredoka', sans-serif; font-weight: 600; font-size: 38px; line-height: 1.15; margin-bottom: 14px; }
        .headline h1 span { display: inline; }
        .headline p { font-size: 15.5px; line-height: 1.65; max-width: 28ch; opacity: .97; }
        .stats { display: flex; gap: 10px; flex-wrap: wrap; max-width: 60%; }
        .stat-card { background: rgba(255,255,255,.18); border: 2px solid rgba(255,255,255,.55); border-radius: 14px; padding: 8px 14px; }
        .stat-number { font-family: 'Fredoka', sans-serif; font-weight: 600; font-size: 20px; line-height: 1.2; }
        .stat-number span { font-weight: 600; }
        .stat-label { font-size: 12px; opacity: .95; }

        /* mesin cuci 3D di panel kiri (kartu krem supaya mesin oranye tidak nyaru dengan panel) */
        .panel-left > .machine-login { position: absolute; top: 16px; right: 12px; width: 152px; padding: 6px; background: var(--peach); border-radius: 24px; box-shadow: 0 0 0 5px rgba(255,255,255,.35), 0 10px 22px rgba(207,84,16,.28); z-index: 1; }
        .machine-login-host { width: 100%; aspect-ratio: 360 / 430; }
        .machine-login-host svg { width: 100%; height: 100%; display: block; }
        .drum { transform-origin: 180px 252px; animation: spin 14s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) { .drum { animation: none; } }

        /* panel kanan */
        .panel-right { background: #fff; border-radius: 0 28px 28px 0; padding: 40px 36px; display: flex; align-items: center; box-shadow: 0 18px 40px rgba(207,84,16,.12); }
        .form-wrap { width: 100%; }
        .access-badge { display: inline-flex; align-items: center; gap: 6px; background: var(--peach); color: var(--orange-deep); font-weight: 700; font-size: 12.5px; padding: 5px 12px; border-radius: 999px; margin-bottom: 18px; }
        .access-badge svg { width: 15px; height: 15px; }
        .form-title { font-family: 'Fredoka', sans-serif; font-weight: 600; font-size: 30px; line-height: 1.2; }
        .form-subtitle { color: var(--denim-soft); font-size: 15px; margin: 4px 0 24px; }

        .field { margin-bottom: 18px; }
        .field-label { display: block; font-weight: 700; font-size: 14px; margin-bottom: 6px; }
        .field-wrap { position: relative; }
        .field-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--denim-soft); display: flex; }
        .field-icon svg { width: 18px; height: 18px; }
        .field-input { width: 100%; padding: 13px 14px 13px 42px; font: inherit; font-size: 15px; color: var(--denim); background: #fff; border: 2px solid var(--line); border-radius: 12px; transition: border-color .15s, box-shadow .15s; }
        .field-input:focus { outline: none; border-color: var(--orange); box-shadow: 0 0 0 4px rgba(242,107,29,.16); }
        .field-input::placeholder { color: #9AA3B5; }
        .eye-btn { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: 0; cursor: pointer; color: var(--denim-soft); display: flex; padding: 4px; }
        .eye-btn:hover { color: var(--orange-deep); }
        .eye-btn svg { width: 19px; height: 19px; }

        .field-row { display: flex; align-items: center; justify-content: space-between; margin: 4px 0 22px; gap: 10px; }
        .remember-wrap { display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 14px; }
        .remember-wrap input[type="checkbox"] { width: 17px; height: 17px; accent-color: var(--orange); }
        .remember-wrap span { color: var(--denim-soft); }
        .forgot-link { color: var(--orange-deep); font-weight: 700; font-size: 14px; text-decoration: none; }
        .forgot-link:hover { text-decoration: underline; }

        .submit-btn { width: 100%; display: flex; align-items: center; justify-content: center; gap: 10px; padding: 14px; border: 0; border-radius: 999px; background: var(--orange); color: #fff; font: inherit; font-weight: 700; font-size: 16px; cursor: pointer; transition: background .15s; }
        .submit-btn:hover { background: var(--orange-deep); }
        .submit-btn:active { transform: translateY(1px); }
        .submit-btn svg { width: 19px; height: 19px; }

        .form-footer { margin-top: 24px; text-align: center; font-size: 13px; color: var(--denim-soft); }
        .error-msg { display: block; margin-top: 6px; font-size: 13px; font-weight: 600; color: #C0341D; }
        .session-status { background: #E8F6EC; color: #1F7A3E; border-radius: 12px; padding: 10px 14px; font-size: 14px; font-weight: 600; margin-bottom: 16px; }

        /* kartu mesin disembunyikan di layar sempit supaya tidak menabrak teks */
        @media (max-width: 860px) {
            .panel-left > .machine-login { display: none; }
        }

        @media (max-width: 700px) {
            .page-wrapper { grid-template-columns: 1fr; padding: 20px 16px; }
            .panel-left { border-radius: 24px 24px 0 0; min-height: 0; padding: 26px 24px 30px; gap: 20px; }
            .panel-left::after { width: 150px; height: 150px; right: -50px; bottom: -50px; border-width: 14px; box-shadow: 0 0 0 6px var(--orange-deep); }
            .headline h1 { font-size: 28px; }
            .stats { display: none; }
            .panel-right { border-radius: 0 0 24px 24px; padding: 28px 24px; }
        }
    </style>
</head>
<body>
    <div class="awning" aria-hidden="true"></div>
    <div class="page-wrapper">

        <div class="panel-left">
            <div class="brand">
                <div class="brand-icon">🫧</div>
                <div>
                    <div class="brand-name">Doel Laundry</div>
                    <div class="brand-tagline">Sistem Penilaian Karyawan</div>
                </div>
            </div>

            <div class="headline">
                <div class="headline-badge">Metode SAW</div>
                <h1>Penilaian karyawan yang adil dan terukur.</h1>
                <p>Masuk untuk memasukkan nilai, melihat peringkat, dan mencetak laporan karyawan terbaik.</p>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><span>4</span></div>
                    <div class="stat-label">Kriteria</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><span>SAW</span></div>
                    <div class="stat-label">Metode</div>
                </div>
            </div>

            <div class="machine-login">
                <div id="mesin-3d" class="machine-login-host">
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
                        <clipPath id="porthole-login"><circle cx="180" cy="252" r="92"/></clipPath>
                        <g clip-path="url(#porthole-login)">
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
            </div>
        </div>

        <div class="panel-right">
            <div class="form-wrap">
                <div class="access-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                    Akses Aman &amp; Terenkripsi
                </div>

                <div class="form-title">Selamat Datang</div>
                <div class="form-subtitle">Masuk untuk mengakses sistem SPK</div>

                {{ $slot }}

                <div class="form-footer">
                    &copy; {{ date('Y') }} Doel Laundry &mdash; Sistem Pendukung Keputusan
                </div>
            </div>
        </div>

    </div>

    <script>
        function togglePwd() {
            const input = document.getElementById('password');
            const openEye = document.getElementById('eye-open');
            const closedEye = document.getElementById('eye-closed');
            if (input.type === 'password') {
                input.type = 'text';
                openEye.style.display = 'none';
                closedEye.style.display = 'block';
            } else {
                input.type = 'password';
                openEye.style.display = 'block';
                closedEye.style.display = 'none';
            }
        }
    </script>
</body>
</html>