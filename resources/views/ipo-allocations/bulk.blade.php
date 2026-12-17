@extends('layouts.app')

@section('title', 'Input Jatah Sekaligus: ' . $ipo->code)

@section('content')
<style>
    .btn-primary-custom {
        background: linear-gradient(135deg, #10b981 0%, #047857 100%);
        border: none;
        color: white;
    }
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #059669 0%, #064e3b 100%);
        color: white;
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.4);
    }
    .btn-success-custom {
        background: linear-gradient(135deg, #10b981 0%, #065f46 100%);
        border: none;
        color: white;
    }
    .btn-success-custom:hover {
        background: linear-gradient(135deg, #059669 0%, #064e3b 100%);
        color: white;
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.5);
    }
    .hover-glow:hover {
        box-shadow: 0 0 20px rgba(16, 185, 129, 0.3) !important;
        transform: translateY(-2px);
    }
</style>
<div class="mb-4">
    <a href="{{ route('ipos.show', $ipo) }}" class="btn btn-sm btn-outline-secondary border-emerald-900 text-emerald-500 px-3 rounded-pill hover-emerald shadow-sm">
        <i class="fa-solid fa-arrow-left me-2"></i> KEMBALI KE DETAIL IPO
    </a>
</div>

<div class="card stat-node border-0 shadow-lg mb-4">
    <div class="card-header bg-transparent border-bottom border-emerald-900 border-opacity-50 pt-4 pb-3">
        <h5 class="fw-bold mb-0 text-white ticker-font"><i class="fa-solid fa-boxes-packing me-2 text-emerald-500"></i> INPUT HASIL PENJATAHAN MASAL</h5>
    </div>
    <div class="card-body p-4">
        <div class="d-flex justify-content-end mb-4">
            <input type="hidden" id="global_price" value="{{ $ipo->price }}">
            <button type="button" id="btnSaveAllotmentJson" class="btn btn-success-custom px-5 py-2 fw-bold shadow-lg rounded-pill hover-glow">
                <i class="fa-solid fa-save me-2"></i>SIMPAN SEMUA PENJATAHAN
            </button>
        </div>

        <!-- Bulk Apply Panel -->
        <div class="card border border-emerald-900 border-opacity-50 shadow-sm mb-4 bg-emerald-900 bg-opacity-10" style="border-style: dashed !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0 text-emerald-400 ticker-font"><i class="fa-solid fa-bolt me-2"></i>TANGAN ROBOT (ISI CEPAT)</h6>
                    <small class="text-emerald-500 opacity-75">Terapkan jatah Lot yang sama ke semua akun mitra</small>
                </div>
                <div class="row align-items-end g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-emerald-500">JATAH EST. (LOT)</label>
                        <div class="input-group">
                            <input type="number" id="bulk_lot_mini" class="form-control bg-black border-emerald-900 text-white fw-bold ticker-font" placeholder="Contoh: 3" min="0">
                            <span class="input-group-text bg-emerald-900 bg-opacity-40 text-emerald-400 border-emerald-900 fw-bold">LOT</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="button" id="btn-bulk-apply-lot" class="btn btn-primary-custom fw-bold px-4 rounded-pill shadow-lg w-100 py-2">
                            TERAPKAN <i class="fa-solid fa-angles-down ms-1"></i>
                        </button>
                    </div>
                </div>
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
                <input type="text" id="tblSearch" class="form-control form-control-sm bg-black border-emerald-900 text-white" placeholder="Nama / platform..." style="width: 190px;">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="bg-black bg-opacity-20">
                    <tr>
                        <th class="ps-4" style="width: 50px;">#</th>
                        <th>AKUN MITRA</th>
                        <th>MODAL PESANAN</th>
                        <th style="width: 220px;">JATAH DAPAT (LOT)</th>
                        <th>TERPAKAI (Rp)</th>
                        <th class="text-end">SISA/REFUND (Rp)</th>
                        <th class="pe-4 text-end">AKSI</th>
                    </tr>
                </thead>
                <tbody id="allotmentTableBody"></tbody>
            </table>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-3 mt-2 border-top border-emerald-900 border-opacity-50">
            <div id="tblInfo" class="small text-white opacity-75"></div>
            <nav aria-label="Navigasi halaman penjatahan">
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
    const storeUrl = @json(route('ipos.allotment-bulk.store', $ipo));
    const csrfToken = @json(csrf_token());
    const finalPriceEl = document.getElementById('global_price');
    const tbody = document.getElementById('allotmentTableBody');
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

    function canSaveAllotmentRow(p) {
        return !p.has_allocation || Boolean(p.dirty);
    }

    function syncAllotmentSaveBtn(tr, p) {
        const btn = tr.querySelector('.btn-save-row');
        if (!btn) return;
        const allowed = canSaveAllotmentRow(p);
        btn.disabled = !allowed;
        if (!allowed) {
            btn.className = 'btn btn-sm btn-outline-secondary opacity-50 px-3 rounded-pill btn-save-row';
            btn.style.cssText = '';
            btn.title = 'Sudah tersimpan di Database (ubah LOT untuk simpan ulang)';
        } else if (p.dirty) {
            btn.className = 'btn btn-sm text-white fw-bold px-3 rounded-pill btn-save-row';
            btn.style.cssText = 'background:#d97706; border-color:#d97706;';
            btn.title = 'Simpan Baris Ini ke Database (Belum Tersimpan)';
        } else {
            btn.className = 'btn btn-sm btn-outline-success text-white px-3 rounded-pill btn-save-row';
            btn.style.cssText = '';
            btn.title = 'Simpan Baris Ini Saja (JSON)';
        }
        btn.innerHTML = '<i class="fa-solid fa-check"></i>';
    }

    function setAllotmentStatusBadge(tr, p) {
        const wrap = tr.querySelector('.row-badge-wrap');
        if (!wrap) return;
        let badge = wrap.querySelector('.row-status-badge');
        if (!p.dirty && !p.has_allocation) {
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
            p.platform.toLowerCase().includes(q)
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
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-white opacity-50">Data tidak ditemukan.</td></tr>';
        } else {
            const finalPrice = parseFloat(finalPriceEl.value) || 0;
            let html = '';
            for (let k = 0; k < pageItems.length; k++) {
                const p = pageItems[k];
                const i = p._idx;
                const rowNum = startIdx + k + 1;
                const used = (Number(p.lot_allocated) || 0) * 100 * finalPrice;
                const remaining = (Number(p.capital_allocated) || 0) - used;
                const remClass = remaining < 0 ? 'text-danger' : 'text-emerald-400';
                const allowed = canSaveAllotmentRow(p);
                const saveCls = !allowed
                    ? 'btn-outline-secondary opacity-50'
                    : (p.dirty ? 'text-white fw-bold' : 'btn-outline-success text-white');
                const saveStyle = (allowed && p.dirty) ? 'style="background:#d97706; border-color:#d97706;"' : '';
                const saveTitle = !allowed
                    ? 'Sudah tersimpan di Database (ubah LOT untuk simpan ulang)'
                    : (p.dirty ? 'Simpan Baris Ini ke Database (Belum Tersimpan)' : 'Simpan Baris Ini Saja (JSON)');
                const badgeHtml = p.dirty
                    ? '<span class="badge text-white row-status-badge" style="background: rgba(245, 158, 11, 0.25); border: 1px solid rgba(245, 158, 11, 0.5); font-size: 0.6rem;">BELUM DISIMPAN</span>'
                    : (p.has_allocation ? '<span class="badge text-white row-status-badge" style="background: rgba(16, 185, 129, 0.25); border: 1px solid rgba(16, 185, 129, 0.5); font-size: 0.6rem;">TERSIMPAN</span>' : '');

                html += `
                    <tr class="placement-row" data-idx="${i}">
                        <td class="ps-4 text-white opacity-50">${rowNum}</td>
                        <td class="py-3">
                            <div class="fw-bold text-white">${esc(p.owner_name)}</div>
                            <div class="d-flex align-items-center gap-1 flex-wrap mt-1 row-badge-wrap">
                                <span class="badge bg-black bg-opacity-40 text-emerald-500 border border-emerald-900 border-opacity-30 small fw-normal">${esc(p.platform)}</span>
                                ${badgeHtml}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-white small">Rp ${fmtId(p.capital_allocated)}</div>
                        </td>
                        <td>
                            <div class="input-group input-group-sm shadow-sm" style="max-width: 180px;">
                                <input type="number" class="form-control lot-input fw-bold bg-black bg-opacity-40 border-emerald-900 text-emerald-400 ticker-font" data-idx="${i}" value="${p.lot_allocated}" min="0" required>
                                <span class="input-group-text bg-emerald-900 bg-opacity-20 text-emerald-500 border-emerald-900">LOT</span>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-danger opacity-75 small used-label">Rp ${fmtId(used)}</div>
                        </td>
                        <td class="text-end">
                            <div class="fw-bold ticker-font small ${remClass} remaining-label">Rp ${fmtId(remaining)}</div>
                        </td>
                        <td class="pe-4 text-end">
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
        if (!e.target.classList.contains('lot-input')) return;
        const idx = Number(e.target.dataset.idx);
        const p = placements[idx];
        if (!p) return;

        const lot = Math.max(0, Math.floor(Number(e.target.value) || 0));
        p.lot_allocated = lot;
        p.dirty = true;
        const finalPrice = parseFloat(finalPriceEl.value) || 0;
        const used = lot * 100 * finalPrice;
        const remaining = (Number(p.capital_allocated) || 0) - used;

        const tr = e.target.closest('tr');
        tr.querySelector('.used-label').textContent = `Rp ${fmtId(used)}`;
        const remEl = tr.querySelector('.remaining-label');
        remEl.textContent = `Rp ${fmtId(remaining)}`;
        remEl.classList.toggle('text-danger', remaining < 0);
        remEl.classList.toggle('text-emerald-400', remaining >= 0);

        syncAllotmentSaveBtn(tr, p);
        setAllotmentStatusBadge(tr, p);
    });

    tbody.addEventListener('click', async e => {
        const btn = e.target.closest('.btn-save-row');
        if (!btn) return;
        const idx = Number(btn.dataset.idx);
        const p = placements[idx];
        if (!p) return;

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
                    final_price_ipo: parseFloat(finalPriceEl.value) || 0,
                    allocations: [{
                        placement_id: p.placement_id,
                        lot_allocated: Number(p.lot_allocated) || 0
                    }]
                })
            });
            const data = await res.json();
            if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menyimpan baris.');

            p.has_allocation = true;
            p.dirty = false;
            const tr = btn.closest('tr');
            syncAllotmentSaveBtn(tr, p);
            setAllotmentStatusBadge(tr, p);
            if (typeof Swal !== 'undefined') {
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: `${p.owner_name} tersimpan!`, showConfirmButton: false, timer: 1600, background: '#05160c', color: '#fff' });
            }
        } catch (err) {
            btn.disabled = false;
            btn.innerHTML = orig;
            if (typeof Swal !== 'undefined') {
                Swal.fire({ icon: 'error', title: 'Gagal!', text: err.message, background: '#05160c', color: '#fff' });
            }
        }
    });

    document.getElementById('btn-bulk-apply-lot').addEventListener('click', () => {
        const bulkVal = document.getElementById('bulk_lot_mini').value;
        if (bulkVal === '') return;
        const bulkLot = Math.max(0, Math.floor(Number(bulkVal) || 0));
        let appliedCount = 0;
        let skippedCount = 0;

        for (let i = 0; i < placements.length; i++) {
            if ((Number(placements[i].lot_allocated) || 0) === 0) {
                placements[i].lot_allocated = bulkLot;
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
                title: 'Tangan Robot Bekerja!',
                text: `Jatah ${bulkLot} LOT berhasil diterapkan ke ${appliedCount} akun. ${skippedCount} akun dilewati karena sudah terisi.`,
                timer: 2000,
                showConfirmButton: false,
                background: '#198754',
                color: '#fff',
                iconColor: '#fff',
            });
        }
    });

    document.getElementById('btnSaveAllotmentJson').addEventListener('click', async function() {
        const rowsToSend = placements.filter(p => p.dirty || !p.has_allocation);
        if (rowsToSend.length === 0) {
            Swal.fire({
                icon: 'info',
                title: 'Sudah Tersimpan Semua',
                text: 'Seluruh hasil penjatahan sudah tersimpan di database.',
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
            final_price_ipo: parseFloat(finalPriceEl.value) || 0,
            allocations: rowsToSend.map(p => ({
                placement_id: p.placement_id,
                lot_allocated: Number(p.lot_allocated) || 0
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
            if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menyimpan penjatahan.');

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
