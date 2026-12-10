<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#021a14">
<title>Algrow Capital — Investasi Saham Tanpa Modal</title>
<meta name="claude:search" content="Landing page fintech kemitraan investasi saham dengan hero 3D: grafik batang tiga dimensi yang tumbuh di atas lantai grid dan bergerak mengikuti kursor. Berisi cara kerja empat langkah, keuntungan, platform sekuritas didukung, dan tentang perusahaan. Ada dua tab: Untuk Mitra dan Untuk Asset Manager, dengan fitur SaaS multi-tenant, bulk placement, profit sharing otomatis, dan wallet investor. Tema hijau gelap dengan aksen hijau toska.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#021a14;--panel:#06261d;--line:#123d31;--text:#eaf5f0;--mute:#8db3a4;--acc:#2fd3a0;color-scheme:dark;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media (prefers-color-scheme:light){:root:not([data-theme="dark"]){--bg:#f1f7f4;--panel:#fff;--line:#d3e5dc;--text:#06261d;--mute:#4d6d60;--acc:#0e9e72;color-scheme:light}}
:root[data-theme="dark"]{--bg:#021a14;--panel:#06261d;--line:#123d31;--text:#eaf5f0;--mute:#8db3a4;--acc:#2fd3a0}
*{box-sizing:border-box;margin:0}
html{scroll-padding-top:env(safe-area-inset-top,0px);scroll-behavior:smooth}
body{background:var(--bg);color:var(--text);font-family:"Plus Jakarta Sans",system-ui,sans-serif;line-height:1.6;overflow-x:hidden}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);z-index:10;background:var(--bg)}
header{position:sticky;top:env(safe-area-inset-top,0px);z-index:20;display:flex;justify-content:space-between;align-items:center;gap:16px;padding:14px 6vw;background:color-mix(in srgb,var(--bg) 88%,transparent);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border-bottom:1px solid var(--line)}
.logo{font-weight:800;font-size:1.15rem;letter-spacing:-.02em;white-space:nowrap}
.nav-actions{display:flex;align-items:center;gap:8px;flex-shrink:0}
.burger{display:none;align-items:center;justify-content:center;width:40px;height:40px;border-radius:10px;border:1px solid var(--line);background:var(--panel);color:var(--text);cursor:pointer;padding:0;transition:border-color .2s ease,background .2s ease}
.burger:hover{border-color:var(--acc)}
.burger svg{width:20px;height:20px}
.btn{display:inline-block;background:var(--acc);color:#02261b;font-weight:800;padding:12px 22px;border-radius:12px;text-decoration:none;border:0;transition:transform .2s ease,opacity .2s ease;white-space:nowrap}
.btn:hover{transform:translateY(-1px);opacity:.95}
.btn.ghost{background:transparent;color:var(--text);border:1px solid var(--line)}
.btn:focus-visible{outline:2px solid var(--text);outline-offset:3px}
.hero{position:relative;min-height:92vh;display:grid;place-items:center;text-align:center;overflow:hidden}
#c{position:fixed;inset:0;width:100%;height:100%;z-index:0;pointer-events:none}
.hero-in{position:relative;z-index:1;padding:40px 6vw;max-width:820px;pointer-events:none}
.hero-in a,.hero-in button{pointer-events:auto}
.pill{display:inline-block;border:1px solid var(--line);border-radius:99px;padding:4px 14px;font-size:.8rem;color:var(--mute);background:var(--panel)}
h1{font-size:clamp(2.2rem,6vw,4.2rem);line-height:1.05;letter-spacing:-.035em;margin:18px 0}
h1 span{color:var(--acc)}
.hero p{color:var(--mute);max-width:52ch;margin:0 auto 28px}
.stat{position:absolute;bottom:6vh;left:50%;transform:translateX(-50%);background:var(--panel);border:1px solid var(--line);border-radius:16px;padding:14px 28px;text-align:center;z-index:1}
.stat b{font-size:1.8rem;color:var(--acc)}.stat small{display:block;color:var(--mute)}
section{position:relative;z-index:1;padding:90px 6vw;max-width:1180px;margin:0 auto}
.two{perspective:900px}
h2{font-size:clamp(1.6rem,3.2vw,2.3rem);letter-spacing:-.025em;line-height:1.15;margin-bottom:12px}
.center{text-align:center}.center>p{color:var(--mute);max-width:56ch;margin:0 auto}
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:44px;perspective:900px}
.card{position:relative;background:color-mix(in srgb,var(--panel) 92%,transparent);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);border:1px solid var(--line);border-radius:18px;padding:30px 22px 24px;text-align:left;transform-style:preserve-3d}
main section{perspective:1100px}
.rv{transform:translateY(calc((1 - var(--p,1))*90px)) translateZ(calc((1 - var(--p,1))*-260px)) rotateX(calc((1 - var(--p,1))*40deg + var(--rx,0deg))) rotateY(var(--ry,0deg));opacity:var(--p,1);will-change:transform,opacity}
.card .n{position:absolute;top:-14px;left:-10px;width:32px;height:32px;border-radius:50%;background:var(--acc);color:#02261b;display:grid;place-items:center;font-weight:800}
.card h3{font-size:1.05rem;margin-bottom:6px}.card p{color:var(--mute);font-size:.9rem}
.two{display:grid;grid-template-columns:1fr 1fr;gap:50px;align-items:center}
.two ul{list-style:none;padding:0;margin-top:20px}
.two li{padding:10px 0 10px 30px;position:relative}.two li::before{content:"✓";position:absolute;left:0;color:var(--acc);font-weight:800}
.two li small{display:block;color:var(--mute)}
.plat{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:16px}
.plat div{background:var(--bg);border:1px solid var(--line);border-radius:14px;padding:26px;text-align:center;font-weight:800}
.about{max-width:760px}.about p{color:var(--mute);margin-bottom:16px}.about p b{color:var(--text)}
.note{background:var(--panel);border:1px solid var(--line);border-left:3px solid var(--acc);border-radius:12px;padding:18px 20px;margin:24px 0}
footer{position:relative;z-index:1;background:var(--bg);border-top:1px solid var(--line);padding:56px 6vw 28px;color:var(--mute);font-size:.88rem}
.fgrid{max-width:1180px;margin:0 auto;display:grid;grid-template-columns:2fr 1fr 1fr;gap:32px}
.fgrid b{display:block;color:var(--text);margin-bottom:10px}
.fgrid a{display:block;color:var(--mute);text-decoration:none;padding:3px 0}.fgrid a:hover,.fgrid a:focus-visible{color:var(--acc)}
.fgrid p{max-width:38ch}
.fbot{max-width:1180px;margin:36px auto 0;padding-top:20px;border-top:1px solid var(--line);display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px}
.ok::before{content:"";display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--acc);margin-right:8px}
@media (max-width:640px){.fgrid{grid-template-columns:1fr 1fr}.fgrid>div:first-child{grid-column:1/-1}}
.tabs{display:flex;align-items:center;gap:6px;margin:0 auto}
.tabs a{color:var(--mute);text-decoration:none;padding:6px 12px;border-radius:8px;font-size:.92rem;font-weight:600;white-space:nowrap;transition:color .2s ease,background .2s ease}
.tabs a:hover{color:var(--text)}
.tabs a.on{color:var(--acc);background:rgba(47,211,160,.12);border-bottom:2px solid var(--acc);border-radius:8px 8px 2px 2px}
button.btn{font:inherit;font-weight:800;cursor:pointer}
.stats{display:flex;flex-wrap:wrap;justify-content:center;gap:16px 40px;width:max-content;max-width:92vw}
.feat{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:40px;perspective:900px}
.feat .card{padding:28px}
.cta{padding:110px 6vw}
@media (max-width:860px){
header{flex-wrap:wrap;gap:10px;padding:12px 5vw}
.logo{order:1;font-size:1.1rem}
.burger{order:2;display:inline-flex}
.tabs{order:3;margin:0;width:100%;display:grid;grid-template-columns:1fr 1fr;gap:6px;background:var(--panel);border:1px solid var(--line);border-radius:12px;padding:4px}
.tabs a{text-align:center;margin:0;padding:8px 8px;font-size:.86rem;border-radius:8px}
.tabs a.on{background:var(--acc);color:#02261b;border-bottom:0;border-radius:8px;font-weight:800}
.nav-actions{display:none;position:absolute;top:100%;left:0;right:0;grid-template-columns:1fr 1fr;gap:10px;padding:14px 5vw 18px;background:color-mix(in srgb,var(--bg) 97%,transparent);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-bottom:1px solid var(--line);box-shadow:0 20px 45px rgba(0,0,0,.55)}
.nav-actions.open{display:grid}
.nav-actions .btn{text-align:center;padding:11px 14px;font-size:.9rem;width:100%}
.nav-actions .btn:only-child{grid-column:1/-1}
.feat{grid-template-columns:1fr}
.steps{grid-template-columns:1fr 1fr}
.two{grid-template-columns:1fr}
}
@media (max-width:520px){.steps{grid-template-columns:1fr}}

/* ── Algrow AI Chatbot Floating Widget (Scoped CSS) ── */
#algrowChatWidget{position:fixed;bottom:20px;right:20px;z-index:50;font-family:"Plus Jakarta Sans",system-ui,sans-serif}
#algrowChatWidget .hidden{display:none!important}
#chatbotToggleBtn{position:relative;display:flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:9999px;border:0;cursor:pointer;color:#fff;background:linear-gradient(135deg,#10b981,#0d9488);box-shadow:0 8px 25px rgba(16,185,129,.4);transition:transform .2s ease,box-shadow .2s ease}
#chatbotToggleBtn:hover{transform:scale(1.08);box-shadow:0 12px 35px rgba(16,185,129,.6)}
#chatbotToggleBtn:active{transform:scale(.95)}
#chatbotToggleBtn svg{width:28px;height:28px}
.chat-ping-wrap{position:absolute;top:4px;right:4px;display:flex;width:12px;height:12px}
.chat-ping-ring{position:absolute;inset:0;border-radius:9999px;background:#fff;opacity:.75;animation:chatPing 1.4s cubic-bezier(0,0,.2,1) infinite}
.chat-ping-dot{position:relative;width:12px;height:12px;border-radius:9999px;background:#a7f3d0}
@keyframes chatPing{75%,100%{transform:scale(2);opacity:0}}

#chatbotWindow{position:fixed;left:8px;right:8px;bottom:12px;top:64px;background:rgba(2,26,20,.98);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border:1px solid rgba(16,185,129,.3);border-radius:24px;box-shadow:0 25px 80px rgba(0,0,0,.85);display:flex;flex-direction:column;overflow:hidden}
@media (min-width:640px){#chatbotWindow{left:auto;top:auto;right:24px;bottom:86px;width:560px;height:680px;max-height:85vh;border-radius:28px}}
.chat-hdr{padding:16px 22px;background:linear-gradient(90deg,#042f22,#064a38);border-bottom:1px solid rgba(16,185,129,.25);display:flex;align-items:center;justify-content:space-between;gap:12px}
.chat-hdr-left{display:flex;align-items:center;gap:12px}
.chat-avatar-lg{width:40px;height:40px;border-radius:14px;background:linear-gradient(135deg,#34d399,#0d9488);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:1.1rem;flex-shrink:0}
.chat-title-row{display:flex;align-items:center;gap:8px}
.chat-title-row h3{font-size:1rem;font-weight:700;color:#fff;margin:0}
.chat-badge{padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700;background:rgba(16,185,129,.2);color:#6ee7b7;border:1px solid rgba(16,185,129,.3)}
.chat-sub{font-size:12px;color:rgba(167,243,208,.85);margin:2px 0 0}
.chat-close{background:transparent;border:0;color:#94a3b8;padding:8px;border-radius:12px;cursor:pointer;display:flex;align-items:center;justify-content:center}
.chat-close:hover{color:#fff;background:rgba(255,255,255,.1)}
.chat-close svg{width:22px;height:22px}

.chat-banner{padding:10px 20px;background:rgba(2,44,34,.8);border-bottom:1px solid rgba(16,185,129,.15);font-size:12px;color:rgba(110,231,183,.9);display:flex;align-items:center;gap:8px}
.chat-banner svg{width:16px;height:16px;color:#34d399;flex-shrink:0}

#chatMessages{flex:1;padding:20px;overflow-y:auto;display:flex;flex-direction:column;gap:16px;font-size:15px;line-height:1.6;color:#fff;scroll-behavior:smooth}
.chat-row{display:flex;align-items:flex-start;gap:10px}
.chat-row.user{justify-content:flex-end}
.chat-row.bot{justify-content:flex-start}
.chat-ai-dot{width:32px;height:32px;border-radius:9999px;background:rgba(16,185,129,.3);border:1px solid rgba(52,211,153,.5);display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;font-weight:800;flex-shrink:0;margin-top:4px}
.chat-bubble-user{background:linear-gradient(90deg,#059669,#0d9488);color:#fff;border-radius:16px 16px 4px 16px;padding:12px 18px;max-width:88%;font-weight:500;box-shadow:0 4px 12px rgba(0,0,0,.25);word-break:break-word}
.chat-bubble-bot{background:rgba(4,47,34,.95);border:1px solid rgba(16,185,129,.25);color:#fff;border-radius:16px 16px 16px 4px;padding:14px 18px;max-width:90%;box-shadow:0 4px 12px rgba(0,0,0,.25);word-break:break-word}
.chat-bubble-bot a.chat-link{color:#6ee7b7;text-decoration:underline;font-weight:600}
.chat-bubble-bot a.chat-wa-btn{display:inline-flex;align-items:center;gap:6px;background:#25D366;color:#fff;font-weight:700;padding:6px 12px;border-radius:10px;font-size:13px;text-decoration:none;margin:4px 0;box-shadow:0 4px 10px rgba(0,0,0,.25)}
.chat-bubble-bot a.chat-wa-btn:hover{background:#20ba59}
.chat-bubble-bot code{background:rgba(0,0,0,.55);padding:2px 6px;border-radius:6px;color:#6ee7b7;font-family:monospace;font-size:13px}

#quickQuestionsContainer{display:flex;flex-direction:column;gap:8px;padding-left:42px}
.chat-chip{text-align:left;font-family:inherit;font-size:14px;font-weight:500;background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);color:#a7f3d0;padding:10px 14px;border-radius:12px;cursor:pointer;transition:all .15s ease}
.chat-chip:hover{background:rgba(16,185,129,.2);border-color:#34d399}

#chatTypingIndicator{padding:8px 22px;display:flex;align-items:center;gap:10px;font-size:13px;color:#fff}
.chat-dots{display:flex;gap:5px}
.chat-dots span{width:8px;height:8px;border-radius:9999px;background:#34d399;animation:chatBounce 1s infinite}
.chat-dots span:nth-child(2){animation-delay:.15s}
.chat-dots span:nth-child(3){animation-delay:.3s}
@keyframes chatBounce{0%,80%,100%{transform:translateY(0)}40%{transform:translateY(-6px)}}

.chat-input-bar{padding:14px 16px;background:#032319;border-top:1px solid rgba(16,185,129,.25)}
#chatbotForm{display:flex;align-items:center;gap:10px}
#chatInput{flex:1;background:rgba(255,255,255,.1);border:1px solid rgba(16,185,129,.4);border-radius:14px;padding:12px 16px;font-size:15px;font-family:inherit;color:#fff!important;-webkit-text-fill-color:#fff!important;caret-color:#34d399!important;font-weight:500;outline:none}
#chatInput::placeholder{color:#94a3b8!important;-webkit-text-fill-color:#94a3b8!important}
#chatInput:focus{border-color:#34d399;box-shadow:0 0 0 2px rgba(52,211,153,.35)}
#chatSendBtn{background:linear-gradient(90deg,#10b981,#14b8a6);color:#fff;border:0;padding:12px;border-radius:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(16,185,129,.3);transition:transform .15s ease}
#chatSendBtn:hover{transform:scale(1.05)}
#chatSendBtn:disabled{opacity:.5;cursor:not-allowed}
#chatSendBtn svg{width:22px;height:22px}
.chat-foot-note{margin-top:8px;text-align:center;font-size:11px;color:rgba(148,163,184,.7)}
</style>
</head>
<body>
<header>
    <div class="logo">Algrow Capital</div>
    <nav class="tabs">
        <a href="#mitra" data-tab="mitra">Untuk Mitra</a>
        <a href="#asset-manager" data-tab="asset-manager">Untuk Asset Manager</a>
    </nav>
    <button type="button" class="burger" id="burgerBtn" aria-label="Buka menu akun" aria-expanded="false" aria-controls="navMenu">
        <svg id="burgerIconOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        <svg id="burgerIconClose" style="display:none" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
    <div class="nav-actions" id="navMenu">
        @auth
            <a href="{{ route('dashboard') }}" class="btn">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn ghost">Sign In</a>
            <a href="{{ route('register') }}" class="btn" id="cta">Gabung Sekarang</a>
        @endauth
    </div>
</header>

<canvas id="c" aria-hidden="true"></canvas>

<main class="view" data-view="mitra">
    <div class="hero">
        <div class="hero-in">
            <span class="pill">Kemitraan investasi saham</span>
            <h1>Investasi saham Indonesia <span>tanpa keluar modal</span></h1>
            <p>Kami menyediakan modal, Anda menyediakan akun sekuritas. Keuntungan dari setiap kenaikan saham dibagi bersama.</p>
            <button class="btn" type="button" onclick="document.getElementById('cara').scrollIntoView({behavior:'smooth'})">Lihat cara kerjanya</button>
        </div>
        <div class="stat"><b>+126,8%</b><small>Rata-rata return saham kelolaan</small></div>
    </div>

    <section id="cara" class="center">
        <h2>Bagaimana cara kerjanya?</h2>
        <p>Empat langkah sederhana, dengan alokasi saham dan pembagian profit yang tercatat jelas.</p>
        <div class="steps">
            <div class="card"><span class="n">1</span><h3>Mitra siapkan akun</h3><p>Akun sekuritas yang disepakati (Stockbit, Ajaib, dll.) disiapkan untuk dikelola.</p></div>
            <div class="card"><span class="n">2</span><h3>Algrow sediakan modal</h3><p>Seluruh modal berasal dari Algrow Capital. Mitra tidak menyetor sepeser pun.</p></div>
            <div class="card"><span class="n">3</span><h3>Eksekusi saham</h3><p>Dana dibelikan saham baru yang dinilai berpotensi untung tinggi.</p></div>
            <div class="card"><span class="n">4</span><h3>Bagi hasil profit</h3><p>Keuntungan dibagi sesuai kesepakatan di awal.</p></div>
        </div>
    </section>

    <section class="two">
        <div>
            <h2>Saling menguntungkan dan transparan</h2>
            <p style="color:var(--mute)">Mitra mendapat penghasilan pasif, kami mendapat peluang alokasi saham yang lebih besar.</p>
            <ul>
                <li>Tanpa risiko modal<small>Mitra tidak mengeluarkan uang, risiko kerugian modal ada di pihak kami.</small></li>
                <li>Peluang alokasi lebih besar<small>Banyak akun berarti peluang dapat jatah saham meningkat.</small></li>
                <li>Pengelolaan terstruktur<small>Strategi ditentukan tim analis berpengalaman.</small></li>
            </ul>
        </div>
        <div class="card">
            <h3>Platform yang didukung</h3>
            <div class="plat"><div>Stockbit</div><div>Ajaib</div></div>
            <p style="margin-top:16px">Akun tetap atas nama dan kendali penuh Mitra. Hanya dana yang dikelola bersama.</p>
        </div>
    </section>

    <section class="about center" id="tentang" style="margin:0 auto">
        <h2>Tentang Algrow Capital</h2>
        <div style="text-align:left;margin-top:24px">
            <p><b>Algrow Capital</b> adalah konsep kerja sama investasi yang berfokus pada saham Indonesia. Mitra cukup menyediakan akun sekuritas, modal sepenuhnya dari kami, dan dana diarahkan ke saham baru listing yang sudah dianalisis.</p>
            <div class="note"><b>Transparansi dan bagi hasil.</b> Jika investasi untung, profit dibagi antara Algrow Capital dan Mitra sesuai perjanjian yang disepakati di awal.</div>
            <p>Tujuannya sederhana: <b>tumbuh dan untung bersama</b>.</p>
        </div>
        <a href="{{ route('register') }}" class="btn" style="margin-top:12px">Bergabung sekarang</a>
    </section>
</main>

<main class="view" data-view="asset-manager" hidden>
    <div class="hero">
        <div class="hero-in">
            <span class="pill">SaaS multi-tenant B2B</span>
            <h1>Skalakan kapasitas <span>pengelolaan saham Anda</span></h1>
            <p>Kelola puluhan hingga ratusan akun sekuritas Mitra dari satu dasbor terpusat, lengkap dengan perhitungan profit sharing dan manajemen portofolio otomatis.</p>
            <a href="{{ route('register') }}" class="btn">Daftar sebagai Owner</a>
        </div>
        <div class="stat stats">
            <div><b>150+</b><small>Akun dikelola</small></div>
            <div><b>Rp 1,2 M</b><small>Dana kelolaan</small></div>
            <div><b>98%</b><small>Akurasi profit</small></div>
            <div><b>Otomatis</b><small>Rekapitulasi</small></div>
        </div>
    </div>

    <section class="center">
        <h2>Fitur khusus Asset Manager</h2>
        <p>Semua alat untuk menjalankan bisnis manajemen aset saham secara profesional dan akuntabel.</p>
        <div class="feat">
            <div class="card"><h3>Multi-tenant dan manajemen grup</h3><p>Daftarkan perusahaan Anda sebagai tenant, undang Mitra, dan kelompokkan akun mereka ke grup untuk monitoring, penugasan eksekusi, dan laporan per grup.</p></div>
            <div class="card"><h3>Eksekusi massal (bulk placement)</h3><p>Catat placement, jatah allotment, dan hasil penjualan saham ke puluhan akun sekaligus lewat Bulk Actions.</p></div>
            <div class="card"><h3>Profit sharing otomatis</h3><p>Pembagian keuntungan bersih untuk Owner, Investor, dan Mitra dihitung otomatis sesuai persentase yang Anda atur. Tanpa salah hitung Excel.</p></div>
            <div class="card"><h3>Wallet dan mutasi investor</h3><p>Dompet internal mencatat deposit dan withdraw investor serapi buku tabungan bank.</p></div>
        </div>
    </section>

    <section class="center cta">
        <h2>Siap menjadi Asset Manager profesional?</h2>
        <p>Daftarkan perusahaan Anda dan kelola portofolio klien dengan transparan dan efisien.</p>
        <a href="{{ route('register') }}" class="btn" style="margin-top:24px">Daftar sebagai Owner</a>
    </section>
</main>

<footer>
    <div class="fgrid">
        <div>
            <b style="font-size:1.1rem">Algrow Capital</b>
            <p id="fdesc">Mitra terpercaya investasi saham Indonesia. Kolaborasi modal dan akun untuk tumbuh bersama.</p>
        </div>
        <div>
            <b>Perusahaan</b>
            <a href="#tentang">Tentang Kami</a>
            <a href="#cara">Cara Kerja</a>
            <a href="#asset-manager">Harga &amp; Paket</a>
            <a href="https://wa.me/6287822421207?text=Halo%20Admin%20Algrow%20Capital,%20saya%20ingin%20bertanya" target="_blank" rel="noopener noreferrer">Kontak</a>
        </div>
        <div>
            <b>Legal</b>
            <a href="#privacy">Privacy Policy</a>
            <a href="#terms">Terms of Service</a>
            <a href="#risiko">Pernyataan Risiko</a>
        </div>
    </div>
    <div class="fbot">
        <span>&copy; {{ date('Y') }} Algrow Capital. All rights reserved.</span>
        <span class="ok">System Operational</span>
    </div>
</footer>

<!-- Algrow AI Chatbot Floating Widget -->
<div id="algrowChatWidget">
    <button id="chatbotToggleBtn" onclick="toggleChatbot()" type="button" aria-label="Customer Service & Panduan AI">
        <span class="chat-ping-wrap">
            <span class="chat-ping-ring"></span>
            <span class="chat-ping-dot"></span>
        </span>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 18v-6a9 9 0 0118 0v6" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3z" />
        </svg>
    </button>

    <div id="chatbotWindow" class="hidden">
        <div class="chat-hdr">
            <div class="chat-hdr-left">
                <div class="chat-avatar-lg">A</div>
                <div>
                    <div class="chat-title-row">
                        <h3>Algrow AI</h3>
                        <span class="chat-badge">Asisten Resmi</span>
                    </div>
                    <p class="chat-sub">Panduan Join, Akun Sekuritas, &amp; IPO Tanpa Modal</p>
                </div>
            </div>
            <button onclick="toggleChatbot()" type="button" aria-label="Tutup Chat" class="chat-close">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="chat-banner">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Fokus khusus panduan buat akun, sekuritas mitra, &amp; kemitraan IPO.</span>
        </div>

        <div id="chatMessages">
            <div class="chat-row bot">
                <div class="chat-ai-dot">AI</div>
                <div class="chat-bubble-bot">
                    <p style="font-weight:600;margin-bottom:6px">Halo! 👋 Mau tahu panduan cara buat akun, cara join ke Algrow Capital, atau pendaftaran sekuritas?</p>
                    <p style="font-size:13px;color:#cbd5e1">Pilih pertanyaan cepat di bawah atau ketik langsung pertanyaan Anda:</p>
                </div>
            </div>

            <div id="quickQuestionsContainer">
                <button type="button" class="chat-chip" onclick="askPreset('Panduan buat akun gimana?')">🚀 Panduan buat akun gimana?</button>
                <button type="button" class="chat-chip" onclick="askPreset('Pakai aplikasi sekuritas apa saja?')">📱 Pakai aplikasi sekuritas apa?</button>
                <button type="button" class="chat-chip" onclick="askPreset('Cara daftar akun sekuritas Stockbit atau Ajaib gimana?')">📝 Cara daftar akun sekuritasnya gimana?</button>
                <button type="button" class="chat-chip" onclick="askPreset('Apakah butuh modal sendiri untuk daftar?')">💰 Apakah butuh modal sendiri?</button>
            </div>
        </div>

        <div id="chatTypingIndicator" class="hidden">
            <span class="chat-dots"><span></span><span></span><span></span></span>
            <span>Algrow AI sedang mengetik...</span>
        </div>

        <div class="chat-input-bar">
            <form id="chatbotForm" onsubmit="handleChatSubmit(event)">
                <input type="text" id="chatInput" placeholder="Ketik pertanyaan seputar pendaftaran & sekuritas..." autocomplete="off">
                <button type="submit" id="chatSendBtn" aria-label="Kirim Pesan">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                    </svg>
                </button>
            </form>
            <div class="chat-foot-note">Algrow AI Assistant • Siap menjawab seputar kemitraan &amp; sekuritas</div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
(function(){
const cv=document.getElementById('c');
const acc=new THREE.Color(getComputedStyle(document.documentElement).getPropertyValue('--acc').trim());
const r=new THREE.WebGLRenderer({canvas:cv,antialias:true,alpha:true});r.setPixelRatio(Math.min(devicePixelRatio,2));
const sc=new THREE.Scene();sc.fog=new THREE.Fog(0x021a14,14,34);
const cam=new THREE.PerspectiveCamera(45,1,.1,100);
sc.add(new THREE.AmbientLight(0xffffff,.45));const dl=new THREE.DirectionalLight(0xffffff,.9);dl.position.set(6,12,8);sc.add(dl);
const grid=new THREE.GridHelper(60,60,acc,0x0f4a3a);grid.material.opacity=.35;grid.material.transparent=true;sc.add(grid);
const bars=[],N=14;
for(let i=0;i<N;i++){const h=1+Math.pow(i/N,1.6)*7+Math.random()*.8;
const m=new THREE.Mesh(new THREE.BoxGeometry(.7,1,.7),new THREE.MeshStandardMaterial({color:acc.clone().multiplyScalar(.4+i/N*.6),roughness:.3,metalness:.4,transparent:true,opacity:.9}));
m.position.set(-9+i*1.4,0,-4-Math.sin(i*.7)*1.5);m.userData.h=h;m.scale.y=.01;sc.add(m);bars.push(m)}
const pts=bars.map(b=>new THREE.Vector3(b.position.x,b.userData.h+.6,b.position.z));
const curve=new THREE.CatmullRomCurve3(pts);
const tube=new THREE.Mesh(new THREE.TubeGeometry(curve,120,.06,8),new THREE.MeshBasicMaterial({color:acc}));sc.add(tube);tube.visible=false;
const coins=[];for(let i=0;i<10;i++){const c=new THREE.Mesh(new THREE.CylinderGeometry(.4,.4,.08,32),new THREE.MeshStandardMaterial({color:0xd9b35b,metalness:.8,roughness:.25}));
c.position.set((Math.random()-.5)*20,2+Math.random()*6,-2-Math.random()*6);c.rotation.x=Math.PI/2;c.userData.s=Math.random()*6;sc.add(c);coins.push(c)}
const mat=o=>new THREE.MeshStandardMaterial(Object.assign({color:acc,roughness:.3,metalness:.4,transparent:true,opacity:.38},o));
const o1=new THREE.Group();for(let i=0;i<4;i++){const b=new THREE.Mesh(new THREE.BoxGeometry(1.2,1+i*1.1,1.2),mat({color:acc.clone().multiplyScalar(.45+i*.18),opacity:.42}));b.position.set(i*1.4-2.1,(1+i*1.1)/2-2,0);o1.add(b)}
const o2=new THREE.Mesh(new THREE.TorusKnotGeometry(1.6,.42,140,16),mat({wireframe:true,opacity:.3}));
const o3=new THREE.Group();o3.add(new THREE.Mesh(new THREE.IcosahedronGeometry(2.3,2),mat({wireframe:true,opacity:.28})));o3.add(new THREE.Mesh(new THREE.SphereGeometry(1.35,32,32),mat({color:0xd9b35b,metalness:.8,roughness:.25,opacity:.45})));
const objs=[o1,o2,o3];objs.forEach(o=>{o.position.z=-3;sc.add(o)});
let secs=[],rv=[],aspectScale=1,camZ=12;
let mx=0,my=0;addEventListener('pointermove',e=>{mx=e.clientX/innerWidth-.5;my=e.clientY/innerHeight-.5});
const red=matchMedia('(prefers-reduced-motion: reduce)').matches,t0=performance.now();
function size(){const w=innerWidth,h=innerHeight;r.setSize(w,h,false);cam.aspect=w/h;cam.updateProjectionMatrix();
const isPortrait=cam.aspect<1;
aspectScale=isPortrait?Math.max(.62,Math.min(.85,cam.aspect*1.15)):1;
camZ=isPortrait?13.5:12;
secs=document.querySelectorAll('.view:not([hidden]) section');
rv.forEach(e=>{let y=0,n=e;while(n){y+=n.offsetTop;n=n.offsetParent}e._y=y});
const side=isPortrait?Math.max(2.6,cam.aspect*6.5):Math.min(7,cam.aspect*5);
objs.forEach((o,i)=>{const s=secs[i];o.visible=!!s;if(!s)return;o.position.y=3-(s.offsetTop+s.offsetHeight/2-h/2)/h*10;o.position.x=(i%2?-1:1)*side;o.position.z=isPortrait?-4:-3})}
addEventListener('resize',size);size();
(function loop(n){const t=(n-t0)/1000;
bars.forEach((b,i)=>{const k=red?1:Math.min(1,Math.max(0,(t-i*.08)/1)),e=1-Math.pow(1-k,3);b.scale.y=Math.max(.01,b.userData.h*e);b.position.y=b.scale.y/2});
tube.visible=red||t>2.1;
coins.forEach(c=>{c.rotation.z=t*1.5+c.userData.s;if(!red)c.position.y+=Math.sin(t+c.userData.s)*.004});
o1.rotation.y=t*.4;o2.rotation.x=t*.3;o2.rotation.y=t*.5;o3.rotation.y=t*.25;
const sy=scrollY/innerHeight*10,H=innerHeight,atEnd=scrollY+H>=document.documentElement.scrollHeight-4;
rv.forEach(e=>{const top=e._y-scrollY,p=red||atEnd?1:Math.min(1,Math.max(0,(H-top-e.dataset.k*60)/(H*.35)));e.style.setProperty('--p',p.toFixed(3))});
objs.forEach(o=>{const c=1-Math.min(1,Math.abs(o.position.y-cam.position.y)/9);o.scale.setScalar((.45+c*.65)*aspectScale)});
cam.position.x+=(mx*4-cam.position.x)*.05;cam.position.y+=((3.5-my*2-sy)-cam.position.y)*.08;cam.position.z=camZ;cam.lookAt(0,3-sy,-4);
r.render(sc,cam);requestAnimationFrame(loop)})(t0);
const views=document.querySelectorAll('.view'),tabs=document.querySelectorAll('[data-tab]'),cta=document.getElementById('cta');
function route(){const h=location.hash;if(views[0].dataset.ready&&h&&h!=='#mitra'&&h!=='#asset-manager')return;views[0].dataset.ready=1;
const v=h==='#asset-manager'?'asset-manager':'mitra';
document.getElementById('fdesc').textContent=v==='mitra'?'Mitra terpercaya investasi saham Indonesia. Kolaborasi modal dan akun untuk tumbuh bersama.':'Perangkat lunak (SaaS) manajemen investasi saham B2B yang membantu Asset Manager mengelola modal dan akun secara profesional.';
views.forEach(e=>e.hidden=e.dataset.view!==v);tabs.forEach(a=>a.classList.toggle('on',a.dataset.tab===v));
if(cta)cta.textContent=v==='mitra'?'Gabung Sekarang':'Daftar Owner';
scrollTo(0,0);
rv=[...document.querySelectorAll('.view:not([hidden]) :is(section h2,section>p,.card,.two li,.note,.about p)')];rv.forEach((e,i)=>{e.classList.add('rv');e.dataset.k=i%4});size()}
addEventListener('hashchange',route);route();
document.querySelectorAll('.card').forEach(c=>{
c.addEventListener('pointermove',e=>{const b=c.getBoundingClientRect(),x=(e.clientX-b.left)/b.width-.5,y=(e.clientY-b.top)/b.height-.5;c.style.setProperty('--ry',x*14+'deg');c.style.setProperty('--rx',-y*14+'deg')});
c.addEventListener('pointerleave',()=>{c.style.setProperty('--ry','0deg');c.style.setProperty('--rx','0deg')})});

const burgerBtn=document.getElementById('burgerBtn'),navMenu=document.getElementById('navMenu'),iconOpen=document.getElementById('burgerIconOpen'),iconClose=document.getElementById('burgerIconClose');
function setMenu(open){
    if(!burgerBtn||!navMenu)return;
    navMenu.classList.toggle('open',open);
    burgerBtn.setAttribute('aria-expanded',open?'true':'false');
    if(iconOpen)iconOpen.style.display=open?'none':'block';
    if(iconClose)iconClose.style.display=open?'block':'none';
}
if(burgerBtn&&navMenu){
    burgerBtn.addEventListener('click',e=>{e.stopPropagation();setMenu(!navMenu.classList.contains('open'))});
    navMenu.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>setMenu(false)));
    document.addEventListener('click',e=>{if(navMenu.classList.contains('open')&&!navMenu.contains(e.target)&&e.target!==burgerBtn)setMenu(false)});
    document.addEventListener('keydown',e=>{if(e.key==='Escape')setMenu(false)});
}
})();
</script>

<!-- Chatbot Client-Side Controller Script -->
<script>
const chatHistory = [];
let isChatbotOpen = false;

function toggleChatbot() {
    const win = document.getElementById('chatbotWindow');
    isChatbotOpen = !isChatbotOpen;
    if (isChatbotOpen) {
        win.classList.remove('hidden');
        document.getElementById('chatInput').focus();
    } else {
        win.classList.add('hidden');
    }
}

function askPreset(question) {
    document.getElementById('chatInput').value = question;
    handleChatSubmit(new Event('submit'));
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function appendMessage(sender, text) {
    const container = document.getElementById('chatMessages');
    const isUser = sender === 'user';

    const msgRow = document.createElement('div');
    msgRow.className = `chat-row ${isUser ? 'user' : 'bot'}`;

    const safeText = escapeHtml(text);
    const formattedText = safeText
        .replace(/\[([^\]]+)\]\(((?:https?:\/\/|\/|mailto:|tel:)[^)]+)\)/g, '<a href="$2" target="_blank" rel="noopener noreferrer" class="chat-link">$1</a>')
        .replace(/(?:\*\*|\*)?(?:\+?62|0)878[- ]?2242[- ]?1207(?:\*\*|\*)?/g, '<a href="https://wa.me/6287822421207?text=Halo%20Admin%20Algrow%20Capital,%20saya%20mau%20tanya%20seputar%20kemitraan" target="_blank" rel="noopener noreferrer" class="chat-wa-btn"><span>📲 Chat WA (087822421207)</span></a>')
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.*?)\*/g, '<em>$1</em>')
        .replace(/`([^`]+)`/g, '<code>$1</code>')
        .replace(/\n/g, '<br>');

    if (isUser) {
        msgRow.innerHTML = `<div class="chat-bubble-user">${formattedText}</div>`;
    } else {
        msgRow.innerHTML = `<div class="chat-ai-dot">AI</div><div class="chat-bubble-bot">${formattedText}</div>`;
    }

    container.appendChild(msgRow);
    container.scrollTop = container.scrollHeight;
}

async function handleChatSubmit(e) {
    e.preventDefault();
    const input = document.getElementById('chatInput');
    const query = input.value.trim();
    if (!query) return;

    input.value = '';
    document.getElementById('chatSendBtn').disabled = true;

    appendMessage('user', query);
    chatHistory.push({ role: 'user', content: query });

    const indicator = document.getElementById('chatTypingIndicator');
    indicator.classList.remove('hidden');
    const messagesContainer = document.getElementById('chatMessages');
    messagesContainer.scrollTop = messagesContainer.scrollHeight;

    try {
        const response = await fetch("{{ route('chatbot.message') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                message: query,
                history: chatHistory
            })
        });

        if (!response.ok) {
            if (response.status === 419) {
                throw new Error('CSRF_EXPIRED');
            }
            throw new Error('HTTP ' + response.status);
        }

        const data = await response.json();
        indicator.classList.add('hidden');

        if (data.success && data.reply) {
            appendMessage('model', data.reply);
            chatHistory.push({ role: 'model', content: data.reply });
        } else {
            appendMessage('model', 'Mohon maaf, terjadi kendala saat memproses pertanyaan. Silakan coba tanyakan kembali atau hubungi WhatsApp Admin kami.');
        }
    } catch (err) {
        console.error('Chatbot request failed:', err);
        indicator.classList.add('hidden');
        if (err && err.message === 'CSRF_EXPIRED') {
            appendMessage('model', '⚠️ **Sesi obrolan telah berakhir demi keamanan.** Silakan muat ulang (refresh) halaman website ini untuk melanjutkan tanya-jawab.');
        } else {
            appendMessage('model', 'Mohon maaf, terjadi kendala jaringan saat menghubungkan ke asisten. Silakan coba ajukan kembali pertanyaan Anda atau hubungi WhatsApp Admin kami.');
        }
    } finally {
        document.getElementById('chatSendBtn').disabled = false;
        input.focus();
    }
}
</script>
</body>
</html>
