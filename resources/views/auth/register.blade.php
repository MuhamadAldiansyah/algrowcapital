<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#021a12">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192x192.png">
    <title>Algrow Capital — Create Account</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        base: '#021a12',
                        surface: '#083022',
                        accent: '#2fd3a0',
                        accentDim: '#065f46',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #021a12;
            --panel: rgba(8, 48, 34, .76);
            --line: #1d5a42;
            --text: #eaf6f0;
            --mute: #8db3a4;
            --acc: #2fd3a0;
            --down: #e07a6a;
            color-scheme: dark;
        }
        * { box-sizing: border-box; }
        html, body {
            min-height: 100%;
            font-family: "Plus Jakarta Sans", system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
            touch-action: manipulation;
        }
        body {
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: calc(env(safe-area-inset-top, 0px) + 64px) 16px calc(env(safe-area-inset-bottom, 0px) + 74px);
            perspective: 1200px;
        }
        #c {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* Top bar back-to-landing navigation */
        .top-nav {
            position: fixed;
            top: calc(env(safe-area-inset-top, 0px) + 14px);
            left: 16px;
            right: 16px;
            z-index: 20;
            display: flex;
            justify-content: space-between;
            align-items: center;
            pointer-events: none;
        }
        .back-home {
            pointer-events: auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            border-radius: 999px;
            background: rgba(8, 48, 34, .82);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--line);
            color: var(--text);
            font-size: .84rem;
            font-weight: 700;
            text-decoration: none;
            transition: border-color .2s ease, transform .2s ease, color .2s ease;
        }
        .back-home:hover {
            border-color: var(--acc);
            color: var(--acc);
            transform: translateY(-1px);
        }
        .back-home svg { width: 16px; height: 16px; flex-shrink: 0; }

        /* 3D Glass Card */
        .card-3d {
            position: relative;
            z-index: 10;
            width: min(500px, 100%);
            background: var(--panel);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--line);
            border-radius: 24px;
            padding: 30px 26px;
            transform-style: preserve-3d;
            transform: rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
            transition: transform .2s ease-out;
            box-shadow: 0 40px 80px -30px rgba(0, 0, 0, .6), 0 0 0 1px rgba(47, 211, 160, .08);
            animation: cardIn 1s cubic-bezier(.2, .8, .2, 1) both;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateZ(-400px) rotateX(40deg); }
        }

        /* 3D Spinning Cube */
        .cube {
            width: 56px;
            height: 56px;
            margin: 0 auto 16px;
            position: relative;
            transform-style: preserve-3d;
            animation: spin 8s linear infinite;
            transform: translateZ(60px);
        }
        .cube i {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
            font-style: normal;
            font-weight: 800;
            font-size: 1.5rem;
            color: #02261b;
            background: linear-gradient(135deg, #5fe8bb, #14b98a);
            border: 1px solid #0b6b4f;
            border-radius: 10px;
        }
        .cube i:nth-child(1) { transform: translateZ(28px); }
        .cube i:nth-child(2) { transform: rotateY(90deg) translateZ(28px); }
        .cube i:nth-child(3) { transform: rotateY(180deg) translateZ(28px); }
        .cube i:nth-child(4) { transform: rotateY(-90deg) translateZ(28px); }
        @keyframes spin {
            to { transform: translateZ(60px) rotateY(360deg); }
        }

        /* Floating label */
        .float-group { position: relative; }
        .float-group input, .float-group select {
            transition: border-color .3s, box-shadow .3s, background .3s;
        }
        .float-group label {
            position: absolute;
            left: 48px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(141, 179, 164, .75);
            font-size: .92rem;
            font-weight: 500;
            pointer-events: none;
            transition: all .25s cubic-bezier(.4, 0, .2, 1);
            background: transparent;
            padding: 0 4px;
        }
        .float-group input:focus ~ label,
        .float-group input:not(:placeholder-shown) ~ label,
        .float-group select:focus ~ label,
        .float-group select:valid ~ label {
            top: 0;
            left: 16px;
            font-size: .65rem;
            font-weight: 700;
            color: #2fd3a0;
            background: linear-gradient(to bottom, rgba(8, 48, 34, .95) 50%, rgba(8, 48, 34, .65) 100%);
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .float-group.has-error input:focus ~ label,
        .float-group.has-error input:not(:placeholder-shown) ~ label,
        .float-group.has-error select:focus ~ label,
        .float-group.has-error select:valid ~ label {
            color: #f87171;
        }
        .float-group.has-error input, .float-group.has-error select {
            border-color: rgba(248, 113, 113, .45);
        }
        .float-group.has-error input:focus, .float-group.has-error select:focus {
            border-color: rgba(248, 113, 113, .65);
            box-shadow: 0 0 0 4px rgba(248, 113, 113, .08);
        }

        /* Shimmer & Entrance */
        .btn-shimmer { position: relative; overflow: hidden; }
        .btn-shimmer::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 60%; height: 100%;
            background: linear-gradient(105deg, transparent 20%, rgba(255, 255, 255, .15) 50%, transparent 80%);
            animation: shimmer 3s ease-in-out infinite;
        }
        @keyframes shimmer { 0%, 100% { left: -100%; } 50% { left: 150%; } }
        .entrance { opacity: 0; transform: translateY(18px); animation: enterUp .6s cubic-bezier(.16, 1, .3, 1) forwards; }
        @keyframes enterUp { to { opacity: 1; transform: translateY(0); } }

        /* Password strength bar */
        .strength-segment {
            height: 3px;
            border-radius: 2px;
            background: rgba(255, 255, 255, .08);
            transition: background .3s;
            flex: 1;
        }

        /* Search Dropdown */
        .search-results-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            margin-top: 8px;
            background: #06261d;
            border: 1px solid var(--line);
            border-radius: 16px;
            overflow: hidden;
            z-index: 50;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .55);
            display: none;
        }
        .search-results-dropdown.active { display: block; }
        .search-result-item {
            padding: 12px 16px;
            cursor: pointer;
            transition: background .2s;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .search-result-item:hover { background: rgba(47, 211, 160, .15); }
        .search-result-item .icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #2fd3a0;
        }

        /* Footer & Ticker Tape */
        .foot-copy {
            position: relative;
            z-index: 10;
            margin-top: 16px;
            color: var(--mute);
            font-size: .74rem;
            text-align: center;
        }
        .tape {
            position: fixed;
            left: 0;
            right: 0;
            bottom: env(safe-area-inset-bottom, 0px);
            z-index: 15;
            border-top: 1px solid var(--line);
            background: rgba(2, 26, 18, .86);
            backdrop-filter: blur(8px);
            overflow: hidden;
            white-space: nowrap;
            font-size: .8rem;
            padding: 8px 0;
        }
        .tape div { display: inline-block; animation: run 30s linear infinite; }
        .tape span { margin: 0 18px; }
        .up { color: var(--acc); }
        .dn { color: var(--down); }
        @keyframes run { to { transform: translateX(-50%); } }

        @media (max-width: 480px) {
            .card-3d { padding: 24px 18px; border-radius: 20px; }
            .top-nav { top: calc(env(safe-area-inset-top, 0px) + 10px); left: 12px; right: 12px; }
            .back-home { padding: 8px 13px; font-size: .8rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            .cube, .tape div, .card-3d { animation: none; }
        }
    </style>
</head>

<body>
    <canvas id="c" aria-hidden="true"></canvas>

    <div class="top-nav">
        <a href="{{ route('landing') }}" class="back-home">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    <div class="card-3d" id="card">
        <!-- Logo -->
        <div class="text-center mb-7">
            <div class="cube" aria-hidden="true"><i>A</i><i>A</i><i>A</i><i>A</i></div>
            <h1 class="text-[24px] font-extrabold tracking-tight text-accent">Algrow Capital</h1>
            <p class="text-[#8db3a4] mt-1.5 text-[13px] font-medium tracking-wide" id="step-subtitle">
                Create your new account
            </p>
            <div class="flex justify-center items-center gap-2 mt-4 mb-1" id="progress-dots"></div>
        </div>

        <!-- Form -->
        <form action="{{ route('register') }}" method="POST" id="registerForm" onkeydown="return handleEnter(event)">
            @csrf
            <input type="hidden" name="role_type" id="role_type" value="{{ old('role_type') }}">
            <input type="hidden" name="mitra_category" id="mitra_category" value="{{ old('mitra_category', 'new') }}">
            <input type="hidden" name="mitra_account_id" id="mitra_account_id" value="{{ old('mitra_account_id') }}">

            <!-- STEP 0: Role Selection -->
            <div id="step-0" class="step-section space-y-4">
                <h2 class="text-white text-lg font-bold text-center mb-4">Select Your Role</h2>
                <div class="grid grid-cols-2 gap-4">
                    <button type="button" onclick="selectRole('owner')" class="h-[120px] rounded-2xl bg-black/20 border border-[#1d5a42] text-white flex flex-col items-center justify-center hover:bg-emerald-500/10 hover:border-accent hover:-translate-y-1 transition-all gap-2 entrance" style="animation-delay:.1s">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span class="font-bold text-[14px]">Asset manager</span>
                    </button>
                    <button type="button" onclick="selectRole('user')" class="h-[120px] rounded-2xl bg-black/20 border border-[#1d5a42] text-white flex flex-col items-center justify-center hover:bg-emerald-500/10 hover:border-accent hover:-translate-y-1 transition-all gap-2 entrance" style="animation-delay:.15s">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span class="font-bold text-[14px]">Mitra</span>
                    </button>
                </div>
            </div>

            <!-- STEP: Mitra Category Selection (New vs Existing) -->
            <div id="step-mitra-category" class="step-section hidden space-y-4">
                <h2 class="text-white text-lg font-bold text-center mb-1">Status Kemitraan Anda</h2>
                <p class="text-[#8db3a4] text-xs text-center mb-4">Pilih kategori pendaftaran Anda sebagai Mitra</p>

                <div class="space-y-3">
                    <button type="button" onclick="selectMitraCategory('new')" class="w-full p-4 rounded-2xl bg-black/20 border border-emerald-500/35 text-white flex items-center gap-4 hover:bg-emerald-500/10 hover:border-accent hover:-translate-y-0.5 transition-all text-left entrance" style="animation-delay:.1s">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-600 flex items-center justify-center shrink-0 text-[#02261b] shadow-md">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-white text-[15px] flex items-center gap-2 flex-wrap">
                                <span>Mitra Baru Algrow Capital</span>
                                <span class="px-2 py-0.5 text-[10px] bg-emerald-500/20 text-emerald-300 font-extrabold rounded-md border border-emerald-500/30">Publik</span>
                            </h3>
                            <p class="text-xs text-slate-300 mt-0.5">Belum pernah terdaftar, ingin bergabung ke kemitraan IPO tanpa modal.</p>
                        </div>
                    </button>

                    <button type="button" onclick="selectMitraCategory('existing')" class="w-full p-4 rounded-2xl bg-black/20 border border-[#1d5a42] text-white flex items-center gap-4 hover:bg-white/[.08] hover:border-slate-400 hover:-translate-y-0.5 transition-all text-left entrance" style="animation-delay:.2s">
                        <div class="w-12 h-12 rounded-xl bg-black/30 border border-[#1d5a42] flex items-center justify-center shrink-0 text-slate-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-white text-[15px]">Sudah Terdata di Perusahaan</h3>
                            <p class="text-xs text-[#8db3a4] mt-0.5">Akun sekuritas sudah didaftarkan sebelumnya oleh admin/perusahaan.</p>
                        </div>
                    </button>
                </div>

                <div class="mt-4 entrance" style="animation-delay:.3s">
                    <button type="button" onclick="prevStep()" class="w-full h-[48px] rounded-2xl bg-black/20 border border-[#1d5a42] text-slate-300 font-semibold text-sm flex items-center justify-center gap-2 hover:bg-white/[.08] hover:text-white transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                        Kembali ke Pilihan Peran
                    </button>
                </div>
            </div>

            <!-- STEP: Data Diri Mitra Baru -->
            <div id="step-new-mitra-data" class="step-section hidden space-y-4">
                <h2 class="text-white text-lg font-bold text-center mb-1">Data Diri & Rekening</h2>
                <p class="text-[#8db3a4] text-xs text-center mb-4">Lengkapi data diri dan rekening bank untuk pencairan profit</p>

                <div class="float-group @error('full_name') has-error @enderror entrance" style="animation-delay:.1s">
                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[48px] pr-4 text-white text-base outline-none focus:border-accent focus:shadow-[0_0_0_3px_rgba(47,211,160,.2)] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <label>Nama Lengkap (Sesuai KTP)</label>
                    @error('full_name') <p class="text-red-400 text-[11px] font-medium mt-1.5 pl-1">{{ $message }}</p> @enderror
                </div>

                <div class="float-group @error('phone') has-error @enderror entrance" style="animation-delay:.15s">
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[48px] pr-4 text-white text-base outline-none focus:border-accent focus:shadow-[0_0_0_3px_rgba(47,211,160,.2)] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                    <label>Nomor WhatsApp Aktif</label>
                    @error('phone') <p class="text-red-400 text-[11px] font-medium mt-1.5 pl-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 entrance" style="animation-delay:.2s">
                    <div class="float-group @error('bank_rdn') has-error @enderror">
                        <input type="text" id="bank_rdn" name="bank_rdn" value="{{ old('bank_rdn') }}" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[44px] pr-3 text-white text-sm outline-none focus:border-accent transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        <label style="left:44px;">Bank RDN (mis: BCA)</label>
                    </div>
                    <div class="float-group @error('rdn_account') has-error @enderror">
                        <input type="text" id="rdn_account" name="rdn_account" value="{{ old('rdn_account') }}" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[44px] pr-3 text-white text-sm outline-none focus:border-accent transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                        <label style="left:44px;">No. Rekening RDN</label>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 entrance" style="animation-delay:.25s">
                    <div class="float-group @error('personal_bank') has-error @enderror">
                        <input type="text" id="personal_bank" name="personal_bank" value="{{ old('personal_bank') }}" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[44px] pr-3 text-white text-sm outline-none focus:border-accent transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <label style="left:44px;">Bank Pribadi (mis: BCA)</label>
                    </div>
                    <div class="float-group @error('no_rek') has-error @enderror">
                        <input type="text" id="no_rek" name="no_rek" value="{{ old('no_rek') }}" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[44px] pr-3 text-white text-sm outline-none focus:border-accent transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <label style="left:44px;">No. Rekening Pribadi</label>
                    </div>
                </div>

                <div class="flex gap-3 mt-4 entrance" style="animation-delay:.3s">
                    <button type="button" onclick="prevStep()" class="w-[56px] h-[54px] rounded-2xl bg-black/20 border border-[#1d5a42] text-white flex items-center justify-center hover:bg-white/[.08] transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg></button>
                    <button type="button" onclick="nextStep()" class="flex-1 btn-shimmer h-[54px] rounded-2xl bg-gradient-to-r from-[#3fe0a8] to-[#14b98a] text-[#02261b] font-extrabold text-[15px] tracking-wide shadow-lg shadow-emerald-600/25 hover:opacity-95 transition-all flex items-center justify-center gap-2.5">
                        Lanjut ke Akun Sekuritas <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- STEP: Data Akun Sekuritas (Mitra Baru) -->
            <div id="step-new-mitra-sekuritas" class="step-section hidden space-y-4">
                <h2 class="text-white text-lg font-bold text-center mb-1">Akun Sekuritas</h2>
                <p class="text-[#8db3a4] text-xs text-center mb-4">Masukkan data akun sekuritas Stockbit / Ajaib Anda</p>

                <div class="float-group @error('platform') has-error @enderror entrance" style="animation-delay:.1s">
                    <select id="platform" name="platform" class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[48px] pr-4 text-white text-base outline-none focus:border-accent transition-all appearance-none cursor-pointer">
                        <option value="Stockbit" class="bg-surface text-white" {{ old('platform', 'Stockbit') == 'Stockbit' ? 'selected' : '' }}>Stockbit</option>
                        <option value="Ajaib" class="bg-surface text-white" {{ old('platform') == 'Ajaib' ? 'selected' : '' }}>Ajaib</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute right-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 pointer-events-none" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                    <label style="top:0;left:16px;font-size:.65rem;font-weight:700;color:#2fd3a0;background:linear-gradient(to bottom, rgba(8,48,34,.95) 50%, rgba(8,48,34,.65) 100%);letter-spacing:.06em;text-transform:uppercase;">Pilih Sekuritas</label>
                    @error('platform') <p class="text-red-400 text-[11px] font-medium mt-1.5 pl-1">{{ $message }}</p> @enderror
                </div>

                <div class="float-group @error('sekuritas_username') has-error @enderror entrance" style="animation-delay:.15s">
                    <input type="text" id="sekuritas_username" name="sekuritas_username" value="{{ old('sekuritas_username') }}" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[48px] pr-4 text-white text-base outline-none focus:border-accent focus:shadow-[0_0_0_3px_rgba(47,211,160,.2)] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <label>Username Akun Sekuritas</label>
                    @error('sekuritas_username') <p class="text-red-400 text-[11px] font-medium mt-1.5 pl-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 entrance" style="animation-delay:.2s">
                    <div class="float-group @error('sekuritas_password') has-error @enderror relative">
                        <input type="password" id="sekuritas_password" name="sekuritas_password" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[44px] pr-10 text-white text-sm outline-none focus:border-accent transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                        <label style="left:44px;">Password Sekuritas</label>
                        <button type="button" onclick="togglePassword('sekuritas_password','pw-icon-sek')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-accent p-1">
                            <svg id="pw-icon-sek" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <div class="float-group @error('sekuritas_pin') has-error @enderror relative">
                        <input type="password" id="sekuritas_pin" name="sekuritas_pin" placeholder=" " maxlength="8" class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[44px] pr-10 text-white text-sm outline-none focus:border-accent transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <label style="left:44px;">PIN Transaksi</label>
                        <button type="button" onclick="togglePassword('sekuritas_pin','pin-icon-sek')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-accent p-1">
                            <svg id="pin-icon-sek" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>

                <div class="flex gap-3 mt-4 entrance" style="animation-delay:.25s">
                    <button type="button" onclick="prevStep()" class="w-[56px] h-[54px] rounded-2xl bg-black/20 border border-[#1d5a42] text-white flex items-center justify-center hover:bg-white/[.08] transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg></button>
                    <button type="button" onclick="nextStep()" class="flex-1 btn-shimmer h-[54px] rounded-2xl bg-gradient-to-r from-[#3fe0a8] to-[#14b98a] text-[#02261b] font-extrabold text-[15px] tracking-wide shadow-lg shadow-emerald-600/25 hover:opacity-95 transition-all flex items-center justify-center gap-2.5">
                        Lanjut ke Akun Web <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- STEP: Company Name (Fund Manager Only) -->
            <div id="step-company" class="step-section hidden space-y-4">
                <h2 class="text-white text-lg font-bold text-center mb-4">Informasi Grup Anda</h2>
                <div class="float-group @error('company_name') has-error @enderror entrance" style="animation-delay:.1s">
                    <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[48px] pr-4 text-white text-base outline-none focus:border-accent focus:shadow-[0_0_0_3px_rgba(47,211,160,.2)] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z"/></svg>
                    <label>Nama Grup / Perusahaan Anda</label>
                    @error('company_name') <p class="text-red-400 text-[11px] font-medium mt-1.5 pl-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex gap-3 mt-4 entrance" style="animation-delay:.2s">
                    <button type="button" onclick="prevStep()" class="w-[56px] h-[54px] rounded-2xl bg-black/20 border border-[#1d5a42] text-white flex items-center justify-center hover:bg-white/[.08] transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg></button>
                    <button type="button" onclick="nextStep()" class="flex-1 btn-shimmer h-[54px] rounded-2xl bg-gradient-to-r from-[#3fe0a8] to-[#14b98a] text-[#02261b] font-extrabold text-[15px] tracking-wide shadow-lg shadow-emerald-600/25 hover:opacity-95 transition-all flex items-center justify-center gap-2.5">
                        Lanjut <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- STEP: Tenant Selection (Mitra Only) -->
            <div id="step-tenant" class="step-section hidden space-y-4">
                <h2 class="text-white text-lg font-bold text-center mb-4">Pilih Perusahaan Induk</h2>
                <div class="float-group @error('tenant_id') has-error @enderror entrance" style="animation-delay:.1s">
                    <select id="tenant_id" name="tenant_id" class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[48px] pr-4 text-white text-base outline-none focus:border-accent transition-all appearance-none cursor-pointer">
                        <option value="" class="bg-surface text-white">-- Pilih Perusahaan --</option>
                    </select>
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute right-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 pointer-events-none" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                    <label style="top:0;left:16px;font-size:.65rem;font-weight:700;color:#2fd3a0;background:linear-gradient(to bottom, rgba(8,48,34,.95) 50%, rgba(8,48,34,.65) 100%);letter-spacing:.06em;text-transform:uppercase;">Pilih Perusahaan</label>
                    @error('tenant_id') <p class="text-red-400 text-[11px] font-medium mt-1.5 pl-1">{{ $message }}</p> @enderror
                </div>
                <div class="flex gap-3 mt-4 entrance" style="animation-delay:.2s">
                    <button type="button" onclick="prevStep()" class="w-[56px] h-[54px] rounded-2xl bg-black/20 border border-[#1d5a42] text-white flex items-center justify-center hover:bg-white/[.08] transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg></button>
                    <button type="button" onclick="nextStep()" class="flex-1 btn-shimmer h-[54px] rounded-2xl bg-gradient-to-r from-[#3fe0a8] to-[#14b98a] text-[#02261b] font-extrabold text-[15px] tracking-wide shadow-lg shadow-emerald-600/25 hover:opacity-95 transition-all flex items-center justify-center gap-2.5">
                        Lanjut <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- STEP: Mitra Account Selection (Mitra Only) -->
            <div id="step-mitra" class="step-section hidden space-y-4">
                <h2 class="text-white text-lg font-bold text-center mb-4">Cari Akun Mitra Anda</h2>
                <div class="relative z-20">
                    <div class="float-group @error('mitra_account_id') has-error @enderror entrance" style="animation-delay:.1s">
                        <input type="text" id="mitra_search_input" placeholder=" " autocomplete="off" oninput="searchMitraDebounce(this.value)" onfocus="document.getElementById('search_mitra_dropdown').classList.add('active')" class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[48px] pr-12 text-white text-base outline-none focus:border-accent focus:shadow-[0_0_0_3px_rgba(47,211,160,.2)] transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <svg id="mitra_selected_icon" xmlns="http://www.w3.org/2000/svg" class="absolute right-4 top-1/2 -translate-y-1/2 h-5 w-5 text-accent hidden" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        <label>Ketik Nama Mitra Anda</label>
                        @error('mitra_account_id') <p class="text-red-400 text-[11px] font-medium mt-1.5 pl-1">{{ $message }}</p> @enderror
                    </div>
                    <div id="search_mitra_dropdown" class="search-results-dropdown">
                        <div class="p-3 text-sm text-[#8db3a4] text-center" id="search_mitra_info">Ketik nama untuk mencari...</div>
                        <div id="search_mitra_list" class="flex flex-col"></div>
                    </div>
                </div>

                <div class="flex gap-3 mt-4 entrance" style="animation-delay:.2s">
                    <button type="button" onclick="prevStep()" class="w-[56px] h-[54px] rounded-2xl bg-black/20 border border-[#1d5a42] text-white flex items-center justify-center hover:bg-white/[.08] transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg></button>
                    <button type="button" onclick="nextStep()" class="flex-1 btn-shimmer h-[54px] rounded-2xl bg-gradient-to-r from-[#3fe0a8] to-[#14b98a] text-[#02261b] font-extrabold text-[15px] tracking-wide shadow-lg shadow-emerald-600/25 hover:opacity-95 transition-all flex items-center justify-center gap-2.5">
                        Lanjut <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- STEP: Email -->
            <div id="step-email" class="step-section hidden space-y-4">
                <h2 class="text-white text-lg font-bold text-center mb-4">Verifikasi Email Anda</h2>
                <div class="float-group @error('email') has-error @enderror entrance" style="animation-delay:.1s">
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[48px] pr-4 text-white text-base outline-none focus:border-accent focus:shadow-[0_0_0_3px_rgba(47,211,160,.2)] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    <label>Email Address</label>
                    @error('email') <p class="text-red-400 text-[11px] font-medium mt-1.5 pl-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 mt-4 entrance" style="animation-delay:.2s">
                    <button type="button" onclick="prevStep()" class="w-[56px] h-[54px] rounded-2xl bg-black/20 border border-[#1d5a42] text-white flex items-center justify-center hover:bg-white/[.08] transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg></button>
                    <button type="button" onclick="nextStep()" class="flex-1 btn-shimmer h-[54px] rounded-2xl bg-gradient-to-r from-[#3fe0a8] to-[#14b98a] text-[#02261b] font-extrabold text-[15px] tracking-wide shadow-lg shadow-emerald-600/25 hover:opacity-95 transition-all flex items-center justify-center gap-2.5">
                        Lanjut <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- STEP: Password & Submit -->
            <div id="step-password" class="step-section hidden space-y-4">
                <h2 class="text-white text-lg font-bold text-center mb-4">Atur Kata Sandi</h2>
                <div class="float-group @error('password') has-error @enderror entrance" style="animation-delay:.1s">
                    <input type="password" id="password" name="password" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[48px] pr-12 text-white text-base outline-none focus:border-accent focus:shadow-[0_0_0_3px_rgba(47,211,160,.2)] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                    <label>Password</label>
                    <button type="button" onclick="togglePassword('password','pw-icon-1')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-accent transition-colors p-1"><svg id="pw-icon-1" xmlns="http://www.w3.org/2000/svg" class="h-[16px] w-[16px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                    @error('password') <p class="text-red-400 text-[11px] font-medium mt-1.5 pl-1">{{ $message }}</p> @enderror
                </div>

                <div class="float-group entrance" style="animation-delay:.2s">
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder=" " class="w-full h-[54px] rounded-2xl bg-black/25 border border-[#1d5a42] pl-[48px] pr-12 text-white text-base outline-none focus:border-accent focus:shadow-[0_0_0_3px_rgba(47,211,160,.2)] transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 h-[18px] w-[18px] text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                    <label>Confirm Password</label>
                    <button type="button" onclick="togglePassword('password_confirmation','pw-icon-2')" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-accent transition-colors p-1"><svg id="pw-icon-2" xmlns="http://www.w3.org/2000/svg" class="h-[16px] w-[16px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></button>
                </div>

                <div class="entrance" style="animation-delay:.3s">
                    <div class="flex gap-1.5 px-1" id="strength-bar">
                        <div class="strength-segment" data-i="0"></div><div class="strength-segment" data-i="1"></div><div class="strength-segment" data-i="2"></div><div class="strength-segment" data-i="3"></div>
                    </div>
                    <p class="text-[11px] font-medium mt-1.5 px-1 transition-colors" id="strength-text" style="color:rgba(141,179,164,.6)"></p>
                </div>

                <div class="flex gap-3 mt-4 entrance" style="animation-delay:.4s">
                    <button type="button" onclick="prevStep()" class="w-[56px] h-[54px] rounded-2xl bg-black/20 border border-[#1d5a42] text-white flex items-center justify-center hover:bg-white/[.08] transition-all"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg></button>
                    <button type="submit" class="flex-1 btn-shimmer h-[54px] rounded-2xl bg-gradient-to-r from-[#3fe0a8] to-[#14b98a] text-[#02261b] font-extrabold text-[15px] tracking-wide shadow-lg shadow-emerald-600/25 hover:opacity-95 transition-all flex items-center justify-center gap-2.5">
                        Buat Akun <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </button>
                </div>
            </div>
        </form>

        <!-- Divider -->
        <div class="flex items-center gap-4 my-5">
            <div class="flex-1 h-px bg-[#1d5a42]"></div>
            <span class="text-[11px] text-[#8db3a4] font-semibold uppercase tracking-widest">or</span>
            <div class="flex-1 h-px bg-[#1d5a42]"></div>
        </div>

        <!-- Login link -->
        <p class="text-center text-[#8db3a4] text-[13px] font-medium">
            Already have an account?
            <a href="{{ route('login') }}" class="text-accent hover:underline font-bold transition-colors">
                Sign In
            </a>
        </p>
    </div>

    <footer class="foot-copy">&copy; {{ date('Y') }} Algrow Capital. All rights reserved.</footer>
    <div class="tape" aria-hidden="true"><div id="tape"></div></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
        // ── Navigation Flow Logic ──
        const flows = {
            owner: ['step-0', 'step-company', 'step-email', 'step-password'],
            user_new: ['step-0', 'step-mitra-category', 'step-new-mitra-data', 'step-new-mitra-sekuritas', 'step-email', 'step-password'],
            user_existing: ['step-0', 'step-mitra-category', 'step-tenant', 'step-mitra', 'step-email', 'step-password']
        };

        let currentFlow = [];
        let currentStepIndex = 0;

        const oldRole = "{{ old('role_type') }}";
        const oldMitraCategory = "{{ old('mitra_category', 'new') }}";
        const hasPasswordError = {{ $errors->has('password') ? 'true' : 'false' }};
        const hasEmailError = {{ $errors->has('email') ? 'true' : 'false' }};
        const hasNewMitraError = {{ $errors->has('full_name') || $errors->has('phone') ? 'true' : 'false' }};
        const hasSekuritasError = {{ $errors->has('sekuritas_username') || $errors->has('sekuritas_password') || $errors->has('sekuritas_pin') ? 'true' : 'false' }};
        const hasExistingMitraError = {{ $errors->has('mitra_account_id') || $errors->has('tenant_id') ? 'true' : 'false' }};

        if (oldRole) {
            document.getElementById('role_type').value = oldRole;
            document.getElementById('mitra_category').value = oldMitraCategory;
            currentFlow = oldRole === 'owner' ? flows.owner : (oldMitraCategory === 'existing' ? flows.user_existing : flows.user_new);

            if (hasPasswordError) {
                currentStepIndex = currentFlow.indexOf('step-password');
            } else if (hasEmailError) {
                currentStepIndex = currentFlow.indexOf('step-email');
            } else if (hasSekuritasError && currentFlow.includes('step-new-mitra-sekuritas')) {
                currentStepIndex = currentFlow.indexOf('step-new-mitra-sekuritas');
            } else if (hasNewMitraError && currentFlow.includes('step-new-mitra-data')) {
                currentStepIndex = currentFlow.indexOf('step-new-mitra-data');
            } else if (hasExistingMitraError) {
                currentStepIndex = currentFlow.indexOf('step-mitra');
            } else {
                currentStepIndex = 1;
            }

            if (oldRole === 'user' && oldMitraCategory === 'existing') {
                fetchCompanies();
                if ('{{ old("mitra_account_id") }}') {
                    document.getElementById('mitra_search_input').value = "Mitra ID: {{ old('mitra_account_id') }}";
                    document.getElementById('mitra_selected_icon').classList.remove('hidden');
                }
            }
            updateView();
        } else {
            currentFlow = flows.user_new;
            currentStepIndex = 0;
            updateView();
        }

        function selectRole(role) {
            document.getElementById('role_type').value = role;
            if (role === 'owner') {
                currentFlow = flows.owner;
                currentStepIndex = 1;
            } else {
                const cat = document.getElementById('mitra_category').value || 'new';
                currentFlow = cat === 'existing' ? flows.user_existing : flows.user_new;
                currentStepIndex = 1;
            }
            updateView();
        }

        function selectMitraCategory(category) {
            document.getElementById('mitra_category').value = category;
            if (category === 'existing') {
                currentFlow = flows.user_existing;
                fetchCompanies();
            } else {
                currentFlow = flows.user_new;
            }
            currentStepIndex = 2;
            updateView();
        }

        function nextStep() {
            if (!validateCurrentStep()) return;
            if (currentStepIndex < currentFlow.length - 1) {
                currentStepIndex++;
                updateView();
            }
        }

        function prevStep() {
            if (currentStepIndex > 0) {
                currentStepIndex--;
                updateView();
            }
        }

        function updateView() {
            document.querySelectorAll('.step-section').forEach(el => el.classList.add('hidden'));
            const currentStepId = currentFlow[currentStepIndex];
            const currentStepEl = document.getElementById(currentStepId);
            if (currentStepEl) {
                currentStepEl.classList.remove('hidden');
                const entrances = currentStepEl.querySelectorAll('.entrance');
                entrances.forEach(el => {
                    el.style.animation = 'none';
                    el.offsetHeight;
                    el.style.animation = null;
                });
            }

            const totalDots = currentFlow.length - 1;
            const dotsContainer = document.getElementById('progress-dots');
            if (currentStepIndex === 0) {
                dotsContainer.innerHTML = '';
            } else {
                let html = '';
                for (let i = 1; i <= totalDots; i++) {
                    if (i === currentStepIndex) {
                        html += '<div class="w-8 h-1.5 rounded-full bg-accent transition-all duration-300"></div>';
                    } else if (i < currentStepIndex) {
                        html += '<div class="w-2 h-1.5 rounded-full bg-emerald-500/50 transition-all duration-300"></div>';
                    } else {
                        html += '<div class="w-2 h-1.5 rounded-full bg-white/10 transition-all duration-300"></div>';
                    }
                }
                dotsContainer.innerHTML = html;
            }
        }

        function validateCurrentStep() {
            const stepId = currentFlow[currentStepIndex];
            let isValid = true;

            if (stepId === 'step-company') {
                const input = document.getElementById('company_name');
                if (!input.value.trim()) { input.closest('.float-group').classList.add('has-error'); isValid = false; }
                else { input.closest('.float-group').classList.remove('has-error'); }
            } else if (stepId === 'step-new-mitra-data') {
                const nameInput = document.getElementById('full_name');
                const phoneInput = document.getElementById('phone');
                let valid = true;
                if (!nameInput.value.trim()) { nameInput.closest('.float-group').classList.add('has-error'); valid = false; }
                else { nameInput.closest('.float-group').classList.remove('has-error'); }
                if (!phoneInput.value.trim()) { phoneInput.closest('.float-group').classList.add('has-error'); valid = false; }
                else { phoneInput.closest('.float-group').classList.remove('has-error'); }
                isValid = valid;
            } else if (stepId === 'step-new-mitra-sekuritas') {
                const uInput = document.getElementById('sekuritas_username');
                const pInput = document.getElementById('sekuritas_password');
                const pinInput = document.getElementById('sekuritas_pin');
                let valid = true;
                if (!uInput.value.trim()) { uInput.closest('.float-group').classList.add('has-error'); valid = false; }
                else { uInput.closest('.float-group').classList.remove('has-error'); }
                if (!pInput.value.trim()) { pInput.closest('.float-group').classList.add('has-error'); valid = false; }
                else { pInput.closest('.float-group').classList.remove('has-error'); }
                if (!pinInput.value.trim()) { pinInput.closest('.float-group').classList.add('has-error'); valid = false; }
                else { pinInput.closest('.float-group').classList.remove('has-error'); }
                isValid = valid;
            } else if (stepId === 'step-tenant') {
                const input = document.getElementById('tenant_id');
                if (!input.value) { input.closest('.float-group').classList.add('has-error'); isValid = false; }
                else { input.closest('.float-group').classList.remove('has-error'); }
            } else if (stepId === 'step-mitra') {
                const input = document.getElementById('mitra_account_id');
                if (!input.value) { document.getElementById('mitra_search_input').closest('.float-group').classList.add('has-error'); isValid = false; }
                else { document.getElementById('mitra_search_input').closest('.float-group').classList.remove('has-error'); }
            } else if (stepId === 'step-email') {
                const input = document.getElementById('email');
                if (!input.value.trim() || !input.value.includes('@')) { input.closest('.float-group').classList.add('has-error'); isValid = false; }
                else { input.closest('.float-group').classList.remove('has-error'); }
            }
            return isValid;
        }

        function handleEnter(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const stepId = currentFlow[currentStepIndex];
                if (stepId !== 'step-password') { nextStep(); }
                else { document.getElementById('registerForm').submit(); }
                return false;
            }
            return true;
        }

        function fetchCompanies() {
            const tenantSelect = document.getElementById('tenant_id');
            if (tenantSelect.options.length <= 1) {
                fetch('/register/companies')
                    .then(res => res.json())
                    .then(data => {
                        data.forEach(company => {
                            const option = document.createElement('option');
                            option.value = company.id;
                            option.textContent = company.name;
                            option.className = 'bg-surface text-white';
                            tenantSelect.appendChild(option);
                        });
                        if ('{{ old("tenant_id") }}') {
                            tenantSelect.value = '{{ old("tenant_id") }}';
                        }
                    })
                    .catch(error => console.error('Error fetching companies:', error));
            }
        }

        let searchTimeout = null;
        function searchMitraDebounce(query) {
            const tenantId = document.getElementById('tenant_id').value;
            const info = document.getElementById('search_mitra_info');
            const list = document.getElementById('search_mitra_list');

            document.getElementById('mitra_account_id').value = '';
            document.getElementById('mitra_selected_icon').classList.add('hidden');

            if (!query || query.length < 2) {
                list.innerHTML = '';
                info.textContent = 'Ketik minimal 2 karakter...';
                info.style.display = 'block';
                return;
            }

            info.textContent = 'Mencari...';
            info.style.display = 'block';

            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                fetch(`/register/search-tenant-mitras/${tenantId}?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        list.innerHTML = '';
                        if (data.length === 0) {
                            info.textContent = 'Nama mitra tidak ditemukan.';
                        } else {
                            info.style.display = 'none';
                            data.forEach(mitra => {
                                const div = document.createElement('div');
                                div.className = 'search-result-item';
                                const initial = mitra.owner_name.charAt(0).toUpperCase();
                                div.innerHTML = `
                                    <div class="icon">${initial}</div>
                                    <div class="flex-1">
                                        <div class="text-white font-bold text-sm">${mitra.owner_name}</div>
                                        <div class="text-[#8db3a4] text-xs">${mitra.platform || 'Bebas'}</div>
                                    </div>
                                `;
                                div.onclick = () => selectMitra(mitra.id, mitra.owner_name);
                                list.appendChild(div);
                            });
                        }
                    });
            }, 300);
        }

        function selectMitra(id, name) {
            document.getElementById('mitra_account_id').value = id;
            const searchInput = document.getElementById('mitra_search_input');
            searchInput.value = name;
            document.getElementById('search_mitra_dropdown').classList.remove('active');
            document.getElementById('mitra_selected_icon').classList.remove('hidden');
            searchInput.closest('.float-group').classList.remove('has-error');
        }

        document.addEventListener('click', function(e) {
            const input = document.getElementById('mitra_search_input');
            const dropdown = document.getElementById('search_mitra_dropdown');
            if (input && dropdown && !input.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.innerHTML = isPassword
                ? '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>'
                : '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>';
        }

        const pwInput = document.getElementById('password');
        if (pwInput) {
            const segments = document.querySelectorAll('#strength-bar .strength-segment');
            const strengthText = document.getElementById('strength-text');
            const levels = [
                { label: '', color: 'transparent', fills: 0 },
                { label: 'Weak', color: '#f87171', fills: 1 },
                { label: 'Fair', color: '#fb923c', fills: 2 },
                { label: 'Good', color: '#facc15', fills: 3 },
                { label: 'Strong', color: '#2fd3a0', fills: 4 },
            ];
            pwInput.addEventListener('input', () => {
                const v = pwInput.value;
                let score = 0;
                if (v.length >= 6) score++;
                if (v.length >= 10) score++;
                if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
                if (/[0-9]/.test(v)) score++;
                if (/[^A-Za-z0-9]/.test(v)) score++;

                let level = 0;
                if (v.length === 0) level = 0;
                else if (score <= 1) level = 1;
                else if (score <= 2) level = 2;
                else if (score <= 3) level = 3;
                else level = 4;

                const l = levels[level];
                segments.forEach((seg, i) => { seg.style.background = i < l.fills ? l.color : 'rgba(255,255,255,.08)'; });
                strengthText.textContent = l.label;
                strengthText.style.color = l.color === 'transparent' ? 'rgba(141,179,164,.6)' : l.color;
            });
        }

        // ── 3D Candlestick & Ticker Tape (Matches Login Page) ──
        (function() {
            const tk = ['BBCA','BBRI','TLKM','ASII','BMRI','ANTM','GOTO','UNVR','ICBP','ADRO','INDF','PGAS'];
            const h = tk.map(t => {
                const v = (Math.random() * 6 - 2).toFixed(2);
                return '<span>' + t + ' <b class="' + (v >= 0 ? 'up' : 'dn') + '">' + (v >= 0 ? '▲ +' : '▼ ') + v.replace('.', ',') + '%</b></span>';
            }).join('');
            document.getElementById('tape').innerHTML = h + h;

            const cv = document.getElementById('c');
            const r = new THREE.WebGLRenderer({ canvas: cv, antialias: true, alpha: true });
            r.setPixelRatio(Math.min(devicePixelRatio, 2));
            const sc = new THREE.Scene();
            sc.fog = new THREE.Fog(0x021a12, 10, 38);
            const cam = new THREE.PerspectiveCamera(50, 1, .1, 100);
            sc.add(new THREE.AmbientLight(0xffffff, .5));
            const dl = new THREE.DirectionalLight(0xffffff, .9);
            dl.position.set(5, 10, 6);
            sc.add(dl);
            const grid = new THREE.GridHelper(80, 80, 0x2fd3a0, 0x0f4a35);
            grid.material.transparent = true;
            grid.material.opacity = .35;
            sc.add(grid);

            const upM = new THREE.MeshStandardMaterial({ color: 0x2fd3a0, roughness: .35, metalness: .3, emissive: 0x0a4a35 });
            const dnM = new THREE.MeshStandardMaterial({ color: 0xe07a6a, roughness: .35, metalness: .3, emissive: 0x3a120c });
            const wickG = new THREE.CylinderGeometry(.04, .04, 1, 6);
            const bodyG = new THREE.BoxGeometry(.5, 1, .5);
            const rows = [];
            for (let row = 0; row < 3; row++) {
                let p = 2;
                const g = new THREE.Group();
                g.position.set(0, 0, -4 - row * 6);
                for (let i = 0; i < 44; i++) {
                    const o = p, c = Math.max(.6, p + (Math.random() - .42) * 1), hi = Math.max(o, c) + Math.random() * .6, lo = Math.max(.05, Math.min(o, c) - Math.random() * .6);
                    p = c;
                    const m = c >= o ? upM : dnM, b = new THREE.Mesh(bodyG, m), w = new THREE.Mesh(wickG, m);
                    b.scale.y = Math.max(.08, Math.abs(c - o)); b.position.set(i * .9, (o + c) / 2, 0);
                    w.scale.y = hi - lo; w.position.set(i * .9, (hi + lo) / 2, 0);
                    g.add(b, w);
                }
                g.userData.len = 44 * .9;
                sc.add(g);
                rows.push(g);
            }

            const pts = [];
            for (let i = 0; i < 60; i++) pts.push(new THREE.Vector3(-26 + i * .9, 1 + i * .12 + Math.sin(i * .5) * .6, -1));
            const line = new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(pts), 300, .05, 8), new THREE.MeshBasicMaterial({ color: 0xd9b35b }));
            sc.add(line);

            const coins = [];
            for (let i = 0; i < 14; i++) {
                const c = new THREE.Mesh(new THREE.CylinderGeometry(.35, .35, .07, 32), new THREE.MeshStandardMaterial({ color: 0xd9b35b, metalness: .85, roughness: .25 }));
                c.position.set((Math.random() - .5) * 24, 1.5 + Math.random() * 7, -2 - Math.random() * 10);
                c.rotation.x = Math.PI / 2;
                c.userData.s = Math.random() * 6;
                sc.add(c);
                coins.push(c);
            }

            const card = document.getElementById('card');
            let mx = 0, my = 0, camZ = 14;
            addEventListener('pointermove', e => {
                mx = e.clientX / innerWidth - .5;
                my = e.clientY / innerHeight - .5;
                if (innerWidth > 768) {
                    card.style.setProperty('--ry', mx * 10 + 'deg');
                    card.style.setProperty('--rx', -my * 10 + 'deg');
                }
            });

            function sz() {
                r.setSize(innerWidth, innerHeight, false);
                cam.aspect = innerWidth / innerHeight;
                camZ = cam.aspect < 1 ? 18 : 14;
                cam.position.z = camZ;
                cam.updateProjectionMatrix();
            }
            addEventListener('resize', sz);
            sz();

            const red = matchMedia('(prefers-reduced-motion: reduce)').matches, t0 = performance.now();
            (function loop(n) {
                const t = (n - t0) / 1000;
                rows.forEach((g, i) => { const sp = red ? 0 : (.6 + i * .25); g.position.x = -((t * sp) % g.userData.len) - 8 + (i % 2) * 4; });
                coins.forEach(c => { c.rotation.z = t * 1.5 + c.userData.s; if (!red) c.position.y += Math.sin(t + c.userData.s) * .004; });
                cam.position.x += (mx * 3 - cam.position.x) * .05;
                cam.position.y += ((4 - my * 2) - cam.position.y) * .05;
                cam.position.z = camZ;
                cam.lookAt(0, 2.5, -6);
                r.render(sc, cam);
                requestAnimationFrame(loop);
            })(t0);
        })();
    </script>
</body>
</html>
