@extends('layouts.app')

@section('title', 'Dashboard Overview')

@section('content')
<style>
    .dashboard-cockpit {
        --bg3d: #04170f;
        --panel3d: #0a2a1c;
        --line3d: #17503a;
        --text3d: #e9f5ef;
        --mute3d: #88ab9b;
        --acc3d: #2fd3a0;
        color: var(--text3d);
    }

    .mono3d {
        font-family: 'JetBrains Mono', ui-monospace, monospace;
        letter-spacing: -0.02em;
    }

    .grid3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 18px;
    }

    .row2 {
        display: grid;
        grid-template-columns: 1.3fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }

    .p3d {
        background: linear-gradient(160deg, var(--panel3d), var(--bg3d));
        border: 1px solid var(--line3d);
        border-radius: 16px;
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
        animation: card3dIn 0.45s cubic-bezier(0.2, 0.8, 0.2, 1) backwards;
        overflow: hidden;
    }

    .p3d.stat3d {
        will-change: transform;
        transition: transform 0.16s ease-out, box-shadow 0.2s ease, border-color 0.2s ease;
        transform: perspective(900px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
    }

    .p3d:hover {
        border-color: rgba(47, 211, 160, 0.55);
        box-shadow: 0 24px 50px -20px rgba(47, 211, 160, 0.35);
    }

    @keyframes card3dIn {
        from {
            opacity: 0;
            transform: translate3d(0, 14px, 0);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    .stat3d {
        padding: 20px 22px;
    }

    .stat3d small {
        color: var(--mute3d);
        font-weight: 800;
        letter-spacing: 0.06em;
        font-size: 0.76rem;
        display: block;
    }

    .stat3d .stat-val {
        margin-top: 8px;
        display: flex;
        align-items: baseline;
        gap: 8px;
    }

    .stat3d b {
        font-size: 2rem;
        color: #ffffff;
        line-height: 1;
    }

    .stat3d .stat-unit {
        color: var(--mute3d);
        font-size: 0.85rem;
        font-weight: 600;
    }

    .ph3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--line3d);
        font-weight: 800;
        font-size: 0.86rem;
        letter-spacing: 0.04em;
        color: var(--text3d);
        flex-wrap: wrap;
    }

    .chip3d {
        background: var(--text3d);
        color: var(--bg3d);
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 0.68rem;
        font-weight: 800;
    }

    .table3d {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
        color: var(--text3d);
    }

    .table3d th {
        text-align: left;
        color: var(--mute3d);
        font-size: 0.72rem;
        letter-spacing: 0.06em;
        padding: 12px 20px;
        font-weight: 700;
    }

    .table3d td {
        padding: 14px 20px;
        border-top: 1px solid var(--line3d);
    }

    .table3d tbody tr:hover {
        background: rgba(47, 211, 160, 0.06);
    }

    .canvas-net {
        display: block;
        width: 100%;
        height: 260px;
    }

    .canvas-mkt {
        display: block;
        width: 100%;
        height: 300px;
    }

    .rng3d {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 12px 20px 6px;
    }

    .rng3d button {
        background: transparent;
        border: 1px solid transparent;
        color: var(--mute3d);
        font: inherit;
        font-size: 0.84rem;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .rng3d button:hover {
        color: var(--text3d);
        background: rgba(23, 80, 58, 0.45);
    }

    .rng3d button.on {
        background: var(--line3d);
        color: var(--text3d);
        border-color: rgba(47, 211, 160, 0.4);
    }

    .watchlist-tickers {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding: 10px 20px 20px;
    }

    .ticker-item-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 10px;
        background: rgba(23, 80, 58, 0.45);
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease;
        text-align: left;
        width: 100%;
        color: var(--text3d);
    }

    .ticker-item-card:hover {
        border-color: rgba(47, 211, 160, 0.45);
        background: rgba(23, 80, 58, 0.7);
    }

    .ticker-item-card.active {
        background: var(--line3d);
        border-color: var(--acc3d);
    }

    .live-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--acc3d);
        box-shadow: 0 0 8px var(--acc3d);
        margin-right: 6px;
    }

    @media (max-width: 900px) {
        .grid3,
        .row2 {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $watchlistIpos = $allIpos->filter(fn($ipo) => $ipo->step < 4)->values();
    if ($watchlistIpos->isEmpty()) {
        $watchlistItems = collect([
            ['code' => '^JKSE', 'label' => 'IHSG', 'name' => 'Indeks Harga Saham Gabungan']
        ]);
    } else {
        $watchlistItems = $watchlistIpos->map(fn($ipo) => [
            'code' => strtoupper($ipo->code),
            'label' => strtoupper($ipo->code),
            'name' => $ipo->name ?? strtoupper($ipo->code),
        ]);
    }
    $firstTicker = $watchlistItems->first();
@endphp

<div class="dashboard-cockpit">
    @if(Auth::user()->role !== 'user')
        <!-- TOP 3 STAT CARDS -->
        <div class="grid3">
            <div class="p3d stat3d">
                <small>COMPLETED IPOS</small>
                <div class="stat-val">
                    <b class="mono3d">{{ $completedIposData->count() }}</b>
                    <span class="mono3d stat-unit">EVENTS</span>
                </div>
            </div>
            <div class="p3d stat3d" style="animation-delay: .08s;">
                <small>ACTIVE NODES</small>
                <div class="stat-val">
                    <b class="mono3d">{{ $totalAkun }}</b>
                    <span class="mono3d stat-unit">ACCOUNTS</span>
                </div>
            </div>
            <div class="p3d stat3d" style="animation-delay: .16s;">
                <small>LIVE IPO EVENTS</small>
                <div class="stat-val">
                    <b class="mono3d">{{ $totalIpo }}</b>
                    <span class="mono3d stat-unit">LISTINGS</span>
                </div>
            </div>
        </div>
    @else
        <!-- WELCOME CARD (User Only) -->
        <div class="p3d mb-4" style="padding: 20px 24px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold text-white mb-1">Halo, {{ Auth::user()->name }} 👋</h4>
                    @if(Auth::user()->tenant)
                        <div class="small fw-bold mt-1" style="color: var(--acc3d);">
                            <i class="fa-solid fa-building me-1"></i> {{ Auth::user()->tenant->name }}
                        </div>
                    @endif
                </div>
                <div class="d-inline-flex align-items-center rounded-pill px-3 py-2" style="background: rgba(0,0,0,0.35); border: 1px solid var(--line3d);">
                    <span class="live-dot"></span>
                    <span class="small fw-bold" style="color: var(--acc3d);">Sistem Online</span>
                </div>
            </div>
        </div>
    @endif

    @if(in_array(Auth::user()->role, ['owner', 'developer']))
        <!-- ROW 2: LEADERBOARD + 3D NETWORK GLOBE -->
        <div class="row2">
            <div class="p3d" style="animation-delay: .24s;">
                <div class="ph3d">
                    <span>INSTITUTIONAL LEADERBOARD</span>
                    <span class="chip3d">TOP 5 PERFORMANCE</span>
                </div>
                <div class="table-responsive">
                    <table class="table3d">
                        <thead>
                            <tr>
                                <th>INVESTOR</th>
                                <th>PROFIT (RP)</th>
                                <th>ROI %</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($investorData->take(5) as $data)
                            <tr>
                                <td class="mono3d fw-bold">{{ $data['name'] }}</td>
                                <td class="mono3d fw-bold" style="color: var(--acc3d);">Rp {{ number_format($data['profit'], 0, ',', '.') }}</td>
                                <td class="mono3d fw-bold" style="color: var(--acc3d);">
                                    {{ ($data['capital'] > 0 && $data['profit'] > 0) ? '+' : '' }}{{ number_format($data['capital'] > 0 ? ($data['profit'] / $data['capital']) * 100 : 0, 1, ',', '.') }}%
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4" style="color: var(--mute3d);">Belum ada data investor.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="p3d" style="animation-delay: .32s;">
                <div class="ph3d">
                    <span>JARINGAN AKUN AKTIF</span>
                    <span class="mono3d" style="color: var(--acc3d); font-size: 1rem;">{{ $totalAkun }}</span>
                </div>
                <canvas id="net" class="canvas-net" aria-label="Jaringan 3D {{ $totalAkun }} akun aktif"></canvas>
            </div>
        </div>

        <!-- LAPORAN PROFIT PER EMITEN (SELESAI) -->
        <div class="p3d mb-4" style="animation-delay: .4s;">
            <div class="ph3d">
                <span>LAPORAN PROFIT PER EMITEN (SELESAI)</span>
            </div>
            @if($completedIposData->isEmpty())
                <p class="text-center py-4 mb-0" style="color: var(--mute3d); font-size: 0.9rem;">Belum ada IPO yang selesai (Step 4).</p>
            @else
                <div class="p-3">
                    <div class="accordion" id="accordionIpoProfits" style="--bs-accordion-bg: transparent; --bs-accordion-border-color: rgba(47, 211, 160, 0.2);">
                        @foreach($completedIposData as $index => $ipoData)
                        <div class="accordion-item border-bottom">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed text-white fw-bold d-flex align-items-center gap-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseIpo{{ $index }}" style="background: rgba(0,0,0,0.2); box-shadow: none;">
                                    @if($ipoData['image_path'])
                                        <img src="{{ Storage::url($ipoData['image_path']) }}" alt="{{ $ipoData['code'] }}" class="rounded bg-white p-1" style="width: 40px; height: 40px; object-fit: contain;">
                                    @else
                                        <div class="rounded d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; flex-shrink: 0; background: var(--line3d); color: var(--acc3d);">
                                            {{ substr($ipoData['code'], 0, 2) }}
                                        </div>
                                    @endif
                                    <div>
                                        <span class="mono3d d-block">{{ $ipoData['code'] }}</span>
                                        <small style="color: var(--mute3d); font-weight: 400;">{{ $ipoData['name'] }}</small>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapseIpo{{ $index }}" class="accordion-collapse collapse" data-bs-parent="#accordionIpoProfits">
                                <div class="accordion-body px-4 py-4" style="background: rgba(47, 211, 160, 0.05);">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="p-3 bg-black bg-opacity-30 rounded border border-emerald-900 text-center">
                                                <small class="d-block opacity-75 mb-1" style="font-size: 0.7rem; color: var(--mute3d);">TOTAL GROSS PROFIT</small>
                                                <div class="fw-bold mono3d text-white fs-5">Rp {{ number_format($ipoData['gross_profit'], 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 bg-black bg-opacity-30 rounded border border-emerald-900 text-center">
                                                <small class="d-block opacity-75 mb-1" style="font-size: 0.7rem; color: var(--mute3d);">PORSI MITRA</small>
                                                <div class="fw-bold mono3d text-warning fs-5">Rp {{ number_format($ipoData['mitra_share'], 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="p-3 bg-black bg-opacity-30 rounded border border-emerald-900 text-center">
                                                <small class="d-block mb-1" style="font-size: 0.7rem; color: var(--acc3d);">NET PROFIT INVESTOR</small>
                                                <div class="fw-bold mono3d fs-5" style="color: var(--acc3d);">Rp {{ number_format($ipoData['net_profit'], 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @elseif(Auth::user()->role !== 'user')
        <!-- ADMIN: JARINGAN AKUN AKTIF -->
        <div class="p3d mb-4" style="animation-delay: .24s;">
            <div class="ph3d">
                <span>JARINGAN AKUN AKTIF</span>
                <span class="mono3d" style="color: var(--acc3d); font-size: 1rem;">{{ $totalAkun }}</span>
            </div>
            <canvas id="net" class="canvas-net" aria-label="Jaringan 3D {{ $totalAkun }} akun aktif"></canvas>
        </div>
    @endif

    <!-- WATCHLIST & MARKET LIVE (SYNCED WITH 3D THREE.JS) -->
    <div class="p3d mb-4" style="animation-delay: .48s;">
        <div class="ph3d">
            <span><span class="live-dot"></span>WATCHLIST &amp; MARKET LIVE</span>
            <div class="d-flex align-items-center gap-2 mono3d" style="font-size: 0.85rem;">
                <span id="mktActiveSymbol" style="color: var(--acc3d);">{{ $firstTicker['label'] }}</span>
                <span id="mktLivePrice" class="text-white">Memuat...</span>
                <span id="mktLiveChange" style="font-size: 0.78rem;"></span>
            </div>
        </div>

        <canvas id="mkt" class="canvas-mkt" aria-label="Grafik 3D pergerakan harga saham"></canvas>

        <div class="rng3d" id="mktRangeBtns">
            <button type="button" data-range="1mo">1Bln</button>
            <button type="button" data-range="3mo">3Bln</button>
            <button type="button" data-range="1y" class="on">1Th</button>
            <button type="button" data-range="5y">5Th</button>
            <button type="button" data-range="max">Seluruhnya</button>
        </div>

        <div class="watchlist-tickers" id="watchlistTickers">
            @foreach($watchlistItems as $idx => $item)
                <button type="button"
                        class="ticker-item-card {{ $idx === 0 ? 'active' : '' }}"
                        data-ticker="{{ $item['code'] }}"
                        data-label="{{ $item['label'] }}"
                        data-name="{{ $item['name'] }}">
                    <div>
                        <b class="d-block">{{ $item['label'] }}</b>
                        <small style="color: var(--mute3d);">{{ $item['name'] }}</small>
                    </div>
                    <div class="text-end mono3d">
                        <span class="d-block fw-bold ticker-card-price" style="font-size: 0.92rem;">—</span>
                        <small class="ticker-card-pct" style="color: var(--mute3d);">Klik untuk sinkron 3D</small>
                    </div>
                </button>
            @endforeach
        </div>
    </div>
</div>

@if(Auth::user()->role === 'user' && empty(Auth::user()->phone))
<div class="modal fade" id="mandatoryPhoneModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="mandatoryPhoneModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 overflow-hidden" style="background: rgba(5, 22, 12, 0.95); backdrop-filter: blur(16px); box-shadow: 0 20px 50px rgba(0,0,0,0.5), 0 0 0 1px rgba(16, 185, 129, 0.2), 0 0 30px rgba(16, 185, 129, 0.1); border-radius: 20px;">
            <div class="modal-header border-0 pb-0 position-relative" style="background: radial-gradient(circle at top right, rgba(16, 185, 129, 0.15) 0%, transparent 70%);">
                <div>
                    <h5 class="modal-title text-white fw-bold mono3d mb-1" id="mandatoryPhoneModalLabel">
                        <i class="fa-solid fa-phone text-emerald-400 me-2"></i>LENGKAPI PROFIL ANDA
                    </h5>
                    <p class="small text-emerald-500 opacity-75 mb-0">Nomor WhatsApp diperlukan untuk keperluan komunikasi.</p>
                </div>
            </div>
            <form action="{{ route('my-profile.update-phone') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-emerald-500 fw-bold small text-uppercase tracking-wide">Nomor Telepon / WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text bg-black bg-opacity-40 border-emerald-900 border-end-0 text-emerald-500 border-opacity-50">
                                <i class="fa-solid fa-address-book"></i>
                            </span>
                            <input type="text" name="phone" class="form-control bg-black bg-opacity-40 border-emerald-900 border-start-0 text-white shadow-none px-3 py-2 mono3d fs-6" required placeholder="Contoh: 081234567890">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="submit" class="btn btn-primary-custom px-4 rounded-pill shadow-lg w-100">
                        <i class="fa-solid fa-save me-2"></i> SIMPAN NOMOR
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var myModal = new bootstrap.Modal(document.getElementById('mandatoryPhoneModal'));
        myModal.show();
    });
</script>
@endif

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js" async onload="window.__onThreeReady && window.__onThreeReady()"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ACC_HEX = 0x2fd3a0;
    const DOWN_HEX = 0xe07a6a;
    const GOLD_HEX = 0xd9b35b;
    const red = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Lightweight 3D tilt only on small stat cards
    if (!red) {
        document.querySelectorAll('.p3d.stat3d').forEach(c => {
            let rect = null;
            let tiltRaf = null;
            let rx = 0, ry = 0;

            c.addEventListener('pointerenter', () => {
                rect = c.getBoundingClientRect();
            }, { passive: true });

            c.addEventListener('pointermove', e => {
                if (!rect) rect = c.getBoundingClientRect();
                ry = ((e.clientX - rect.left) / rect.width - 0.5) * 8;
                rx = (0.5 - (e.clientY - rect.top) / rect.height) * 8;
                if (!tiltRaf) {
                    tiltRaf = requestAnimationFrame(() => {
                        c.style.setProperty('--ry', ry.toFixed(2) + 'deg');
                        c.style.setProperty('--rx', rx.toFixed(2) + 'deg');
                        tiltRaf = null;
                    });
                }
            }, { passive: true });

            c.addEventListener('pointerleave', () => {
                rect = null;
                if (tiltRaf) {
                    cancelAnimationFrame(tiltRaf);
                    tiltRaf = null;
                }
                c.style.setProperty('--ry', '0deg');
                c.style.setProperty('--rx', '0deg');
            }, { passive: true });
        });
    }

    // Live Market Sync State (runs immediately without waiting for 3D init)
    let activeTicker = @json($firstTicker['code']);
    let activeLabel = @json($firstTicker['label']);
    let activeRange = '1y';
    let latestSeries = null;
    let rebuildMarketFn = null;
    let activeController = null;
    const clientMarketCache = new Map();

    const symEl = document.getElementById('mktActiveSymbol');
    const priceEl = document.getElementById('mktLivePrice');
    const chgEl = document.getElementById('mktLiveChange');

    function applyMarketResponse(ticker, data) {
        if (data && data.status === 'success' && Array.isArray(data.series) && data.series.length >= 2) {
            const formattedPrice = Number(data.current_price).toLocaleString('id-ID');
            const pct = Number(data.change_pct || 0);
            const sign = pct >= 0 ? '+' : '';
            const color = pct >= 0 ? '#2fd3a0' : '#e07a6a';

            if (priceEl) priceEl.textContent = (ticker === '^JKSE' ? '' : 'Rp ') + formattedPrice;
            if (chgEl) {
                chgEl.textContent = `(${sign}${pct.toFixed(2)}%)`;
                chgEl.style.color = color;
            }

            const card = document.querySelector(`.ticker-item-card[data-ticker="${ticker}"]`);
            if (card) {
                const pNode = card.querySelector('.ticker-card-price');
                const pctNode = card.querySelector('.ticker-card-pct');
                if (pNode) pNode.textContent = (ticker === '^JKSE' ? '' : 'Rp ') + formattedPrice;
                if (pctNode) {
                    pctNode.textContent = `${sign}${pct.toFixed(2)}% • Update ${data.last_update || ''}`;
                    pctNode.style.color = color;
                }
            }

            latestSeries = data.series;
            if (rebuildMarketFn) rebuildMarketFn(latestSeries);
        } else {
            if (priceEl) priceEl.textContent = 'Pre-Listing / N/A';
            if (chgEl) {
                chgEl.textContent = '(Menunggu listing BEI)';
                chgEl.style.color = '#88ab9b';
            }
            latestSeries = null;
            if (rebuildMarketFn) rebuildMarketFn(null);
        }
    }

    async function loadMarketData(ticker, label, range) {
        if (symEl) symEl.textContent = label;
        const cacheKey = `${ticker}|${range}`;
        if (clientMarketCache.has(cacheKey)) {
            applyMarketResponse(ticker, clientMarketCache.get(cacheKey));
            return;
        }

        if (priceEl) priceEl.textContent = 'Memuat...';
        if (chgEl) chgEl.textContent = '';

        if (activeController) activeController.abort();
        activeController = new AbortController();

        try {
            const url = `/ticker-live/${encodeURIComponent(ticker)}?range=${encodeURIComponent(range)}`;
            const res = await fetch(url, { signal: activeController.signal });
            const data = await res.json();
            if (data && data.status === 'success') {
                clientMarketCache.set(cacheKey, data);
            }
            applyMarketResponse(ticker, data);
        } catch (err) {
            if (err && err.name === 'AbortError') return;
            if (priceEl) priceEl.textContent = 'Offline';
            if (chgEl) chgEl.textContent = '';
            latestSeries = null;
            if (rebuildMarketFn) rebuildMarketFn(null);
        }
    }

    document.querySelectorAll('#mktRangeBtns button').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#mktRangeBtns button').forEach(x => x.classList.remove('on'));
            btn.classList.add('on');
            activeRange = btn.dataset.range || '1y';
            loadMarketData(activeTicker, activeLabel, activeRange);
        });
    });

    document.querySelectorAll('.ticker-item-card').forEach(card => {
        card.addEventListener('click', () => {
            document.querySelectorAll('.ticker-item-card').forEach(x => x.classList.remove('active'));
            card.classList.add('active');
            activeTicker = card.dataset.ticker;
            activeLabel = card.dataset.label;
            loadMarketData(activeTicker, activeLabel, activeRange);
        });
    });

    // Fetch live ticker immediately in parallel with first paint
    loadMarketData(activeTicker, activeLabel, activeRange);

    function init3DScenes() {
        if (typeof THREE === 'undefined') return;

        const dummy = new THREE.Object3D();
        const tmpColor = new THREE.Color();
        const dpr = window.devicePixelRatio || 1;
        let isSoftwareWebGL = false;

        function mkScene(canvasId, zPos) {
            const cv = document.getElementById(canvasId);
            if (!cv) return null;
            let r;
            try {
                r = new THREE.WebGLRenderer({
                    canvas: cv,
                    antialias: dpr < 1.5,
                    alpha: true,
                    powerPreference: 'high-performance'
                });
            } catch (e) {
                return null;
            }

            try {
                const gl = r.getContext();
                const dbg = gl && gl.getExtension('WEBGL_debug_renderer_info');
                if (dbg) {
                    const rendererName = String(gl.getParameter(dbg.UNMASKED_RENDERER_WEBGL) || '');
                    if (/swiftshader|llvmpipe|software|microsoft basic render/i.test(rendererName)) {
                        isSoftwareWebGL = true;
                    }
                }
            } catch (e) {}

            let currentPixelRatio = isSoftwareWebGL ? 0.85 : Math.min(dpr, 1.25);
            r.setPixelRatio(currentPixelRatio);

            const sc = new THREE.Scene();
            const cam = new THREE.PerspectiveCamera(45, 1, 0.1, 100);
            cam.position.z = zPos;
            sc.add(new THREE.AmbientLight(0xffffff, 0.65));
            const dl = new THREE.DirectionalLight(0xffffff, 0.85);
            dl.position.set(4, 8, 6);
            sc.add(dl);

            let lastW = 0;
            let lastH = 0;
            const state = { r, sc, cam, cv, visible: true, dirty: true, setPixelRatio: null };

            function sz() {
                const w = cv.clientWidth || 300;
                const h = cv.clientHeight || 260;
                if (w === lastW && h === lastH) return;
                lastW = w;
                lastH = h;
                r.setSize(w, h, false);
                cam.aspect = w / h;
                cam.updateProjectionMatrix();
                state.dirty = true;
            }

            state.setPixelRatio = function(nextDpr) {
                if (nextDpr === currentPixelRatio) return;
                currentPixelRatio = nextDpr;
                r.setPixelRatio(nextDpr);
                lastW = 0;
                sz();
            };

            if (typeof ResizeObserver !== 'undefined') {
                new ResizeObserver(sz).observe(cv);
            } else {
                window.addEventListener('resize', sz, { passive: true });
            }
            sz();

            if (typeof IntersectionObserver !== 'undefined') {
                new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        state.visible = entry.isIntersecting;
                    });
                }, { threshold: 0.01 }).observe(cv);
            }

            return state;
        }

        // 1. 3D Network Globe (InstancedMesh + low-poly icosahedrons)
        const A = mkScene('net', 9);
        const G = new THREE.Group();
        if (A) {
            A.sc.add(G);
            const rawCount = {{ (int) $totalAkun }};
            const nodeCount = rawCount > 0 ? Math.min(rawCount, 120) : 12;
            const pts = [];
            const sphereRadius = nodeCount > 80 ? 0.07 : 0.09;
            const sphereGeo = new THREE.IcosahedronGeometry(sphereRadius, 0);
            const sphereMat = new THREE.MeshLambertMaterial({
                color: 0xffffff,
                emissive: ACC_HEX,
                emissiveIntensity: rawCount === 0 ? 0.08 : 0.28
            });
            const nodeMesh = new THREE.InstancedMesh(sphereGeo, sphereMat, nodeCount);
            nodeMesh.frustumCulled = false;

            for (let i = 0; i < nodeCount; i++) {
                const y = nodeCount === 1 ? 0 : 1 - (i / (nodeCount - 1)) * 2;
                const rr = Math.sqrt(Math.max(0, 1 - y * y));
                const th = i * 2.39996;
                const v = new THREE.Vector3(Math.cos(th) * rr, y, Math.sin(th) * rr).multiplyScalar(3);
                pts.push(v);

                dummy.position.copy(v);
                dummy.scale.set(1, 1, 1);
                dummy.updateMatrix();
                nodeMesh.setMatrixAt(i, dummy.matrix);

                tmpColor.setHex(rawCount === 0 ? 0x17503a : (i % 9 ? ACC_HEX : GOLD_HEX));
                nodeMesh.setColorAt(i, tmpColor);
            }
            nodeMesh.instanceMatrix.needsUpdate = true;
            if (nodeMesh.instanceColor) nodeMesh.instanceColor.needsUpdate = true;
            G.add(nodeMesh);

            const linePts = [];
            const maxDistSq = Math.pow(nodeCount < 30 ? 2.1 : 1.35, 2);
            for (let i = 0; i < pts.length; i++) {
                const a = pts[i];
                for (let j = i + 1; j < pts.length; j++) {
                    const b = pts[j];
                    if (a.distanceToSquared(b) < maxDistSq) {
                        linePts.push(a, b);
                    }
                }
            }
            if (linePts.length) {
                G.add(new THREE.LineSegments(
                    new THREE.BufferGeometry().setFromPoints(linePts),
                    new THREE.LineBasicMaterial({
                        color: ACC_HEX,
                        transparent: true,
                        opacity: rawCount === 0 ? 0.15 : 0.3
                    })
                ));
            }
        }

        // 2. 3D Watchlist & Market Live (InstancedMesh + MeshLambertMaterial)
        const B = mkScene('mkt', 12);
        const M = new THREE.Group();
        const barGeo = new THREE.BoxGeometry(1, 1, 1);
        const barMat = new THREE.MeshLambertMaterial({ color: 0xffffff });
        const tubeMat = new THREE.MeshBasicMaterial({ color: GOLD_HEX });
        let barCapacity = 64;
        let barsInstanced = null;
        let barMeta = [];
        let marketTube = null;
        let barAnimStart = performance.now();
        let barAnimDone = false;

        if (B) {
            B.sc.add(M);
            B.cam.position.set(0, 4, 12);
            B.cam.lookAt(0, 1, 0);
            const grid = new THREE.GridHelper(20, 20, ACC_HEX, 0x17503a);
            grid.material.transparent = true;
            grid.material.opacity = 0.4;
            M.add(grid);

            barsInstanced = new THREE.InstancedMesh(barGeo, barMat, barCapacity);
            barsInstanced.frustumCulled = false;
            barsInstanced.count = 0;
            M.add(barsInstanced);
        }

        function ensureBarCapacity(count) {
            if (!B || count <= barCapacity) return;
            M.remove(barsInstanced);
            barsInstanced.dispose();
            barCapacity = count;
            barsInstanced = new THREE.InstancedMesh(barGeo, barMat, barCapacity);
            barsInstanced.frustumCulled = false;
            M.add(barsInstanced);
        }

        function rebuildMarket3D(series) {
            if (!B) return;
            if (marketTube) {
                M.remove(marketTube);
                marketTube.geometry.dispose();
                marketTube = null;
            }

            const values = (Array.isArray(series) && series.length >= 2)
                ? series
                : Array.from({ length: 24 }, (_, i) => 100 + Math.sin(i * 0.4) * 6 + i * 0.8);

            const minV = Math.min(...values);
            const maxV = Math.max(...values);
            const span = maxV - minV || 1;
            const count = values.length;
            const totalWidth = 17.4;
            const step = count > 1 ? totalWidth / (count - 1) : 0.6;
            const barW = Math.min(0.45, Math.max(0.22, step * 0.68));

            ensureBarCapacity(count);
            barsInstanced.count = count;
            barMeta = [];
            const curvePts = [];

            for (let i = 0; i < count; i++) {
                const norm = 0.55 + ((values[i] - minV) / span) * 4.4;
                const isUp = i === 0 ? true : values[i] >= values[i - 1];
                const x = -totalWidth / 2 + i * step;
                const initH = red ? norm : 0.01;

                barMeta.push({ x, h: norm, w: barW });
                dummy.position.set(x, initH / 2, 0);
                dummy.scale.set(barW, initH, barW);
                dummy.updateMatrix();
                barsInstanced.setMatrixAt(i, dummy.matrix);

                tmpColor.setHex(isUp ? ACC_HEX : DOWN_HEX);
                barsInstanced.setColorAt(i, tmpColor);

                curvePts.push(new THREE.Vector3(x, norm + 0.4, 0));
            }
            barsInstanced.instanceMatrix.needsUpdate = true;
            if (barsInstanced.instanceColor) barsInstanced.instanceColor.needsUpdate = true;

            if (curvePts.length >= 2) {
                const curve = new THREE.CatmullRomCurve3(curvePts);
                marketTube = new THREE.Mesh(
                    new THREE.TubeGeometry(curve, Math.max(36, count * 2), 0.05, 5),
                    tubeMat
                );
                M.add(marketTube);
            }

            barAnimStart = performance.now();
            barAnimDone = red;
            B.dirty = true;
        }

        rebuildMarketFn = rebuildMarket3D;
        rebuildMarket3D(latestSeries);

        let mx = 0, my = 0;
        let pointerDirty = true;
        window.addEventListener('pointermove', e => {
            mx = e.clientX / window.innerWidth - 0.5;
            my = e.clientY / window.innerHeight - 0.5;
            pointerDirty = true;
        }, { passive: true });

        const t0 = performance.now();
        let rafId = null;
        let lastFrameTime = 0;
        let prevRenderNow = 0;
        let slowFrames = 0;
        let downgraded = isSoftwareWebGL;
        let targetFrameMs = isSoftwareWebGL ? (1000 / 18) : (1000 / 30);

        function loop(now) {
            if (document.hidden) {
                rafId = null;
                return;
            }

            rafId = requestAnimationFrame(loop);

            if (now - lastFrameTime < targetFrameMs) return;
            lastFrameTime = now;

            const t = (now - t0) / 1000;
            const barElapsed = (now - barAnimStart) / 1000;
            let didRender = false;

            if (A && A.visible && (!red || pointerDirty || A.dirty)) {
                G.rotation.y = red ? 0.4 + mx * 0.4 : t * 0.25 + mx;
                G.rotation.x = my * 0.6;
                A.r.render(A.sc, A.cam);
                A.dirty = false;
                didRender = true;
            }

            if (B && B.visible && (!red || !barAnimDone || pointerDirty || B.dirty)) {
                if (!barAnimDone && barsInstanced && barMeta.length) {
                    let allDone = true;
                    for (let i = 0; i < barMeta.length; i++) {
                        const m = barMeta[i];
                        const k = Math.min(1, Math.max(0, (barElapsed - i * 0.03) / 0.7));
                        if (k < 1) allDone = false;
                        const h = Math.max(0.01, m.h * (1 - Math.pow(1 - k, 3)));
                        dummy.position.set(m.x, h / 2, 0);
                        dummy.scale.set(m.w, h, m.w);
                        dummy.updateMatrix();
                        barsInstanced.setMatrixAt(i, dummy.matrix);
                    }
                    barsInstanced.instanceMatrix.needsUpdate = true;
                    if (allDone) barAnimDone = true;
                }
                M.rotation.y = mx * 0.45 + (red ? 0 : Math.sin(t * 0.3) * 0.14);
                M.rotation.x = my * 0.12;
                B.r.render(B.sc, B.cam);
                B.dirty = false;
                didRender = true;
            }

            pointerDirty = false;

            // Measure real frame interval to detect GPU/compositor lag
            if (didRender) {
                if (prevRenderNow > 0 && !downgraded) {
                    const realDelta = now - prevRenderNow;
                    if (realDelta > targetFrameMs * 1.8) {
                        slowFrames++;
                        if (slowFrames >= 6) {
                            downgraded = true;
                            targetFrameMs = 1000 / 18;
                            if (A) A.setPixelRatio(0.85);
                            if (B) B.setPixelRatio(0.85);
                        }
                    } else {
                        slowFrames = Math.max(0, slowFrames - 1);
                    }
                }
                prevRenderNow = now;
            } else {
                prevRenderNow = 0;
            }
        }

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && !rafId) {
                lastFrameTime = 0;
                prevRenderNow = 0;
                rafId = requestAnimationFrame(loop);
            }
        });

        rafId = requestAnimationFrame(loop);
    }

    let threeInitialized = false;
    function start3DWhenReady() {
        if (threeInitialized || typeof THREE === 'undefined') return;
        threeInitialized = true;
        requestAnimationFrame(() => setTimeout(init3DScenes, 0));
    }

    window.__onThreeReady = start3DWhenReady;
    start3DWhenReady();
});
</script>
@endsection
