@extends('layouts.app')

@section('title', 'Input Jual Sekaligus: ' . $ipo->code)

@section('content')
<div class="mb-4">
    <a href="{{ route('ipos.show', $ipo) }}" class="text-decoration-none text-muted">
        <i class="fa-solid fa-arrow-left me-1"></i> Batal & Kembali
    </a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent border-bottom-0 pt-4">
        <h5 class="fw-bold text-white mb-0">Input Harga Jual per Akun (Realisasi)</h5>
        <p class="text-muted small">Setiap akun bisa memiliki harga jual yang berbeda-beda.</p>
    </div>
    <div class="card-body">
        <!-- Global Setter -->
        <div class="row align-items-end g-3 mb-4 p-3 rounded" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(16, 185, 129, 0.1);">
            <div class="col-md-4">
                <label class="form-label fw-bold text-white">Set Harga Jual Masal (Opsional)</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" id="global_sell_price" class="form-control" placeholder="Isi untuk menyamakan semua...">
                    <button type="button" id="apply_global" class="btn btn-outline-success">Terapkan</button>
                </div>
            </div>
            <div class="col-md-8 text-md-end">
                <button type="button" id="btnSaveSaleJson" class="btn btn-primary-custom px-5 py-2 fw-bold shadow-sm">
                    <i class="fa-solid fa-check-circle me-2"></i>Simpan Seluruh Hasil Penjualan
                </button>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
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
                <input type="text" id="tblSearch" class="form-control form-control-sm bg-black border-emerald-900 text-white" placeholder="Nama / platform / investor..." style="width: 210px;">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="text-uppercase small">
                    <tr>
                        <th class="ps-3" style="width: 50px;">#</th>
                        <th>Akun Mitra</th>
                        <th>Pemodal / Investor</th>
                        <th>Jatah (Lot)</th>
                        <th>Modal Terpakai (Rp)</th>
                        <th style="width: 200px;">Harga Jual (Rp)</th>
                        <th>Total Return (Rp)</th>
                        <th>Net Profit (Rp)</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="saleTableBody"></tbody>
            </table>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-3 mt-2 border-top border-emerald-900 border-opacity-50">
            <div id="tblInfo" class="small text-white opacity-75"></div>
            <nav aria-label="Navigasi halaman penjualan">
                <ul id="tblPagination" class="pagination pagination-sm mb-0"></ul>
            </nav>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const placements = @json($placementsJson);
    placements.forEach((p, idx) => { p._idx = idx; p.dirty = false; });
    const storeUrl = @json(route('ipo-sales.store', $ipo));
    const csrfToken = @json(csrf_token());
    const tbody = document.getElementById('saleTableBody');
    const pageSizeEl = document.getElementById('tblPageSize');
    const searchEl = document.getElementById('tblSearch');
    const infoEl = document.getElementById('tblInfo');
    const paginationEl = document.getElementById('tblPagination');

    let pageSize = 10;
    let currentPage = 1;
    let searchQuery = '';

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

    function calcMetrics(p) {
        const sellPrice = Number(p.sell_price) || 0;
        const totalReturn = (Number(p.lot_allocated) || 0) * 100 * sellPrice;
        const taxFee = totalReturn * 0.0025;
        const netProfit = totalReturn - (Number(p.total_used) || 0) - taxFee;
        return { totalReturn, netProfit };
    }

    function canSaveSaleRow(p) {
        const hasPrice = p.sell_price !== '' && Number(p.sell_price) >= 0;
        if (!hasPrice) return false;
        return !p.has_sale || Boolean(p.dirty);
    }

    function syncSaleSaveBtn(tr, p) {
        const btn = tr.querySelector('.btn-save-row');
        if (!btn) return;
        const allowed = canSaveSaleRow(p);
        btn.disabled = !allowed;
        if (!allowed) {
            btn.className = 'btn btn-sm btn-outline-secondary opacity-50 px-3 rounded-pill btn-save-row';
            btn.style.cssText = '';
            btn.title = p.has_sale && !p.dirty
                ? 'Sudah tersimpan di Database (ubah harga jual untuk simpan ulang)'
                : 'Isi harga jual dulu untuk menyimpan';
        } else {
            btn.className = 'btn btn-sm text-white fw-bold px-3 rounded-pill btn-save-row';
            btn.style.cssText = 'background:#d97706; border-color:#d97706;';
            btn.title = 'Simpan Baris Ini ke Database (JSON)';
        }
        btn.innerHTML = '<i class="fa-solid fa-check"></i>';
    }

    function setSaleStatusBadge(tr, p) {
        const wrap = tr.querySelector('.row-badge-wrap');
        if (!wrap) return;
        let badge = wrap.querySelector('.row-status-badge');
        if (!p.dirty && !p.has_sale) {
            if (badge) badge.remove();
            return;
        }
        if (!badge) {
            badge = document.createElement('span');
            wrap.appendChild(badge);
        }
        badge.className = 'badge text-white row-status-badge';
        if (p.dirty) {
            badge.style.cssText = 'background: rgba(245, 158, 11, 0.25); border: 1px solid rgba(245, 158, 11, 0.5); font-size: 0.6rem;';
            badge.textContent = 'BELUM DISIMPAN';
        } else {
            badge.style.cssText = 'background: rgba(16, 185, 129, 0.25); border: 1px solid rgba(16, 185, 129, 0.5); font-size: 0.6rem;';
            badge.textContent = 'TERSIMPAN';
        }
    }

    function getFilteredRows() {
        if (!searchQuery) return placements;
        const q = searchQuery.toLowerCase();
        return placements.filter(p =>
            p.owner_name.toLowerCase().includes(q) ||
            p.platform.toLowerCase().includes(q) ||
            (p.investors && p.investors.some(name => name.toLowerCase().includes(q)))
        );
    }

    function renderRows() {
        const filtered = getFilteredRows();
        const total = filtered.length;
        const size = pageSize === 0 ? Math.max(1, total) : pageSize;
        const totalPages = Math.max(1, Math.ceil(total / size));
        if (currentPage > totalPages) currentPage = totalPages;

        const startIdx = (currentPage - 1) * size;
        const pageItems = filtered.slice(startIdx, startIdx + size);

        if (total === 0) {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-white opacity-50">Data tidak ditemukan.</td></tr>';
        } else {
            let html = '';
            for (let k = 0; k < pageItems.length; k++) {
                const p = pageItems[k];
                const i = p._idx;
                const rowNum = startIdx + k + 1;
                const { totalReturn, netProfit } = calcMetrics(p);
                const profitCls = netProfit < 0 ? 'text-danger' : (netProfit > 0 ? 'text-success-custom' : '');
                const allowed = canSaveSaleRow(p);
                const saveCls = !allowed ? 'btn-outline-secondary opacity-50' : 'text-white fw-bold';
                const saveStyle = allowed ? 'style="background:#d97706; border-color:#d97706;"' : '';
                const saveTitle = !allowed
                    ? (p.has_sale && !p.dirty ? 'Sudah tersimpan di Database (ubah harga jual untuk simpan ulang)' : 'Isi harga jual dulu untuk menyimpan')
                    : 'Simpan Baris Ini ke Database (JSON)';
                const badgeHtml = p.dirty
                    ? '<span class="badge text-white row-status-badge" style="background: rgba(245, 158, 11, 0.25); border: 1px solid rgba(245, 158, 11, 0.5); font-size: 0.6rem;">BELUM DISIMPAN</span>'
                    : (p.has_sale ? '<span class="badge text-white row-status-badge" style="background: rgba(16, 185, 129, 0.25); border: 1px solid rgba(16, 185, 129, 0.5); font-size: 0.6rem;">TERSIMPAN</span>' : '');
                const investorsHtml = (p.investors || []).map(name => `
                    <div class="small mb-1">
                        <i class="fa-solid fa-user-tag me-1 text-success opacity-75"></i>
                        <span class="text-white-50 fw-bold">${esc(name)}</span>
                    </div>
                `).join('');

                html += `
                    <tr class="sale-row" data-idx="${i}">
                        <td class="ps-3 text-white-50 fw-bold">${rowNum}</td>
                        <td>
                            <div class="fw-bold text-white">${esc(p.owner_name)}</div>
                            <div class="d-flex align-items-center gap-1 flex-wrap mt-1 row-badge-wrap">
                                <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 small fw-normal">${esc(p.platform)}</span>
                                ${badgeHtml}
                            </div>
                        </td>
                        <td>${investorsHtml}</td>
                        <td><span class="fw-bold text-white">${fmtId(p.lot_allocated)}</span> Lot</td>
                        <td><span class="text-muted small">Rp ${fmtId(p.total_used)}</span></td>
                        <td>
                            <div class="input-group input-group-sm mb-0">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control sell-input fw-bold shadow-sm" data-idx="${i}" value="${p.sell_price !== '' ? p.sell_price : ''}" placeholder="0" min="0" required>
                            </div>
                        </td>
                        <td><span class="text-white small return-label">Rp ${fmtId(totalReturn)}</span></td>
                        <td><span class="fw-bold profit-label ${profitCls}">Rp ${fmtId(netProfit)}</span></td>
                        <td class="pe-3 text-end">
                            <button type="button" class="btn btn-sm ${saveCls} px-3 rounded-pill btn-save-row" ${saveStyle} data-idx="${i}" title="${saveTitle}" ${!allowed ? 'disabled' : ''}>
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </td>
                    </tr>`;
            }
            tbody.innerHTML = html;
        }

        infoEl.textContent = total === 0 ? 'Tidak ada data' : `Hal. ${currentPage} dari ${totalPages} (${total} akun)`;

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
            renderRows();
        }
    });

    pageSizeEl.addEventListener('change', () => {
        pageSize = Number(pageSizeEl.value) || 0;
        currentPage = 1;
        renderRows();
    });

    searchEl.addEventListener('input', () => {
        searchQuery = searchEl.value.trim();
        currentPage = 1;
        renderRows();
    });

    tbody.addEventListener('input', e => {
        if (!e.target.classList.contains('sell-input')) return;
        const idx = Number(e.target.dataset.idx);
        const p = placements[idx];
        if (!p) return;

        p.sell_price = e.target.value === '' ? '' : Math.max(0, Number(e.target.value) || 0);
        p.dirty = p.sell_price !== '';
        const { totalReturn, netProfit } = calcMetrics(p);
        const tr = e.target.closest('tr');
        tr.querySelector('.return-label').textContent = `Rp ${fmtId(totalReturn)}`;
        const profitEl = tr.querySelector('.profit-label');
        profitEl.textContent = `Rp ${fmtId(netProfit)}`;
        profitEl.classList.toggle('text-danger', netProfit < 0);
        profitEl.classList.toggle('text-success-custom', netProfit > 0);
        syncSaleSaveBtn(tr, p);
        setSaleStatusBadge(tr, p);
    });

    tbody.addEventListener('click', async e => {
        const btn = e.target.closest('.btn-save-row');
        if (!btn) return;
        const idx = Number(btn.dataset.idx);
        const p = placements[idx];
        if (!p) return;

        if (p.sell_price === '' || Number(p.sell_price) < 0) {
            Swal.fire({ icon: 'warning', title: 'Harga Jual Kosong', text: `Isi harga jual untuk akun ${p.owner_name} terlebih dahulu.`, background: '#05160c', color: '#fff' });
            return;
        }

        const orig = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        try {
            const res = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    allocations: [{
                        placement_id: p.placement_id,
                        sell_price: Number(p.sell_price) || 0
                    }]
                })
            });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menyimpan baris.');

            p.has_sale = true;
            p.dirty = false;
            const tr = btn.closest('tr');
            syncSaleSaveBtn(tr, p);
            setSaleStatusBadge(tr, p);
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: `${p.owner_name} tersimpan!`, showConfirmButton: false, timer: 1600, background: '#05160c', color: '#fff' });
        } catch (err) {
            btn.disabled = false;
            btn.innerHTML = orig;
            Swal.fire({ icon: 'error', title: 'Gagal!', text: err.message, background: '#05160c', color: '#fff' });
        }
    });

    document.getElementById('apply_global').addEventListener('click', () => {
        const val = document.getElementById('global_sell_price').value;
        if (!val) return;
        const globalPrice = Math.max(0, Number(val) || 0);
        let appliedCount = 0;
        let skippedCount = 0;

        for (let i = 0; i < placements.length; i++) {
            if (placements[i].sell_price === '' || Number(placements[i].sell_price) === 0) {
                placements[i].sell_price = globalPrice;
                placements[i].dirty = true;
                appliedCount++;
            } else {
                skippedCount++;
            }
        }
        renderRows();

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Terapkan Masal!',
                text: `Harga jual berhasil diterapkan ke ${appliedCount} akun. ${skippedCount} akun dilewati karena sudah terisi.`,
                timer: 2000,
                showConfirmButton: false,
                background: '#198754',
                color: '#fff',
                iconColor: '#fff',
            });
        }
    });

    document.getElementById('btnSaveSaleJson').addEventListener('click', async function() {
        for (let i = 0; i < placements.length; i++) {
            if (placements[i].sell_price === '' || Number(placements[i].sell_price) < 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Harga Jual Kosong',
                    text: `Isi harga jual untuk akun ${placements[i].owner_name} terlebih dahulu.`,
                    background: '#05160c',
                    color: '#fff'
                });
                return;
            }
        }

        const rowsToSend = placements.filter(p => p.dirty || !p.has_sale);
        if (rowsToSend.length === 0) {
            Swal.fire({
                icon: 'info',
                title: 'Sudah Tersimpan Semua',
                text: 'Seluruh harga jual sudah tersimpan di database.',
                background: '#05160c',
                color: '#fff'
            });
            return;
        }

        const btn = this;
        const origHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin me-2"></i> MENYIMPAN ${rowsToSend.length} BARIS...`;

        const payload = {
            allocations: rowsToSend.map(p => ({
                placement_id: p.placement_id,
                sell_price: Number(p.sell_price) || 0
            }))
        };

        try {
            const res = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menyimpan hasil penjualan.');

            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                timer: 1300,
                showConfirmButton: false,
                background: '#05160c',
                color: '#fff'
            }).then(() => {
                window.location.href = data.redirect;
            });
        } catch (err) {
            btn.disabled = false;
            btn.innerHTML = origHtml;
            Swal.fire({ icon: 'error', title: 'Gagal!', text: err.message, background: '#05160c', color: '#fff' });
        }
    });

    renderRows();
});
</script>
@endsection
@endsection
