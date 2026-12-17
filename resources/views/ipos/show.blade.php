@extends('layouts.app')

@section('title', 'Detail Event IPO: ' . $ipo->code)

@section('content')
@php
    $totalCapitalOrdered = $placements->sum('capital_allocated');
    $totalNetProfit = $placements->sum(fn($p) => $p->sale ? $p->sale->net_profit : 0);
    $placementsCount = $placements->count();
@endphp

<div class="mb-4 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
    <a href="{{ route('ipos.index') }}" class="btn btn-sm btn-outline-secondary border-emerald-900 text-emerald-500 px-3 rounded-pill hover-emerald shadow-sm">
        <i class="fa-solid fa-arrow-left me-2"></i> KEMBALI KE DAFTAR
    </a>
    <div class="badge bg-{{ $ipo->status_color }} bg-opacity-10 text-{{ $ipo->status_color == 'primary' ? 'emerald-400' : ($ipo->status_color == 'warning' ? 'warning' : 'white') }} border border-{{ $ipo->status_color }} border-opacity-25 px-3 py-2 fs-6 shadow-sm rounded-pill mt-2 mt-sm-0">
        STATUS: {{ strtoupper($ipo->status_label) }}
    </div>
</div>

<!-- Step Progress Indicator -->
<div class="card stat-node border-0 shadow-lg mb-4">
    <div class="card-body py-4">
        <div class="row text-center position-relative">
            <div class="position-absolute top-50 start-0 translate-middle-y w-100 px-5 d-none d-md-block" style="z-index: 0;">
                <div style="border-top: 2px dashed rgba(16, 185, 129, 0.25);"></div>
            </div>

            @php $steps = [
                ['icon' => 'fa-plus-circle', 'label' => 'Modal', 'desc' => 'Pesan Saham', 'url' => '#', 'modal' => $placementsCount === 0 ? '#selectMitrasModal' : null, 'min_step' => 1],
                ['icon' => 'fa-hand-holding-dollar', 'label' => 'Jatah', 'desc' => 'Allotment', 'url' => route('ipos.allotment-bulk', $ipo), 'min_step' => 2],
                ['icon' => 'fa-money-bill-trend-up', 'label' => 'Jual', 'desc' => 'Realisasi', 'url' => route('ipo-sales.create', $ipo), 'min_step' => 3],
                ['icon' => 'fa-coins', 'label' => 'Profit', 'desc' => 'Bagi Hasil', 'url' => route('profit-distribution.index'), 'min_step' => 4]
            ]; @endphp

            @foreach($steps as $index => $s)
            @php
                $currentStep = $index + 1;
                $isCurrent = $ipoStep == $currentStep;
                $isClickable = $ipoStep >= $s['min_step'];
                $actualUrl = $isClickable ? $s['url'] : '#';
                $circleBgClass = $isCurrent ? 'bg-success text-white shadow-success' : 'text-white opacity-25 border border-emerald-900';
            @endphp
            <div class="col position-relative" style="z-index: 1;">
                <a href="{{ $actualUrl }}" class="text-decoration-none d-block {{ ($isClickable && $actualUrl !== '#') ? 'hover-translate' : '' }}"
                   {!! !$isClickable ? 'style="cursor: not-allowed;" title="Selesaikan langkah sebelumnya terlebih dahulu"' : '' !!}
                   {!! isset($s['modal']) ? 'data-bs-toggle="modal" data-bs-target="'.$s['modal'].'"' : '' !!}>
                    <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center shadow-sm transition-all
                        {{ $circleBgClass }}"
                        style="width: 50px; height: 50px; {{ $isCurrent ? '' : 'background-color: #05160c;' }}">
                        <i class="fa-solid {{ $s['icon'] }} fs-5"></i>
                        @if(!$isClickable)
                            <div class="position-absolute bg-dark rounded-circle d-flex align-items-center justify-content-center border border-emerald-900" style="width: 18px; height: 18px; bottom: 0; right: 0;">
                                <i class="fa-solid fa-lock text-emerald-500" style="font-size: 0.5rem;"></i>
                            </div>
                        @endif
                    </div>
                    <h6 class="fw-bold mb-0 {{ $isCurrent ? 'text-success' : 'text-white opacity-25' }} small mt-1 ticker-font">
                        {{ strtoupper($s['label']) }}
                    </h6>
                    <small class="text-white opacity-50 d-none d-md-block" style="font-size: 0.65rem;">{{ strtoupper($s['desc']) }}</small>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Sidebar: IPO Info -->
    <div class="col-md-4">
        <div class="card stat-node border-0 shadow-lg mb-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="p-4 text-white position-relative overflow-hidden border-bottom border-emerald-900" style="background: linear-gradient(135deg, #064e3b 0%, #022c22 100%);">
                    <div class="d-flex justify-content-between align-items-start position-relative" style="z-index: 2;">
                        <div>
                            <h1 class="fw-bold mb-0 ticker-font">{{ $ipo->code }}</h1>
                            <p class="mb-0 opacity-75 small text-emerald-300">{{ $ipo->name }}</p>
                        </div>
                        <div class="text-end">
                            <div id="live-pulse-badge" class="badge bg-black bg-opacity-50 rounded-pill px-3 py-2 border border-emerald-500 border-opacity-25 d-none shadow-sm">
                                <span class="spinner-grow spinner-grow-sm text-success me-1" role="status" style="width: 8px; height: 8px;"></span>
                                <span class="small fw-bold text-uppercase" style="font-size: 0.65rem;">Live</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    <div id="live-price-container" class="mb-4 text-center d-none bg-black bg-opacity-40 p-3 rounded-3 border border-emerald-900 shadow-inner">
                        <div class="display-6 fw-bold text-white mb-0 ticker-font" id="live-price-display">Rp -</div>
                        <div class="fw-bold" id="live-change-display">--%</div>
                        <div class="text-white opacity-50 mt-1" style="font-size: 0.6rem;">LAST UPDATED: <span id="live-time-display">-</span></div>
                    </div>

                    <div class="mb-3 d-flex justify-content-between border-bottom border-emerald-900 border-opacity-30 pb-2">
                        <span class="text-white small opacity-75">HARGA PENAWARAN</span>
                        <span class="fw-bold text-white ticker-font">Rp {{ number_format($ipo->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="mb-3 d-flex justify-content-between border-bottom border-emerald-900 border-opacity-30 pb-2">
                        <span class="text-white small opacity-75">LISTING DATE</span>
                        <span class="fw-bold text-white ticker-font">{{ strtoupper(date('d M Y', strtotime($ipo->ipo_date))) }}</span>
                    </div>

                    <div id="live-roi-container" class="mt-4 p-3 bg-black bg-opacity-40 rounded-3 border border-emerald-900 shadow-inner d-none">
                        <div class="text-center">
                            <small class="text-white d-block text-uppercase mb-1 opacity-75" style="font-size: 0.6rem;">Real-time Performance (ROI)</small>
                            <h3 class="fw-bold mb-0 ticker-font" id="live-roi-display">--%</h3>
                        </div>
                    </div>

                    <div class="mt-4 p-4 text-center stat-node border-emerald-500 border-opacity-10 shadow-lg">
                        <small class="text-emerald-500 d-block text-uppercase mb-2 fw-bold" style="font-size: 0.65rem;">Total Modal Pesanan</small>
                        <h4 class="fw-bold text-white mb-0 ticker-font" id="sidebarTotalCapital">Rp {{ number_format($totalCapitalOrdered, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Next Action Card -->
        <div class="card stat-node border-0 shadow-lg mb-4 border-start border-4 border-{{ $ipo->status_color }}">
            <div class="card-body p-4">
                <h6 class="fw-bold text-white mb-3 ticker-font">STATUS SEKARANG:</h6>
                @if($ipoStep == 1)
                    <p class="small text-white opacity-75 mb-4">Belum ada dana yang dipesan? Mulai alokasikan modal dari investor ke akun mitra.</p>
                    @if($placementsCount === 0)
                        <button type="button" class="btn btn-primary-custom w-100 py-3 fw-bold rounded-pill shadow-lg" data-bs-toggle="modal" data-bs-target="#selectMitrasModal">
                            <i class="fa-solid fa-plus-circle me-2"></i>PILIH MITRA & TAMBAH PESANAN
                        </button>
                    @else
                        <div class="d-flex gap-2 mb-4">
                            <button type="button" class="btn btn-outline-warning flex-grow-1 py-3 fw-bold rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#selectMitrasModal">
                                <i class="fa-solid fa-pen-to-square me-2"></i>UBAH PILIHAN MITRA
                            </button>
                            <button type="button" class="btn btn-outline-danger px-4 py-3 fw-bold rounded-pill shadow-sm btn-reset-action"
                                    data-url="{{ route('ipos.reset-placements', $ipo) }}"
                                    data-title="RESET PILIHAN MITRA?"
                                    data-text="Semua akun Mitra yang telah dipilih (termasuk modal yang sudah diinput) akan dihapus. Anda harus memilih ulang dari awal."
                                    title="Reset Semua Pilihan Mitra">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    @endif
                @elseif($ipoStep == 2)
                    <p class="small text-white opacity-75 mb-4">Masa pemesanan selesai. Sekarang masukkan berapa jatah Lot yang didapat di setiap akun mitra.</p>
                    <div class="d-flex gap-2 mb-3">
                        <a href="{{ route('ipos.allotment-bulk', $ipo) }}" class="btn btn-warning text-dark flex-grow-1 py-3 fw-bold rounded-pill shadow-lg">
                            <i class="fa-solid fa-hand-holding-dollar me-2"></i>INPUT JATAH SEKALIGUS
                        </a>
                        <button type="button" class="btn btn-outline-danger px-4 py-3 fw-bold rounded-pill shadow-sm btn-reset-action"
                                data-url="{{ route('ipos.reset-allotments', $ipo) }}"
                                data-title="RESET SEMUA JATAH LOT?"
                                data-text="Semua data jatah lot yang telah di-input akan dihapus. Anda dapat mengisi ulang kembali."
                                title="Reset Semua Jatah">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                @elseif($ipoStep == 3)
                    <p class="small text-white opacity-75 mb-4">Semua jatah sudah di-input! Masukkan harga jual saham (Realisasi) untuk menghitung profit per akun.</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('ipo-sales.create', $ipo) }}" class="btn btn-primary-custom flex-grow-1 py-3 fw-bold rounded-pill shadow-lg">
                            <i class="fa-solid fa-chart-line me-2"></i>INPUT HASIL PENJUALAN
                        </a>
                        <button type="button" class="btn btn-outline-danger px-4 py-3 fw-bold rounded-pill shadow-sm btn-reset-action"
                                data-url="{{ route('ipos.reset-sales', $ipo) }}"
                                data-title="RESET HASIL PENJUALAN?"
                                data-text="Semua data hasil penjualan yang telah di-input akan dihapus. Anda dapat mengisi ulang kembali."
                                title="Reset Semua Penjualan">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                @elseif($ipoStep == 4)
                    <p class="small text-white opacity-75 mb-3">Penjualan selesai! Total Keuntungan Kotor: <strong class="text-success">Rp {{ number_format($totalNetProfit, 0, ',', '.') }}</strong>. Silakan bagikan profit agar saldo dompet investor dan dashboard terakumulasi.</p>
                    <div class="d-flex flex-column gap-2 mb-3">
                        <a href="{{ route('profit-distribution.index') }}" class="btn btn-warning text-dark py-3 fw-bold rounded-pill shadow-lg hover-scale">
                            <i class="fa-solid fa-coins me-2"></i>BAGIKAN PROFIT KE INVESTOR
                        </a>
                    </div>
                    <div class="text-center p-3 bg-black bg-opacity-40 rounded-3 border border-emerald-900 shadow-sm">
                        <small class="text-white d-block mb-1 opacity-75">TOTAL NET PROFIT IPO</small>
                        <h4 class="fw-bold text-success ticker-font mb-0">Rp {{ number_format($totalNetProfit, 0, ',', '.') }}</h4>
                    </div>
                @elseif($ipoStep == 5)
                    <p class="small text-white opacity-75 mb-4">Seluruh proses selesai! Profit dan modal telah berhasil didistribusikan ke saldo seluruh investor.</p>
                    <div class="text-center p-4 bg-black bg-opacity-40 rounded-3 border border-success border-opacity-30 shadow-sm mt-3">
                        <small class="text-white d-block mb-1 opacity-75">TOTAL NET PROFIT TERDISTRIBUSI</small>
                        <h3 class="fw-bold text-success ticker-font mb-0 shadow-sm">Rp {{ number_format($totalNetProfit, 0, ',', '.') }}</h3>
                        <div class="badge bg-success bg-opacity-25 text-success border border-success mt-2 px-3 py-1">
                            <i class="fa-solid fa-check-double me-1"></i> Telah Didistribusikan
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Main List: Placements (JSON-rendered client-side) -->
    <div class="col-md-8">
        <div class="card stat-node border-0 shadow-lg">
            <div class="card-header bg-black bg-opacity-20 border-bottom border-emerald-900 pt-4 px-4 pb-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <h5 class="fw-bold text-white ticker-font mb-0">
                    <i class="fa-solid fa-server me-2 text-emerald-500"></i>DETAIL RINCIAN PER AKUN
                    <span id="placementCountBadge" class="badge bg-black bg-opacity-40 text-white border border-emerald-900 border-opacity-50 ms-2" style="font-size: 0.75rem;">{{ $placementsCount }} AKUN</span>
                </h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('ipos.export-placements', $ipo) }}" class="btn btn-sm btn-outline-success px-3 rounded-pill shadow-sm">
                        <i class="fa-solid fa-file-excel me-1"></i> EKSPOR
                    </a>
                    @if($ipo->canEdit())
                        @if($ipoStep == 1)
                            <button type="button" class="btn btn-sm btn-outline-warning px-3 rounded-pill shadow-sm btn-reset-action"
                                    data-url="{{ route('ipos.reset-capitals', $ipo) }}"
                                    data-title="RESET INPUT MODAL?"
                                    data-text="Semua input modal (kapital dan lot) pada daftar di bawah ini akan di-nol-kan, tetapi daftar akun mitra tetap dipertahankan."
                                    title="Kosongkan Semua Input Modal">
                                <i class="fa-solid fa-eraser me-1"></i> RESET MODAL
                            </button>
                        @endif
                        <button type="button" class="btn btn-sm btn-primary-custom px-3 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#selectMitrasModal">
                            <i class="fa-solid fa-pen-to-square me-1"></i> UBAH / TAMBAH MITRA
                        </button>
                    @endif
                </div>
            </div>
            <div class="card-body p-0">
                @if($ipoStep == 1 && $placementsCount > 0)
                <div class="bg-black bg-opacity-40 p-3 mb-0 border-bottom border-emerald-900">
                    <div class="d-flex flex-column flex-md-row align-items-md-center gap-3">
                        <span class="text-emerald-400 fw-bold small"><i class="fa-solid fa-bolt me-1"></i> TANGAN ROBOT:</span>
                        <div class="d-flex flex-wrap gap-2 w-100 align-items-center">
                            <select id="bulk_investor_mini" class="form-select form-select-sm bg-black border-emerald-900 text-white flex-grow-1" style="min-width: 140px; max-width: 250px;">
                                <option value="">-- INVESTOR --</option>
                                @foreach($investors as $investor)
                                    <option value="{{ $investor->id }}">{{ strtoupper($investor->name) }}</option>
                                @endforeach
                            </select>
                            <div class="input-group input-group-sm flex-grow-1" style="min-width: 90px; max-width: 120px;">
                                <input type="number" id="bulk_lot_mini" class="form-control bg-black border-emerald-900 text-white fw-bold" placeholder="Lot">
                                <span class="input-group-text bg-emerald-900 bg-opacity-40 text-emerald-400 border-emerald-900">LOT</span>
                            </div>
                            <div class="input-group input-group-sm flex-grow-1" style="min-width: 110px; max-width: 140px;" title="Kosongkan untuk mengisi semua sisa akun">
                                <input type="number" id="bulk_limit_mini" class="form-control bg-black border-emerald-900 text-white fw-bold" placeholder="Semua">
                                <span class="input-group-text bg-emerald-900 bg-opacity-40 text-emerald-400 border-emerald-900">AKUN</span>
                            </div>
                            <input type="hidden" id="bulk_share_mini" value="50">
                            <button type="button" id="btn_apply_mini" class="btn btn-sm btn-primary-custom rounded-pill px-4 w-100 mt-2 mt-md-0 w-md-auto ms-md-auto" style="max-width: fit-content;">TERAPKAN</button>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Lightweight JSON Table Controls -->
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 px-3 pt-3 pb-2">
                    <div class="d-flex align-items-center gap-2 small text-white opacity-75">
                        <span>Tampilkan</span>
                        <select id="tblPageSize" class="form-select form-select-sm bg-black border-emerald-900 text-white" style="width: auto;">
                            <option value="10" selected>10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="0">Semua</option>
                        </select>
                        <span>data</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 small text-white opacity-75">
                        <span>Cari:</span>
                        <input type="text" id="tblSearch" class="form-control form-control-sm bg-black border-emerald-900 text-white" placeholder="Nama / platform..." style="width: 190px;">
                    </div>
                </div>

                <div class="d-block d-md-none small text-emerald-500 opacity-75 mb-2 px-3">
                    <i class="fa-solid fa-arrows-left-right me-1"></i> Geser tabel ke samping untuk melihat menu lainnya
                </div>

                <div class="table-responsive">
                    <table id="placementTable" class="table align-middle text-white mb-0 text-nowrap" style="width:100%">
                        <thead class="bg-black bg-opacity-20">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>AKUN MITRA</th>
                                <th>PEMODAL / INVESTOR</th>
                                @if($ipoStep < 3)
                                <th>PESANAN (LOT)</th>
                                @endif
                                @if($ipoStep > 1)
                                    <th>JATAH LOT</th>
                                @endif
                                @if($ipoStep > 2)
                                    <th>STATUS DANA</th>
                                    <th>HASIL JUAL</th>
                                    <th>NET PROFIT</th>
                                @endif
                                <th class="text-end pe-4">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="placementTableBody"></tbody>
                    </table>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 px-3 py-3 border-top border-emerald-900 border-opacity-50">
                    <div id="tblInfo" class="small text-white opacity-75"></div>
                    <nav aria-label="Navigasi halaman tabel">
                        <ul id="tblPagination" class="pagination pagination-sm mb-0"></ul>
                    </nav>
                </div>

                @if($ipoStep == 1 && $placementsCount > 0)
                    <div class="p-4 bg-black bg-opacity-20 text-center border-top border-emerald-900">
                        <button type="button" id="btnSavePlacementJson" class="btn btn-primary-custom px-5 py-3 rounded-pill shadow-lg fw-bold ticker-font">
                            <i class="fa-solid fa-save me-2"></i> SIMPAN ALOKASI MODAL
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Select Mitras Modal (JSON-driven) -->
<div class="modal fade" id="selectMitrasModal" tabindex="-1" aria-labelledby="selectMitrasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content bg-black border border-emerald-900 shadow-lg">
            <form id="selectMitrasForm">
                <div class="modal-header border-emerald-900 border-opacity-50">
                    <h5 class="modal-title fw-bold text-white ticker-font" id="selectMitrasModalLabel">PILIH AKUN MITRA</h5>
                    <button type="button" class="btn-close btn-close-white opacity-50" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-white opacity-75 small mb-4">Centang akun Mitra yang akan digunakan untuk memesan saham di IPO ini.</p>

                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
                        <div class="form-check custom-checkbox mb-0">
                            <input class="form-check-input border-emerald-500" type="checkbox" id="selectAllMitras">
                            <label class="form-check-label text-white fw-bold" for="selectAllMitras">
                                Pilih Semua Mitra
                            </label>
                        </div>
                        <div class="input-group input-group-sm" style="max-width: 300px;">
                            <span class="input-group-text bg-transparent border-emerald-900 text-emerald-500"><i class="fa-solid fa-search"></i></span>
                            <input type="text" class="form-control border-emerald-900 border-start-0 bg-black text-white" id="searchMitraInput" placeholder="Ketik min. 2 huruf untuk cari...">
                        </div>
                    </div>
                    <hr class="border-emerald-900 border-opacity-50">

                    <div id="mitraSummaryContainer" class="text-center py-4 bg-black bg-opacity-40 rounded-3 border border-emerald-900 border-opacity-50">
                        <i class="fa-solid fa-users text-emerald-500 opacity-50 mb-2 fs-2"></i>
                        <h5 class="text-white mb-1"><span id="mitraSelectedCount" class="text-emerald-400 fw-bold ticker-font">0</span> Mitra Terpilih</h5>
                        <p class="text-white opacity-50 small mb-0">dari total {{ $activeMitras->count() }} akun mitra aktif.</p>
                        <p class="text-emerald-500 opacity-75 small mt-2 mb-0"><i class="fa-solid fa-info-circle me-1"></i> Gunakan kolom pencarian di atas untuk mengecualikan atau menambah mitra tertentu.</p>
                    </div>

                    <div class="pe-2 mt-3" id="mitraListContainer" style="display: none; max-height: 460px; overflow-y: auto; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 10px;"></div>
                </div>
                <div class="modal-footer border-emerald-900 border-opacity-50">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitSelectMitras" class="btn btn-primary-custom rounded-pill px-4 fw-bold">Lanjut <i class="fa-solid fa-arrow-right ms-1"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .shadow-inner { box-shadow: inset 0 2px 6px 0 rgba(0, 0, 0, 0.4); }
    .hover-glow:hover {
        box-shadow: 0 0 15px rgba(25, 135, 84, 0.4) !important;
        background-color: #198754 !important;
        color: white !important;
    }
    .hover-emerald:hover { color: #10b981 !important; transform: translateX(-3px); transition: all 0.2s; }
    .mitra-row:last-child { border-bottom: none !important; }
    .balance-label { font-size: 0.65rem; }
    .investor-item { transition: all 0.2s ease; }
    .swal2-popup { background: #05160c !important; color: white !important; border: 1px solid #064e3b !important; border-radius: 20px !important; }
    .swal2-title { color: white !important; font-family: 'JetBrains Mono', monospace !important; }
    .swal2-html-container { color: rgba(255, 255, 255, 0.7) !important; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ticker = @json($ipo->code);
    const ipoId = {{ (int) $ipo->id }};
    const ipoPrice = {{ (float) $ipo->price }};
    const ipoStep = {{ (int) $ipoStep }};
    const csrfToken = @json(csrf_token());
    const storePlacementUrl = @json(route('ipos.store-placement', $ipo));
    const storeRowPlacementUrl = @json(route('ipos.store-row-placement', $ipo));
    const selectMitrasUrl = @json(route('ipos.select-mitras', $ipo));

    const placementsData = @json($placementsJson);
    placementsData.forEach(p => { p.dirty = false; });
    const investorsData = @json($investorsJson);
    const activeMitrasData = @json($activeMitrasJson);
    const globalInitialFunding = @json($totalsByInvestor ?? []);

    function esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function fmtId(num) {
        return Math.round(Number(num) || 0).toLocaleString('id-ID');
    }

    // Live Price Polling
    function fetchLivePrice() {
        fetch(`/ticker-live/${encodeURIComponent(ticker)}`)
            .then(r => r.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById('live-pulse-badge').classList.remove('d-none');
                    document.getElementById('live-price-container').classList.remove('d-none');
                    document.getElementById('live-roi-container').classList.remove('d-none');
                    document.getElementById('live-price-display').innerText = `Rp ${fmtId(data.current_price)}`;

                    const changeEl = document.getElementById('live-change-display');
                    changeEl.innerText = `${data.change_pct > 0 ? '+' : ''}${data.change_pct}%`;
                    changeEl.className = `fw-bold ticker-font ${data.change_pct >= 0 ? 'text-success' : 'text-danger'}`;
                    document.getElementById('live-time-display').innerText = String(data.last_update || '-').toUpperCase();

                    const roi = ipoPrice > 0 ? ((data.current_price - ipoPrice) / ipoPrice) * 100 : 0;
                    const roiEl = document.getElementById('live-roi-display');
                    roiEl.innerText = `${roi > 0 ? '+' : ''}${roi.toFixed(2)}%`;
                    roiEl.className = `fw-bold mb-0 ticker-font ${roi >= 0 ? 'text-success' : 'text-danger'}`;
                }
            })
            .catch(() => {});
    }
    fetchLivePrice();
    setInterval(fetchLivePrice, 60000);

    // --- Fast In-Memory Balance & Form State ---
    const investorPools = {};
    investorsData.forEach(inv => {
        investorPools[inv.id] = (Number(inv.balance) || 0) + (Number(globalInitialFunding[inv.id]) || 0);
    });

    const storageKey = `ipo_json_v3_${ipoId}`;

    function saveDraftToStorage() {
        if (ipoStep !== 1) return;
        const draft = {};
        placementsData.forEach(p => {
            if (p.investor_id || p.amount_funded > 0) {
                draft[p.account_id] = {
                    investor_id: p.investor_id || '',
                    lot: p.lot || 0,
                    share_pct: p.share_pct ?? 50
                };
            }
        });
        try {
            localStorage.setItem(storageKey, JSON.stringify(draft));
        } catch (e) {}
    }

    function restoreDraftFromStorage() {
        if (ipoStep !== 1) return;
        try {
            const raw = localStorage.getItem(storageKey);
            if (!raw) return;
            const draft = JSON.parse(raw);
            placementsData.forEach(p => {
                const d = draft[p.account_id];
                if (d) {
                    const nextInv = d.investor_id ? Number(d.investor_id) : null;
                    const nextLot = Number(d.lot) || 0;
                    if (nextInv !== (p.investor_id ? Number(p.investor_id) : null) || nextLot !== (Number(p.lot) || 0)) {
                        p.dirty = true;
                    }
                    p.investor_id = nextInv;
                    p.lot = nextLot;
                    p.amount_funded = p.lot * ipoPrice * 100;
                    p.share_pct = Number(d.share_pct ?? 50);
                }
            });
        } catch (e) {}
    }

    function computeInvestorMetrics() {
        const spent = {};
        let totalCapital = 0;
        placementsData.forEach(p => {
            const cap = Number(p.amount_funded) || 0;
            totalCapital += cap;
            if (p.investor_id && cap > 0) {
                spent[p.investor_id] = (spent[p.investor_id] || 0) + cap;
            }
        });
        const remaining = {};
        investorsData.forEach(inv => {
            remaining[inv.id] = (investorPools[inv.id] || 0) - (spent[inv.id] || 0);
        });
        return { spent, remaining, totalCapital };
    }

    // --- Client-Side JSON Table Pagination & Rendering ---
    let pageSize = 10;
    let currentPage = 1;
    let searchQuery = '';

    const tbody = document.getElementById('placementTableBody');
    const pageSizeEl = document.getElementById('tblPageSize');
    const searchEl = document.getElementById('tblSearch');
    const infoEl = document.getElementById('tblInfo');
    const paginationEl = document.getElementById('tblPagination');

    function getFilteredRows() {
        if (!searchQuery) return placementsData;
        const q = searchQuery.toLowerCase();
        return placementsData.filter(p =>
            p.owner_name.toLowerCase().includes(q) ||
            p.platform.toLowerCase().includes(q) ||
            (p.fundings && p.fundings.some(f => f.investor_name.toLowerCase().includes(q)))
        );
    }

    function buildInvestorOptionsHtml(selectedId, remainingMap) {
        let html = '<option value="">-- PILIH --</option>';
        for (let i = 0; i < investorsData.length; i++) {
            const inv = investorsData[i];
            const rem = remainingMap[inv.id] ?? 0;
            const sel = Number(selectedId) === Number(inv.id) ? 'selected' : '';
            html += `<option value="${inv.id}" ${sel}>${esc(inv.name)} (Rp ${fmtId(rem)})</option>`;
        }
        return html;
    }

    function canSaveRow(p) {
        if (!p.dirty) return false;
        const hasValidInput = Boolean(p.investor_id) && (Number(p.lot) || 0) > 0 && (Number(p.amount_funded) || 0) > 0;
        const isClearingSaved = (Number(p.capital_allocated) || 0) > 0;
        return hasValidInput || isClearingSaved;
    }

    function syncRowSaveButton(tr, p) {
        const saveBtn = tr.querySelector('.btn-save-row');
        if (!saveBtn) return;
        const allowed = canSaveRow(p);
        saveBtn.disabled = !allowed;
        if (!allowed) {
            saveBtn.className = 'btn btn-sm btn-outline-secondary opacity-50 px-3 rounded-pill btn-save-row';
            saveBtn.style.cssText = '';
            saveBtn.title = p.capital_allocated > 0 && !p.dirty
                ? 'Sudah tersimpan di Database (ubah data untuk simpan ulang)'
                : 'Pilih investor & isi LOT dulu untuk menyimpan';
        } else {
            saveBtn.className = 'btn btn-sm text-white fw-bold px-3 rounded-pill btn-save-row';
            saveBtn.style.cssText = 'background:#d97706; border-color:#d97706;';
            saveBtn.title = 'Simpan Baris Ini ke Database (Belum Tersimpan)';
        }
        saveBtn.innerHTML = '<i class="fa-solid fa-check"></i>';
    }

    function updateVisibleBalancesOnly() {
        if (ipoStep !== 1) return;
        const { spent, remaining, totalCapital } = computeInvestorMetrics();
        const sidebarTotalEl = document.getElementById('sidebarTotalCapital');
        if (sidebarTotalEl) {
            sidebarTotalEl.textContent = `Rp ${fmtId(totalCapital)}`;
        }

        tbody.querySelectorAll('.mitra-row').forEach(tr => {
            const accountId = Number(tr.dataset.accountId);
            const p = placementsData.find(x => x.account_id === accountId);
            if (!p) return;

            const select = tr.querySelector('.investor-select');
            const lbl = tr.querySelector('.balance-label');
            const msg = tr.querySelector('.validation-msg');
            const lotInput = tr.querySelector('.lot-modal-input');

            if (select) {
                const opts = select.options;
                for (let i = 1; i < opts.length; i++) {
                    const invId = Number(opts[i].value);
                    const inv = investorsData.find(x => x.id === invId);
                    if (inv) {
                        opts[i].textContent = `${inv.name} (Rp ${fmtId(remaining[invId] ?? 0)})`;
                    }
                }
            }

            if (!p.investor_id) {
                if (lbl) lbl.innerHTML = '';
                if (msg) msg.style.display = 'none';
                if (lotInput) lotInput.classList.remove('is-invalid');
                return;
            }

            const totalSpent = spent[p.investor_id] || 0;
            const maxAllowed = investorPools[p.investor_id] || 0;
            const rem = maxAllowed - totalSpent;

            if (lbl) {
                lbl.innerHTML = `SISA SALDO: <span class="fw-bold ticker-font ${rem < 0 ? 'text-danger' : 'text-emerald-400'}">Rp ${fmtId(rem)}</span>`;
            }

            if (totalSpent > maxAllowed) {
                if (lotInput) lotInput.classList.add('is-invalid');
                if (msg) {
                    const shortfall = totalSpent - maxAllowed;
                    msg.innerHTML = `<i class="fa-solid fa-circle-xmark me-1"></i>SALDO GLOBAL KURANG!<br><span class="opacity-75 font-monospace">Tagihan: Rp ${fmtId(totalSpent)}<br>Kurang: Rp ${fmtId(shortfall)}</span>`;
                    msg.style.display = 'block';
                }
            } else {
                if (lotInput) lotInput.classList.remove('is-invalid');
                if (msg) msg.style.display = 'none';
            }
        });
    }

    function renderTable() {
        const filtered = getFilteredRows();
        const total = filtered.length;
        const size = pageSize === 0 ? Math.max(1, total) : pageSize;
        const totalPages = Math.max(1, Math.ceil(total / size));
        if (currentPage > totalPages) currentPage = totalPages;

        const startIdx = (currentPage - 1) * size;
        const pageItems = filtered.slice(startIdx, startIdx + size);

        if (total === 0) {
            const colSpan = ipoStep === 1 ? 5 : (ipoStep === 2 ? 6 : 8);
            tbody.innerHTML = `<tr><td colspan="${colSpan}" class="text-center py-5 text-white opacity-50"><i class="fa-solid fa-folder-open fs-1 d-block mb-3"></i>${placementsData.length === 0 ? 'Belum ada modal yang dialokasikan ke akun mitra.' : 'Data tidak ditemukan'}</td></tr>`;
        } else {
            const { remaining } = ipoStep === 1 ? computeInvestorMetrics() : { remaining: {} };
            let html = '';

            for (let i = 0; i < pageItems.length; i++) {
                const p = pageItems[i];
                const rowNum = startIdx + i + 1;

                let investorColHtml = '';
                if (ipoStep === 1) {
                    investorColHtml = `
                        <div class="investor-list">
                            <div class="investor-item mb-2">
                                <div class="d-flex gap-2 align-items-center">
                                    <select class="form-select form-select-sm bg-black bg-opacity-40 border-emerald-900 text-white investor-select" style="max-width: 170px;">
                                        ${buildInvestorOptionsHtml(p.investor_id, remaining)}
                                    </select>
                                </div>
                                <div class="balance-label small mt-1 opacity-75" style="font-size: 0.65rem;"></div>
                                <div class="validation-msg small text-danger fw-bold mt-1" style="display:none; font-size: 0.65rem; white-space: normal; line-height: 1.2;"></div>
                            </div>
                        </div>`;
                } else {
                    investorColHtml = (p.fundings || []).map(f => {
                        const amtHtml = ipoStep < 3 ? `<span class="text-white opacity-50 small">Rp ${fmtId(f.amount_funded)}</span>` : '';
                        const profitHtml = f.profit !== 0
                            ? `<span class="badge bg-${f.profit > 0 ? 'success' : 'danger'} bg-opacity-10 text-${f.profit > 0 ? 'success' : 'danger'} ms-1 border border-${f.profit > 0 ? 'success' : 'danger'} border-opacity-25" style="font-size: 0.65rem;">${f.profit > 0 ? '+' : ''}Rp ${fmtId(f.profit)}</span>`
                            : '';
                        return `<div class="small mb-1 d-flex align-items-center justify-content-between"><span><i class="fa-solid fa-user-tag me-1 text-white opacity-50"></i> <span class="text-white fw-bold">${esc(f.investor_name)}</span></span><div class="text-end">${amtHtml}${profitHtml}</div></div>`;
                    }).join('');
                }

                let orderColHtml = '';
                if (ipoStep < 3) {
                    if (ipoStep === 1) {
                        orderColHtml = `
                            <td class="ticker-font">
                                <div class="input-group input-group-sm mb-1" style="max-width: 130px;">
                                    <input type="number" class="form-control form-control-sm bg-black bg-opacity-40 border-emerald-900 text-white fw-bold lot-modal-input" value="${p.lot > 0 ? p.lot : ''}" placeholder="Lot" min="0">
                                    <span class="input-group-text bg-emerald-900 bg-opacity-40 text-emerald-400 border-emerald-900">LOT</span>
                                </div>
                                <div class="small text-white opacity-75 capital-display" style="font-size: 0.65rem;">Rp ${fmtId(p.amount_funded)}</div>
                            </td>`;
                    } else {
                        const estLot = ipoPrice > 0 ? Math.floor(p.capital_allocated / (ipoPrice * 100)) : 0;
                        orderColHtml = `
                            <td class="ticker-font">
                                <div class="fw-bold text-white small">Rp ${fmtId(p.capital_allocated)}</div>
                                <div class="small text-white opacity-75" style="font-size: 0.65rem;">${estLot} LOT</div>
                            </td>`;
                    }
                }

                let allotmentColHtml = '';
                if (ipoStep > 1) {
                    allotmentColHtml = p.allocation
                        ? `<td><div class="fw-bold text-emerald-400 ticker-font small">${fmtId(p.allocation.lot_allocated)} LOT</div></td>`
                        : `<td><span class="text-warning italic opacity-75 small">PENDING</span></td>`;
                }

                let postAllotmentColsHtml = '';
                if (ipoStep > 2) {
                    const statusDanaHtml = p.allocation
                        ? `<div class="d-flex flex-column gap-1" style="font-size: 0.7rem; min-width: 140px;">
                                <div class="d-flex justify-content-between align-items-center bg-black bg-opacity-40 px-2 py-1 rounded border border-danger border-opacity-25">
                                    <span class="text-danger opacity-75"><i class="fa-solid fa-arrow-right-from-bracket me-1"></i>Used</span>
                                    <span class="text-danger fw-bold ticker-font">Rp ${fmtId(p.allocation.total_used)}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center bg-emerald-900 bg-opacity-20 px-2 py-1 rounded border border-emerald-900 border-opacity-50">
                                    <span class="text-white opacity-75"><i class="fa-solid fa-rotate-left me-1"></i>Sisa</span>
                                    <span class="text-emerald-400 fw-bold ticker-font">Rp ${fmtId(p.allocation.remaining_capital)}</span>
                                </div>
                           </div>`
                        : `<span class="text-white opacity-25">-</span>`;

                    let saleHtml = `<span class="text-white opacity-25">-</span>`;
                    let profitHtml = `<span class="text-white opacity-25">-</span>`;
                    if (p.sale) {
                        saleHtml = `<div class="fw-bold text-white small">Rp ${fmtId(p.sale.total_return)}</div><div class="small text-emerald-500" style="font-size: 0.65rem;">@ ${fmtId(p.sale.sell_price)}</div>`;
                        const cls = p.sale.net_profit >= 0 ? 'text-success' : 'text-danger';
                        const roiBadge = (p.allocation && p.allocation.total_used > 0)
                            ? `<small class="opacity-50 ${cls}" style="font-size: 0.6rem;">${((p.sale.net_profit / p.allocation.total_used) * 100).toFixed(2)}% ROI</small>`
                            : '';
                        profitHtml = `<div class="fw-bold small ${cls}">${p.sale.net_profit >= 0 ? '+' : ''}Rp ${fmtId(p.sale.net_profit)}</div>${roiBadge}`;
                    } else if (p.allocation && p.allocation.lot_allocated === 0) {
                        saleHtml = `<div class="fw-bold text-white small opacity-50">Rp 0</div>`;
                        profitHtml = `<div class="fw-bold small text-white opacity-50">Rp 0</div>`;
                    }

                    postAllotmentColsHtml = `<td>${statusDanaHtml}</td><td>${saleHtml}</td><td>${profitHtml}</td>`;
                }

                let actionHtml = '';
                if (ipoStep === 1) {
                    const allowed = canSaveRow(p);
                    const saveBtnCls = !allowed
                        ? 'btn-outline-secondary opacity-50'
                        : 'text-white fw-bold';
                    const saveBtnStyle = allowed ? 'style="background:#d97706; border-color:#d97706;"' : '';
                    const saveTitle = !allowed
                        ? (p.capital_allocated > 0 && !p.dirty ? 'Sudah tersimpan di Database (ubah data untuk simpan ulang)' : 'Pilih investor & isi LOT dulu untuk menyimpan')
                        : 'Simpan Baris Ini ke Database (Belum Tersimpan)';
                    actionHtml = `
                        <div class="d-inline-flex align-items-center gap-1">
                            <button type="button" class="btn btn-sm ${saveBtnCls} px-3 rounded-pill btn-save-row" ${saveBtnStyle} data-account-id="${p.account_id}" title="${saveTitle}" ${!allowed ? 'disabled' : ''}>
                                <i class="fa-solid fa-check"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger px-3 rounded-pill btn-kick-row" data-account-id="${p.account_id}" data-url="${esc(p.kick_url)}" data-account-name="${esc(p.owner_name)}" title="Hapus / Keluarkan Mitra ini dari daftar IPO">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>`;
                } else if (ipoStep === 2) {
                    const icon = p.allocation ? 'fa-pen-to-square' : 'fa-bolt';
                    const title = p.allocation ? 'Update Jatah' : 'Input Jatah';
                    actionHtml = `<a href="${esc(p.allocation_url)}" class="btn btn-sm btn-success text-white rounded-circle shadow-sm hover-glow d-inline-flex align-items-center justify-content-center mx-1" style="width: 35px; height: 35px;" title="${title}"><i class="fa-solid ${icon}"></i></a>`;
                } else {
                    const icon = p.sale ? 'fa-pen-to-square' : 'fa-bolt';
                    const title = p.sale ? 'Update Jual' : 'Input Jual';
                    actionHtml = `<a href="${esc(p.sale_url)}" class="btn btn-sm btn-success text-white rounded-circle shadow-sm hover-glow d-inline-flex align-items-center justify-content-center mx-1" style="width: 35px; height: 35px;" title="${title}"><i class="fa-solid ${icon}"></i></a>`;
                }

                html += `
                    <tr class="news-hover mitra-row" data-account-id="${p.account_id}">
                        <td class="ps-4 text-white opacity-50">${rowNum}</td>
                        <td>
                            <div class="fw-bold text-white">${esc(p.owner_name)}</div>
                            <div class="d-flex align-items-center gap-1 flex-wrap mt-1">
                                <span class="badge bg-black bg-opacity-40 text-emerald-500 border border-emerald-900 border-opacity-30 small fw-normal">${esc(p.platform)}</span>
                                ${ipoStep === 1 ? (p.dirty ? '<span class="badge text-white row-status-badge" style="background: rgba(245, 158, 11, 0.25); border: 1px solid rgba(245, 158, 11, 0.5); font-size:0.6rem;">BELUM DISIMPAN</span>' : (p.capital_allocated > 0 ? '<span class="badge text-white row-status-badge" style="background: rgba(16, 185, 129, 0.25); border: 1px solid rgba(16, 185, 129, 0.5); font-size:0.6rem;">TERSIMPAN</span>' : '')) : ''}
                            </div>
                        </td>
                        <td>${investorColHtml}</td>
                        ${orderColHtml}
                        ${allotmentColHtml}
                        ${postAllotmentColsHtml}
                        <td class="text-end pe-4">${actionHtml}</td>
                    </tr>`;
            }

            tbody.innerHTML = html;
            updateVisibleBalancesOnly();
        }

        infoEl.textContent = total === 0
            ? 'Tidak ada data'
            : `Hal. ${currentPage} dari ${totalPages} (${total} akun)`;

        // Render pagination
        let pagHtml = '';
        if (totalPages > 1) {
            const mkBtn = (page, label, disabled, active) =>
                `<li class="page-item ${disabled ? 'disabled' : ''} ${active ? 'active' : ''}">
                    <button type="button" class="page-link" data-page="${page}">${label}</button>
                 </li>`;
            pagHtml += mkBtn(currentPage - 1, 'Previous', currentPage === 1, false);
            const startP = Math.max(1, currentPage - 2);
            const endP = Math.min(totalPages, currentPage + 2);
            for (let p = startP; p <= endP; p++) {
                pagHtml += mkBtn(p, p, false, p === currentPage);
            }
            pagHtml += mkBtn(currentPage + 1, 'Next', currentPage === totalPages, false);
        }
        paginationEl.innerHTML = pagHtml;
    }

    paginationEl.addEventListener('click', e => {
        const btn = e.target.closest('button[data-page]');
        if (!btn) return;
        const nextP = Number(btn.dataset.page);
        if (nextP >= 1) {
            currentPage = nextP;
            renderTable();
        }
    });

    pageSizeEl.addEventListener('change', () => {
        pageSize = Number(pageSizeEl.value) || 0;
        currentPage = 1;
        renderTable();
    });

    searchEl.addEventListener('input', () => {
        searchQuery = searchEl.value.trim();
        currentPage = 1;
        renderTable();
    });

    function setRowStatusBadge(tr, status) {
        const badgeWrap = tr.querySelector('td:nth-child(2) > div.d-flex');
        if (!badgeWrap) return;
        let badge = badgeWrap.querySelector('.row-status-badge');
        if (!status) {
            if (badge) badge.remove();
            return;
        }
        if (!badge) {
            badge = document.createElement('span');
            badgeWrap.appendChild(badge);
        }
        badge.className = 'badge text-white row-status-badge';
        if (status === 'dirty') {
            badge.style.cssText = 'background: rgba(245, 158, 11, 0.25); border: 1px solid rgba(245, 158, 11, 0.5); font-size: 0.6rem;';
            badge.textContent = 'BELUM DISIMPAN';
        } else {
            badge.style.cssText = 'background: rgba(16, 185, 129, 0.25); border: 1px solid rgba(16, 185, 129, 0.5); font-size: 0.6rem;';
            badge.textContent = 'TERSIMPAN';
        }
    }

    function markRowDirtyUI(tr, p) {
        p.dirty = true;
        syncRowSaveButton(tr, p);
        setRowStatusBadge(tr, 'dirty');
    }

    // Event delegation for Step 1 edits (updates JSON state directly)
    tbody.addEventListener('change', e => {
        if (e.target.classList.contains('investor-select')) {
            const tr = e.target.closest('.mitra-row');
            const accountId = Number(tr.dataset.accountId);
            const p = placementsData.find(x => x.account_id === accountId);
            if (p) {
                p.investor_id = e.target.value ? Number(e.target.value) : null;
                markRowDirtyUI(tr, p);
                updateVisibleBalancesOnly();
                saveDraftToStorage();
            }
        }
    });

    tbody.addEventListener('input', e => {
        if (e.target.classList.contains('lot-modal-input')) {
            const tr = e.target.closest('.mitra-row');
            const accountId = Number(tr.dataset.accountId);
            const p = placementsData.find(x => x.account_id === accountId);
            if (p) {
                const lot = Math.max(0, Math.floor(Number(e.target.value) || 0));
                p.lot = lot;
                p.amount_funded = lot * ipoPrice * 100;
                const capEl = tr.querySelector('.capital-display');
                if (capEl) capEl.textContent = `Rp ${fmtId(p.amount_funded)}`;
                markRowDirtyUI(tr, p);
                updateVisibleBalancesOnly();
                saveDraftToStorage();
            }
        }
    });

    // Save single row (1 per 1) via JSON
    tbody.addEventListener('click', async e => {
        const saveBtn = e.target.closest('.btn-save-row');
        if (!saveBtn) return;

        const tr = saveBtn.closest('.mitra-row');
        const accountId = Number(saveBtn.dataset.accountId);
        const p = placementsData.find(x => x.account_id === accountId);
        if (!p) return;

        if (!canSaveRow(p)) {
            Swal.fire({
                icon: 'warning',
                title: 'Data Belum Lengkap',
                text: 'Pilih investor dan isi jumlah LOT (> 0) terlebih dahulu sebelum menyimpan.',
                background: '#05160c',
                color: '#fff'
            });
            return;
        }

        const { spent } = computeInvestorMetrics();
        if (p.investor_id && (spent[p.investor_id] || 0) > (investorPools[p.investor_id] || 0)) {
            Swal.fire({
                icon: 'error',
                title: 'Saldo Tidak Cukup',
                text: 'Selesaikan error saldo pada baris ini terlebih dahulu.',
                background: '#05160c',
                color: '#fff'
            });
            return;
        }

        const origHtml = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        const payload = {
            account_id: p.account_id,
            est_lot: p.lot || 0,
            mitra_share_pct: 100 - (p.share_pct ?? 50),
            investors: p.investor_id && p.amount_funded > 0 ? [{
                investor_id: p.investor_id,
                capital: p.amount_funded,
                share_pct: p.share_pct ?? 50
            }] : []
        };

        try {
            const res = await fetch(storeRowPlacementUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menyimpan baris.');

            p.dirty = false;
            p.capital_allocated = Number(data.capital_allocated ?? p.amount_funded) || 0;
            syncRowSaveButton(tr, p);
            setRowStatusBadge(tr, p.capital_allocated > 0 ? 'saved' : null);

            saveDraftToStorage();
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: `${p.owner_name} tersimpan!`, showConfirmButton: false, timer: 1600, background: '#05160c', color: '#fff' });
        } catch (err) {
            saveBtn.disabled = false;
            saveBtn.innerHTML = origHtml;
            Swal.fire({ icon: 'error', title: 'Gagal!', text: err.message, background: '#05160c', color: '#fff' });
        }
    });

    // Kick single row via JSON/AJAX
    tbody.addEventListener('click', e => {
        const btn = e.target.closest('.btn-kick-row');
        if (!btn) return;
        const accountId = Number(btn.dataset.accountId);
        const url = btn.dataset.url;
        const name = btn.dataset.accountName;

        Swal.fire({
            title: 'Keluarkan Mitra?',
            html: `Keluarkan <b>${esc(name)}</b> dari daftar IPO ini? <br><small>(Jika sudah ada modal, modal akan di-refund)</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#3f3f46',
            confirmButtonText: 'Ya, Keluarkan!',
            cancelButtonText: 'Batal',
            background: '#05160c',
            color: '#fff'
        }).then(async (result) => {
            if (!result.isConfirmed) return;
            Swal.fire({ title: 'Menghapus...', allowOutsideClick: false, background: '#05160c', color: '#fff', didOpen: () => Swal.showLoading() });

            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menghapus mitra.');

                const idx = placementsData.findIndex(x => x.account_id === accountId);
                if (idx !== -1) placementsData.splice(idx, 1);
                selectedMitraIds.delete(accountId);
                updateMitraModalCount();
                document.getElementById('placementCountBadge').textContent = `${placementsData.length} AKUN`;
                saveDraftToStorage();
                renderTable();

                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: data.message || 'Mitra dikeluarkan', showConfirmButton: false, timer: 2000, background: '#05160c', color: '#fff' });
            } catch (err) {
                Swal.fire({ icon: 'error', title: 'Gagal!', text: err.message, background: '#05160c', color: '#fff' });
            }
        });
    });

    // Tangan Robot (operates purely on placementsData JSON)
    const applyMiniBtn = document.getElementById('btn_apply_mini');
    if (applyMiniBtn) {
        applyMiniBtn.addEventListener('click', () => {
            const bulkInv = document.getElementById('bulk_investor_mini').value;
            const bulkLot = Number(document.getElementById('bulk_lot_mini').value) || 0;
            const bulkLimit = parseInt(document.getElementById('bulk_limit_mini').value, 10) || 0;
            const bulkShare = Number(document.getElementById('bulk_share_mini').value) || 50;

            if (!bulkInv && !bulkLot) return;

            const emptyRows = placementsData.filter(p => !p.investor_id);
            const emptyCount = emptyRows.length;

            if (emptyCount === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'Semua Akun Sudah Terisi',
                    text: 'Tidak ada akun kosong tersisa. Jika ingin mengubah/mengulang, gunakan tombol reset di kiri.',
                    background: '#05160c', color: '#fff', confirmButtonColor: '#10b981'
                });
                return;
            }

            if (bulkLimit > emptyCount) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kelebihan Input Akun!',
                    text: `Anda memasukkan angka ${bulkLimit} akun, padahal sisa akun yang kosong hanya ada ${emptyCount} akun.`,
                    background: '#05160c', color: '#fff', confirmButtonColor: '#10b981'
                });
                return;
            }

            let applied = 0;
            for (let i = 0; i < placementsData.length; i++) {
                if (bulkLimit > 0 && applied >= bulkLimit) break;
                const p = placementsData[i];
                if (!p.investor_id) {
                    if (bulkInv) p.investor_id = Number(bulkInv);
                    if (bulkLot > 0) {
                        p.lot = bulkLot;
                        p.amount_funded = bulkLot * ipoPrice * 100;
                    }
                    p.share_pct = bulkShare;
                    p.dirty = true;
                    applied++;
                }
            }

            if (applied > 0) {
                saveDraftToStorage();
                renderTable();
                Swal.fire({
                    icon: 'success',
                    title: 'BAM! BEKERJA KILAT!',
                    text: `Tangan robot berhasil memodali ${applied} akun mitra. Sisa akun kosong: ${emptyCount - applied}.`,
                    timer: 1800,
                    showConfirmButton: false,
                    background: '#05160c',
                    color: '#fff',
                    iconColor: '#10b981'
                });
            }
        });
    }

    // Submit All Allocations via Pure JSON (No Form / No max_input_vars limit)
    const savePlacementBtn = document.getElementById('btnSavePlacementJson');
    if (savePlacementBtn) {
        savePlacementBtn.addEventListener('click', async () => {
            const { spent } = computeInvestorMetrics();
            for (const inv of investorsData) {
                if ((spent[inv.id] || 0) > (investorPools[inv.id] || 0)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Saldo Tidak Cukup',
                        text: `Total alokasi untuk ${inv.name} melebihi batas saldo maksimal.`,
                        background: '#05160c',
                        color: '#fff'
                    });
                    return;
                }
            }

            const rowsToSend = placementsData.filter(p => p.dirty);

            if (rowsToSend.length === 0) {
                const hasSaved = placementsData.some(p => Number(p.capital_allocated) > 0);
                Swal.fire({
                    icon: hasSaved ? 'info' : 'warning',
                    title: hasSaved ? 'Sudah Tersimpan Semua' : 'Belum Ada Data Diisi',
                    text: hasSaved
                        ? 'Seluruh data yang diisi sudah tersimpan di database.'
                        : 'Pilih investor dan isi jumlah LOT minimal pada 1 akun mitra terlebih dahulu.',
                    background: '#05160c',
                    color: '#fff'
                });
                return;
            }

            const incompleteRow = rowsToSend.find(p => (p.investor_id && !(Number(p.lot) > 0)) || (!p.investor_id && Number(p.lot) > 0));
            if (incompleteRow) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Baris Belum Lengkap',
                    text: `Akun ${incompleteRow.owner_name} harus memiliki Investor dan jumlah LOT (> 0) sekaligus.`,
                    background: '#05160c',
                    color: '#fff'
                });
                return;
            }

            const originalHtml = savePlacementBtn.innerHTML;
            savePlacementBtn.disabled = true;
            savePlacementBtn.innerHTML = `<i class="fa-solid fa-spinner fa-spin me-2"></i> MENYIMPAN ${rowsToSend.length} BARIS...`;

            const payload = {
                allocations: rowsToSend.map(p => ({
                    account_id: p.account_id,
                    est_lot: p.lot || 0,
                    investors: p.investor_id && p.amount_funded > 0 ? [{
                        investor_id: p.investor_id,
                        capital: p.amount_funded,
                        share_pct: p.share_pct ?? 50
                    }] : []
                }))
            };

            try {
                const res = await fetch(storePlacementUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();

                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menyimpan alokasi modal.');
                }

                try { localStorage.removeItem(storageKey); } catch (e) {}

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message,
                    timer: 1300,
                    showConfirmButton: false,
                    background: '#05160c',
                    color: '#fff'
                }).then(() => {
                    window.location.href = data.redirect || window.location.href;
                });
            } catch (err) {
                savePlacementBtn.disabled = false;
                savePlacementBtn.innerHTML = originalHtml;
                Swal.fire({ icon: 'error', title: 'Gagal!', text: err.message, background: '#05160c', color: '#fff' });
            }
        });
    }

    // --- Select Mitras Modal (JSON-driven, lazy rendered) ---
    const selectedMitraIds = new Set(placementsData.map(p => Number(p.account_id)));
    const mitraCountEl = document.getElementById('mitraSelectedCount');
    const selectAllMitrasCb = document.getElementById('selectAllMitras');
    const searchMitraInput = document.getElementById('searchMitraInput');
    const mitraSummaryEl = document.getElementById('mitraSummaryContainer');
    const mitraListEl = document.getElementById('mitraListContainer');
    const selectMitrasForm = document.getElementById('selectMitrasForm');

    function updateMitraModalCount() {
        if (mitraCountEl) mitraCountEl.textContent = selectedMitraIds.size;
        if (selectAllMitrasCb) {
            selectAllMitrasCb.checked = activeMitrasData.length > 0 && selectedMitraIds.size === activeMitrasData.length;
        }
    }

    function renderMitraCheckboxes(query) {
        if (!mitraListEl || !mitraSummaryEl) return;
        const q = query.toLowerCase().trim();
        if (q.length < 2) {
            mitraSummaryEl.style.display = 'block';
            mitraListEl.style.display = 'none';
            mitraListEl.innerHTML = '';
            return;
        }

        const matches = activeMitrasData.filter(m => m.name.toLowerCase().includes(q)).slice(0, 120);
        mitraSummaryEl.style.display = 'none';
        mitraListEl.style.display = 'grid';

        if (matches.length === 0) {
            mitraListEl.innerHTML = '<div class="text-white opacity-50 small py-3" style="grid-column: 1 / -1;">Tidak ada mitra yang cocok.</div>';
            return;
        }

        mitraListEl.innerHTML = matches.map(m => `
            <div class="form-check custom-checkbox bg-black bg-opacity-40 p-2 rounded border border-emerald-900 border-opacity-30 d-flex align-items-center" style="height: 100%;">
                <input class="form-check-input border-emerald-500 ms-1 mitra-modal-cb flex-shrink-0" type="checkbox" value="${m.id}" id="mitra_${m.id}" ${selectedMitraIds.has(m.id) ? 'checked' : ''}>
                <label class="form-check-label text-emerald-300 ms-2 text-break" style="font-size: 0.75rem; line-height: 1.2;" for="mitra_${m.id}">${esc(m.name)}</label>
            </div>
        `).join('');
    }

    if (mitraListEl) {
        mitraListEl.addEventListener('change', e => {
            if (!e.target.classList.contains('mitra-modal-cb')) return;
            const id = Number(e.target.value);
            if (e.target.checked) selectedMitraIds.add(id);
            else selectedMitraIds.delete(id);
            updateMitraModalCount();
        });
    }

    if (selectAllMitrasCb) {
        selectAllMitrasCb.addEventListener('change', () => {
            if (selectAllMitrasCb.checked) {
                activeMitrasData.forEach(m => selectedMitraIds.add(m.id));
            } else {
                selectedMitraIds.clear();
            }
            updateMitraModalCount();
            if (searchMitraInput && searchMitraInput.value.trim().length >= 2) {
                renderMitraCheckboxes(searchMitraInput.value);
            }
        });
    }

    if (searchMitraInput) {
        searchMitraInput.addEventListener('input', () => renderMitraCheckboxes(searchMitraInput.value));
        const modalEl = document.getElementById('selectMitrasModal');
        if (modalEl) {
            modalEl.addEventListener('shown.bs.modal', () => searchMitraInput.focus());
        }
    }

    if (selectMitrasForm) {
        selectMitrasForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById('btnSubmitSelectMitras');
            const orig = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';

            try {
                const res = await fetch(selectMitrasUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ mitra_ids: Array.from(selectedMitraIds) })
                });
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal memperbarui pilihan mitra.');
                window.location.href = data.redirect || window.location.href;
            } catch (err) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = orig;
                Swal.fire({ icon: 'error', title: 'Gagal!', text: err.message, background: '#05160c', color: '#fff' });
            }
        });
    }

    // Generic Reset Action
    document.querySelectorAll('.btn-reset-action').forEach(btn => {
        btn.addEventListener('click', () => {
            const url = btn.dataset.url;
            const title = btn.dataset.title;
            const text = btn.dataset.text;

            Swal.fire({
                title, text, icon: 'warning', showCancelButton: true,
                confirmButtonColor: '#ef4444', cancelButtonColor: '#3f3f46',
                confirmButtonText: 'Ya, Reset Semua!', cancelButtonText: 'Batal',
                background: '#05160c', color: '#fff'
            }).then(async (result) => {
                if (!result.isConfirmed) return;
                Swal.fire({ title: 'Meriset Data...', text: 'Mohon tunggu sebentar', allowOutsideClick: false, background: '#05160c', color: '#fff', didOpen: () => Swal.showLoading() });
                try {
                    const res = await fetch(url, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                    });
                    const data = await res.json();
                    if (!res.ok || !data.success) throw new Error(data.message || 'Terjadi kesalahan sistem.');
                    try { localStorage.removeItem(storageKey); } catch (e) {}
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, background: '#05160c', color: '#fff', timer: 1300, showConfirmButton: false })
                        .then(() => window.location.reload());
                } catch (err) {
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: err.message, background: '#05160c', color: '#fff' });
                }
            });
        });
    });

    // Init
    updateMitraModalCount();
    restoreDraftFromStorage();
    renderTable();
});
</script>
@endsection
