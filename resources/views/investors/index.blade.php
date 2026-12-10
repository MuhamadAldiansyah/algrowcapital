@extends('layouts.app')

@section('title', 'Manajemen Investor')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&display=swap');

    .inv-3d-wrap {
        --bg3d: #04170f;
        --panel3d: #0a2a1c;
        --line3d: #17503a;
        --text3d: #e9f5ef;
        --mute3d: #88ab9b;
        --acc3d: #2fd3a0;
        --gold3d: #e6c454;
        --red3d: #e07a6a;
        perspective: 1400px;
        color: var(--text3d);
    }

    .mono3d {
        font-family: 'JetBrains Mono', ui-monospace, monospace;
    }

    .p3d-inv {
        background: linear-gradient(160deg, var(--panel3d), var(--bg3d));
        border: 1px solid var(--line3d);
        border-radius: 18px;
        overflow: hidden;
        animation: invIn 0.85s cubic-bezier(0.2, 0.8, 0.2, 1) both;
        box-shadow: 0 30px 60px -30px rgba(0, 0, 0, 0.6);
    }

    @keyframes invIn {
        from {
            opacity: 0;
            transform: translateZ(-260px) rotateX(26deg);
        }
    }

    .ph3d-inv {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 16px 22px;
        border-bottom: 1px solid var(--line3d);
        font-weight: 800;
        letter-spacing: 0.03em;
        flex-wrap: wrap;
    }

    .add3d-btn {
        border: 0;
        border-radius: 99px;
        background: linear-gradient(90deg, #3fe0a8, #14b98a);
        color: #02261b !important;
        font-weight: 800;
        font-size: 0.84rem;
        padding: 10px 20px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 10px 24px -10px rgba(47, 211, 160, 0.7);
        transition: transform 0.15s ease, opacity 0.15s ease;
    }

    .add3d-btn:hover {
        transform: translateY(-1px);
        opacity: 0.95;
    }

    #cInv3d {
        display: block;
        width: 100%;
        height: 300px;
        cursor: grab;
    }

    #cInv3d:active {
        cursor: grabbing;
    }

    .lg3d {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
        padding: 4px 22px 16px;
        font-size: 0.8rem;
        color: var(--mute3d);
    }

    .lg3d i {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 3px;
        margin-right: 6px;
        vertical-align: middle;
    }

    .tw3d {
        overflow-x: auto;
        padding: 10px 18px 18px;
    }

    .table3d-inv {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
        min-width: 820px;
        font-size: 0.9rem;
        color: var(--text3d);
    }

    .table3d-inv th {
        text-align: left;
        color: var(--mute3d);
        font-size: 0.72rem;
        letter-spacing: 0.06em;
        padding: 8px 14px;
        font-weight: 700;
    }

    .table3d-inv tbody tr {
        background: rgba(0, 0, 0, 0.22);
        transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        cursor: pointer;
    }

    .table3d-inv tbody tr:hover,
    .table3d-inv tbody tr.on {
        transform: perspective(800px) translateZ(18px) rotateX(2.5deg);
        background: rgba(10, 42, 28, 0.92);
        box-shadow: 0 16px 30px -14px rgba(47, 211, 160, 0.45);
    }

    .table3d-inv td {
        padding: 14px;
        vertical-align: middle;
    }

    .table3d-inv td:first-child {
        border-radius: 10px 0 0 10px;
    }

    .table3d-inv td:last-child {
        border-radius: 0 10px 10px 0;
    }

    .pill3d-gold {
        display: inline-block;
        border: 1px solid var(--gold3d);
        color: var(--gold3d);
        border-radius: 6px;
        padding: 2px 8px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .act3d {
        display: inline-flex;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--line3d);
        background: rgba(0, 0, 0, 0.2);
    }

    .act3d a,
    .act3d button {
        background: none;
        border: 0;
        border-right: 1px solid var(--line3d);
        color: var(--mute3d);
        width: 34px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .act3d > *:last-child {
        border-right: 0;
    }

    .act3d a:hover,
    .act3d button:hover {
        background: var(--line3d);
        color: var(--text3d);
    }

    @media (prefers-reduced-motion: reduce) {
        .p3d-inv { animation: none; }
    }
</style>

@php
    $chartInvestors = [];
@endphp

<div class="inv-3d-wrap">
    <!-- 3D PETA MODAL INVESTOR -->
    <div class="p3d-inv mb-4">
        <div class="ph3d-inv">
            <span>PETA MODAL INVESTOR</span>
            <span class="mono3d" id="invChartHint" style="color: var(--mute3d); font-size: 0.8rem; font-weight: 500;">seret untuk memutar • klik baris tabel untuk sorot</span>
        </div>
        <canvas id="cInv3d" aria-label="Grafik 3D wallet, modal aktif, dan profit tiap investor"></canvas>
        <div class="lg3d">
            <span><i style="background: var(--acc3d);"></i>Total Wallet</span>
            <span><i style="background: var(--gold3d);"></i>Modal Aktif di Emiten</span>
            <span><i style="background: #5aa9e6;"></i>Total Profit</span>
        </div>
    </div>

    <!-- DAFTAR INVESTOR -->
    <div class="p3d-inv" style="animation-delay: .12s;">
        <div class="ph3d-inv">
            <span><i class="fa-solid fa-users me-2" style="color: var(--acc3d);"></i>DAFTAR INVESTOR</span>
            <a href="{{ route('investors.create') }}" class="add3d-btn">
                <i class="fa-solid fa-plus"></i> Tambah Investor
            </a>
        </div>

        <div class="tw3d">
            <table class="table3d-inv">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>INVESTOR</th>
                        <th>TOTAL WALLET</th>
                        <th>TOTAL PROFIT</th>
                        <th>MODAL AKTIF</th>
                        <th>SALDO MENGENDAP</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody id="invTableBody">
                    @forelse($investors as $index => $investor)
                        @php
                            $emitenCount = $investor->fundings->pluck('placement.ipo_id')->unique()->count();
                            $displayProfit = $investor->total_profit;
                            if (strtoupper(trim($investor->name)) !== 'MUHAMAD ALDIANSYAH') {
                                $displayProfit = $investor->total_profit / 2;
                            } else {
                                $otherProfits = \App\Models\InvestorTransaction::whereHas('investor', function($q) {
                                    $q->whereRaw('UPPER(TRIM(name)) != ?', ['MUHAMAD ALDIANSYAH']);
                                })->where('type', 'PROFIT')->sum('amount');
                                $displayProfit = $investor->total_profit + ($otherProfits / 2);
                            }

                            $chartInvestors[] = [
                                'n' => $investor->name,
                                'w' => (float) $investor->total_capital,
                                'm' => (float) $investor->active_deployment,
                                'p' => (float) $displayProfit,
                            ];
                        @endphp
                        <tr data-inv-idx="{{ $loop->index }}">
                            <td class="mono3d">{{ $investors->firstItem() + $index }}</td>
                            <td class="mono3d">
                                <div class="fw-bold text-white">{{ $investor->name }}</div>
                                <small style="color: var(--mute3d); font-size: 0.72rem;">{{ $emitenCount }} EMITEN</small>
                            </td>
                            <td class="mono3d fw-bold">Rp {{ number_format($investor->total_capital, 0, ',', '.') }}</td>
                            <td class="mono3d fw-bold" style="color: var(--acc3d);">
                                Rp {{ number_format($displayProfit, 0, ',', '.') }}
                            </td>
                            <td class="mono3d">
                                @if($investor->active_deployment > 0)
                                    <span class="pill3d-gold">
                                        Rp {{ number_format($investor->active_deployment, 0, ',', '.') }}
                                    </span>
                                    <small style="color: var(--mute3d); font-size: 0.7rem; display: block; margin-top: 3px;">SEDANG DI EMITEN</small>
                                @else
                                    <span style="color: var(--mute3d);">—</span>
                                @endif
                            </td>
                            <td class="mono3d fw-bold" style="color: var(--acc3d);">
                                Rp {{ number_format($investor->available_balance, 0, ',', '.') }}
                            </td>
                            <td onclick="event.stopPropagation();">
                                <div class="act3d">
                                    <a href="{{ route('investors.show', $investor) }}" title="Lihat Detail" aria-label="Lihat {{ $investor->name }}">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <button type="button"
                                            class="btn-deposit"
                                            title="Top Up / Tambah Saldo"
                                            aria-label="Top up wallet {{ $investor->name }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#depositModalIndex"
                                            data-name="{{ $investor->name }}"
                                            data-url="{{ route('investors.deposit', $investor) }}">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                    <button type="button"
                                            class="btn-withdraw"
                                            title="Tarik / Kembalikan Saldo"
                                            aria-label="Tarik dana {{ $investor->name }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#withdrawModalIndex"
                                            data-id="{{ $investor->id }}"
                                            data-name="{{ $investor->name }}"
                                            data-balance="{{ $investor->available_balance }}"
                                            data-url="{{ route('investors.withdraw', $investor) }}">
                                        <i class="fa-solid fa-minus"></i>
                                    </button>
                                    <a href="{{ route('investors.edit', $investor) }}" title="Ubah" aria-label="Ubah {{ $investor->name }}">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <button type="button"
                                            title="Hapus"
                                            aria-label="Hapus {{ $investor->name }}"
                                            style="color: var(--red3d);"
                                            onclick="confirmDeleteInvestor({{ $investor->id }}, '{{ addslashes($investor->name) }}')">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                                <form id="delete-investor-{{ $investor->id }}" action="{{ route('investors.destroy', $investor->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5" style="color: var(--mute3d);">
                                <i class="fa-solid fa-user-slash fa-3x mb-3 d-block"></i>
                                BELUM ADA DATA INVESTOR TERDAFTAR.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($investors->hasPages())
            <div class="d-flex justify-content-center pb-4 pt-2">
                {{ $investors->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Global Withdraw Modal -->
<div class="modal fade" id="withdrawModalIndex" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mx-3 mx-sm-auto">
        <form action="" method="POST" id="withdrawForm" class="w-100">
            @csrf
            <div class="modal-content stat-node border-0 shadow-lg rounded-4" style="background: #05160c !important;">
                <div class="modal-header border-bottom border-emerald-900 pb-3">
                    <h5 class="modal-title fw-bold text-white">TARIK SALDO: <span id="investorName" class="text-emerald-400"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4 text-center bg-black bg-opacity-40 p-3 rounded-3 border border-emerald-900">
                        <small class="text-emerald-500 d-block mb-1 opacity-75">SALDO TERSEDIA</small>
                        <h3 class="fw-bold text-white ticker-font mb-0" id="availableBalanceLabel">Rp 0</h3>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label text-emerald-500 small fw-bold mb-0">JUMLAH PENARIKAN (RP)</label>
                            <button type="button" id="btnWithdrawAllIdx" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-coins me-1"></i> TARIK SEMUA
                            </button>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-black bg-opacity-40 border-emerald-900 text-emerald-500">Rp</span>
                            <input type="text" id="withdrawAmountMaskIdx" class="form-control" placeholder="0" inputmode="numeric" required>
                            <input type="hidden" name="amount" id="withdrawAmountIdx" required min="1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-emerald-900 pt-4 pb-3 px-4 d-flex flex-column-reverse flex-sm-row justify-content-between gap-2">
                    <button type="button" class="btn btn-outline-secondary px-4 rounded-pill w-100 w-sm-auto mb-0" data-bs-dismiss="modal">BATAL</button>
                    <button type="submit" class="btn btn-danger px-4 rounded-pill fw-bold w-100 w-sm-auto mb-2 mb-sm-0">PROSES PENARIKAN</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Global Deposit Modal -->
<div class="modal fade" id="depositModalIndex" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mx-3 mx-sm-auto">
        <form action="" method="POST" id="depositForm" class="w-100">
            @csrf
            <div class="modal-content stat-node border-0 shadow-lg rounded-4" style="background: #05160c !important;">
                <div class="modal-header border-bottom border-emerald-900 pb-3">
                    <h5 class="modal-title fw-bold text-white">TOP UP SALDO: <span id="depositInvestorName" class="text-emerald-400"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-emerald-500 small fw-bold">JUMLAH DEPOSIT / TOP UP (RP)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-black bg-opacity-40 border-emerald-900 text-emerald-500">Rp</span>
                            <input type="text" id="depositAmountMaskIdx" class="form-control" placeholder="1.000.000" inputmode="numeric" required>
                            <input type="hidden" name="amount" id="depositAmountIdx" required min="1">
                        </div>
                        <small class="text-emerald-500 opacity-50">Dana ini akan ditambahkan ke saldo Wallet Investor.</small>
                    </div>
                </div>
                <div class="modal-footer border-top border-emerald-900 pt-4 pb-3 px-4 d-flex flex-column-reverse flex-sm-row justify-content-between gap-2">
                    <button type="button" class="btn btn-outline-secondary px-4 rounded-pill w-100 w-sm-auto mb-0" data-bs-dismiss="modal">BATAL</button>
                    <button type="submit" class="btn btn-success px-4 rounded-pill fw-bold text-white w-100 w-sm-auto mb-2 mb-sm-0">PROSES TOP UP</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
    (function() {
        const inv = @json($chartInvestors);
        const cv = document.getElementById('cInv3d');
        const tb = document.getElementById('invTableBody');
        const hintEl = document.getElementById('invChartHint');

        if (cv && typeof THREE !== 'undefined') {
            const r = new THREE.WebGLRenderer({ canvas: cv, antialias: true, alpha: true });
            r.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
            const sc = new THREE.Scene();
            const cam = new THREE.PerspectiveCamera(42, 1, 0.1, 100);
            sc.add(new THREE.AmbientLight(0xffffff, 0.55));
            const dl = new THREE.DirectionalLight(0xffffff, 0.9);
            dl.position.set(5, 10, 6);
            sc.add(dl);

            const G = new THREE.Group();
            sc.add(G);
            const gridSize = Math.max(16, inv.length * 4.5);
            const grid = new THREE.GridHelper(gridSize, Math.max(16, Math.round(gridSize)), 0x2fd3a0, 0x17503a);
            grid.material.transparent = true;
            grid.material.opacity = 0.4;
            G.add(grid);

            // Mini candlestick skyline behind
            let pv = 1;
            for (let i = 0; i < 24; i++) {
                const o = pv;
                const c = Math.max(0.3, pv + (Math.random() - 0.45) * 0.6);
                pv = c;
                const m = new THREE.Mesh(
                    new THREE.BoxGeometry(0.2, Math.max(0.05, Math.abs(c - o)), 0.2),
                    new THREE.MeshStandardMaterial({
                        color: c >= o ? 0x2fd3a0 : 0xe07a6a,
                        transparent: true,
                        opacity: 0.42
                    })
                );
                m.position.set(-6.9 + i * 0.6, (o + c) / 2, -5);
                G.add(m);
            }

            const allVals = inv.flatMap(d => [d.w, d.m, d.p]);
            const maxVal = Math.max(1, ...allVals);
            const cols = [0x2fd3a0, 0xe6c454, 0x5aa9e6];
            const groups = [];
            const spacing = inv.length > 5 ? 3.4 : 4.2;

            inv.forEach((d, i) => {
                const g = new THREE.Group();
                g.position.x = (i - (inv.length - 1) / 2) * spacing;

                const plate = new THREE.Mesh(
                    new THREE.BoxGeometry(3, 0.15, 1.6),
                    new THREE.MeshStandardMaterial({ color: 0x0d3a2a })
                );
                plate.position.y = 0.075;
                g.add(plate);

                [d.w, d.m, d.p].forEach((v, k) => {
                    const b = new THREE.Mesh(
                        new THREE.BoxGeometry(0.7, 1, 0.7),
                        new THREE.MeshStandardMaterial({
                            color: cols[k],
                            roughness: 0.3,
                            metalness: 0.35,
                            emissive: 0
                        })
                    );
                    b.position.x = (k - 1) * 0.9;
                    b.userData.h = 0.14 + (Math.max(0, v) / maxVal) * 4.2;
                    b.scale.y = 0.01;
                    g.add(b);
                });

                G.add(g);
                groups.push(g);
            });

            let sel = -1, rot = 0.5, drag = false, px = 0;
            cv.addEventListener('pointerdown', e => {
                drag = true;
                px = e.clientX;
                cv.setPointerCapture(e.pointerId);
            });
            cv.addEventListener('pointerup', () => drag = false);
            cv.addEventListener('pointermove', e => {
                if (drag) {
                    rot += (e.clientX - px) * 0.008;
                    px = e.clientX;
                }
            });

            const rpFmt = v => 'Rp ' + Number(v || 0).toLocaleString('id-ID');
            function pick(i) {
                sel = sel === i ? -1 : i;
                if (tb) {
                    tb.querySelectorAll('tr[data-inv-idx]').forEach(tr => {
                        tr.classList.toggle('on', Number(tr.dataset.invIdx) === sel);
                    });
                }
                if (hintEl) {
                    if (sel >= 0 && inv[sel]) {
                        const d = inv[sel];
                        hintEl.textContent = `${d.n} • Wallet: ${rpFmt(d.w)} • Aktif: ${rpFmt(d.m)} • Profit: ${rpFmt(d.p)}`;
                        hintEl.style.color = '#2fd3a0';
                    } else {
                        hintEl.textContent = 'seret untuk memutar • klik baris tabel untuk sorot';
                        hintEl.style.color = '#88ab9b';
                    }
                }
            }

            if (tb) {
                tb.addEventListener('click', e => {
                    const tr = e.target.closest('tr[data-inv-idx]');
                    if (tr) pick(Number(tr.dataset.invIdx));
                });
            }

            function sz() {
                const w = cv.clientWidth || 320;
                const h = cv.clientHeight || 300;
                r.setSize(w, h, false);
                cam.aspect = w / h;
                const baseZ = w < 600 ? 17 : 12;
                cam.position.z = inv.length > 4 ? baseZ + (inv.length - 4) * 1.4 : baseZ;
                cam.updateProjectionMatrix();
            }
            window.addEventListener('resize', sz);
            sz();

            const red = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const t0 = performance.now();
            (function loop(now) {
                const t = (now - t0) / 1000;
                if (!drag && !red) rot += 0.002;
                G.rotation.y = Math.sin(rot) * 0.6;
                cam.position.y = 5;
                cam.lookAt(0, 1.4, 0);

                groups.forEach((g, i) => {
                    const on = sel === i;
                    const dim = sel >= 0 && !on;
                    g.position.y += ((on ? 0.45 : 0) - g.position.y) * 0.1;
                    g.children.slice(1).forEach((b, k) => {
                        const kk = red ? 1 : Math.min(1, Math.max(0, (t - i * 0.2 - k * 0.1) / 0.9));
                        b.scale.y = Math.max(0.01, b.userData.h * (1 - Math.pow(1 - kk, 3)));
                        b.position.y = 0.15 + b.scale.y / 2;
                        b.material.emissive.setHex(on ? 0x224433 : 0);
                        b.material.transparent = true;
                        b.material.opacity = dim ? 0.35 : 1;
                    });
                });

                r.render(sc, cam);
                requestAnimationFrame(loop);
            })(t0);
        }
    })();

    $(document).ready(function() {
        function setupMask(maskId, realId) {
            const maskInput = document.getElementById(maskId);
            const realInput = document.getElementById(realId);
            if(!maskInput) return;
            
            maskInput.addEventListener('input', function(e) {
                let value = this.value.replace(/\D/g, '');
                realInput.value = value;
                if(value) {
                    this.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                } else {
                    this.value = '';
                }
            });
            
            if(realInput.value) {
                maskInput.value = realInput.value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
        }

        setupMask('depositAmountMaskIdx', 'depositAmountIdx');
        setupMask('withdrawAmountMaskIdx', 'withdrawAmountIdx');

        $('.btn-withdraw').on('click', function() {
            const name = $(this).data('name');
            const balance = Math.floor(parseFloat($(this).data('balance')) || 0);
            const url = $(this).data('url');

            $('#withdrawForm').attr('action', url);
            $('#withdrawForm').data('max-balance', balance);
            $('#investorName').text(name);
            $('#availableBalanceLabel').text('Rp ' + balance.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
            $('#btnWithdrawAllIdx').prop('disabled', balance <= 0);
            
            $('#withdrawAmountMaskIdx').val('');
            $('#withdrawAmountIdx').val('');
        });

        $('#btnWithdrawAllIdx').on('click', function() {
            const maxBalance = Math.floor(parseFloat($('#withdrawForm').data('max-balance')) || 0);
            if (maxBalance <= 0) return;

            $('#withdrawAmountIdx').val(maxBalance);
            $('#withdrawAmountMaskIdx').val(maxBalance.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
        });

        $('#withdrawForm').on('submit', function(e) {
            const withdrawAmount = parseInt($('#withdrawAmountIdx').val(), 10) || 0;
            const maxBalance = parseFloat($(this).data('max-balance')) || 0;
            
            if (withdrawAmount > maxBalance) {
                e.preventDefault();
                const formattedMax = maxBalance.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                Swal.fire({
                    icon: 'error',
                    title: 'Saldo Tidak Cukup',
                    text: 'Jumlah penarikan melebihi sisa saldo yang tersedia (Rp ' + formattedMax + ').',
                    background: '#05160c',
                    color: '#ffffff',
                    confirmButtonColor: '#10b981'
                });
            }
        });

        $('.btn-deposit').on('click', function() {
            const name = $(this).data('name');
            const url = $(this).data('url');

            $('#depositForm').attr('action', url);
            $('#depositInvestorName').text(name);
            
            $('#depositAmountMaskIdx').val('');
            $('#depositAmountIdx').val('');
        });

        window.confirmDeleteInvestor = function(id, name) {
            Swal.fire({
                title: 'Hapus Investor?',
                text: `Anda yakin ingin menghapus investor ${name}? Tindakan ini tidak dapat dibatalkan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#05160c',
                color: '#ffffff'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-investor-' + id).submit();
                }
            });
        };
    });
</script>
@endsection
