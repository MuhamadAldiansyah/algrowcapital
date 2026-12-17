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
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const placements = @json($placementsJson);
    const storeUrl = @json(route('ipo-sales.store', $ipo));
    const csrfToken = @json(csrf_token());
    const tbody = document.getElementById('saleTableBody');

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

    function renderRows() {
        let html = '';
        for (let i = 0; i < placements.length; i++) {
            const p = placements[i];
            const { totalReturn, netProfit } = calcMetrics(p);
            const profitCls = netProfit < 0 ? 'text-danger' : (netProfit > 0 ? 'text-success-custom' : '');
            const investorsHtml = (p.investors || []).map(name => `
                <div class="small mb-1">
                    <i class="fa-solid fa-user-tag me-1 text-success opacity-75"></i>
                    <span class="text-white-50 fw-bold">${esc(name)}</span>
                </div>
            `).join('');

            html += `
                <tr class="sale-row" data-idx="${i}">
                    <td class="ps-3 text-white-50 fw-bold">${i + 1}</td>
                    <td>
                        <div class="fw-bold text-white">${esc(p.owner_name)}</div>
                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 small fw-normal">${esc(p.platform)}</span>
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
                        <button type="button" class="btn btn-sm ${p.sell_price !== '' && Number(p.sell_price) >= 0 ? 'btn-outline-success' : 'btn-outline-secondary opacity-50'} px-3 rounded-pill btn-save-row" data-idx="${i}" title="${p.sell_price !== '' ? 'Simpan Baris Ini Saja (JSON)' : 'Isi harga jual dulu untuk menyimpan'}" ${p.sell_price === '' ? 'disabled' : ''}>
                            <i class="fa-solid fa-check"></i>
                        </button>
                    </td>
                </tr>`;
        }
        tbody.innerHTML = html;
    }

    tbody.addEventListener('input', e => {
        if (!e.target.classList.contains('sell-input')) return;
        const idx = Number(e.target.dataset.idx);
        const p = placements[idx];
        if (!p) return;

        p.sell_price = e.target.value === '' ? '' : Math.max(0, Number(e.target.value) || 0);
        const { totalReturn, netProfit } = calcMetrics(p);
        const tr = e.target.closest('tr');
        tr.querySelector('.return-label').textContent = `Rp ${fmtId(totalReturn)}`;
        const profitEl = tr.querySelector('.profit-label');
        profitEl.textContent = `Rp ${fmtId(netProfit)}`;
        profitEl.classList.toggle('text-danger', netProfit < 0);
        profitEl.classList.toggle('text-success-custom', netProfit > 0);
        const saveBtn = tr.querySelector('.btn-save-row');
        if (saveBtn) {
            const ok = p.sell_price !== '' && Number(p.sell_price) >= 0;
            saveBtn.disabled = !ok;
            saveBtn.className = `btn btn-sm ${ok ? 'btn-outline-success' : 'btn-outline-secondary opacity-50'} px-3 rounded-pill btn-save-row`;
            saveBtn.title = ok ? 'Simpan Baris Ini Saja (JSON)' : 'Isi harga jual dulu untuk menyimpan';
        }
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

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-check"></i>';
            btn.className = 'btn btn-sm btn-outline-secondary opacity-50 px-3 rounded-pill btn-save-row';
            btn.title = 'Sudah tersimpan (ubah harga jual untuk simpan ulang)';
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

        const btn = this;
        const origHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> MENYIMPAN JSON...';

        const payload = {
            allocations: placements.map(p => ({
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
