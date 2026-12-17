@extends('layouts.app')

@section('title', 'Manajemen Akun Mitra')

@section('content')
<style>
    .editable-cell {
        cursor: pointer;
        position: relative;
        padding-right: 20px !important;
        transition: background 0.2s;
        min-width: 100px;
    }
    .editable-cell:hover {
        background: rgba(16, 185, 129, 0.1) !important;
    }
    .editable-cell::after {
        content: '\f304';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.7rem;
        color: #10b981;
        opacity: 0;
        transition: opacity 0.2s;
    }
    .editable-cell:hover::after {
        opacity: 1;
    }
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    #mitraTable {
        table-layout: fixed;
        width: 100%;
    }
    #mitraTable th, #mitraTable td {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    #mitraTable th.sortable {
        cursor: pointer;
        user-select: none;
    }
    #mitraTable th.sortable:hover {
        color: #34d399 !important;
    }
    #mitraTable th:nth-child(1), #mitraTable td:nth-child(1) { width: 100px; }
    #mitraTable th:nth-child(2), #mitraTable td:nth-child(2) { width: 190px; }
    #mitraTable th:nth-child(3), #mitraTable td:nth-child(3) { width: 150px; }
    #mitraTable th:nth-child(4), #mitraTable td:nth-child(4) { width: 120px; }
    #mitraTable th:nth-child(5), #mitraTable td:nth-child(5) { width: 85px; }
    #mitraTable th:nth-child(6), #mitraTable td:nth-child(6) { width: 100px; }
    #mitraTable th:nth-child(7), #mitraTable td:nth-child(7) { width: 150px; }
    #mitraTable th:nth-child(8), #mitraTable td:nth-child(8) { width: 150px; }
    #mitraTable th:nth-child(9), #mitraTable td:nth-child(9) { width: 135px; }
    #mitraTable th:nth-child(10), #mitraTable td:nth-child(10) { width: 115px; }

    @media (max-width: 1200px) {
        #mitraTable { table-layout: auto; }
        #mitraTable th, #mitraTable td { white-space: nowrap; }
    }
    .btn-status-filter {
        background: transparent;
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
        transition: all 0.2s ease;
    }
    .btn-status-filter:hover {
        background: rgba(16, 185, 129, 0.1);
        color: #34d399;
        border-color: rgba(52, 211, 153, 0.5);
    }
    .btn-status-filter.active {
        background: #10b981 !important;
        color: #05160c !important;
        border-color: #10b981 !important;
        font-weight: bold;
    }
</style>

<div class="card stat-node border-0 shadow-lg">
    <div class="card-header bg-black bg-opacity-20 pt-4 pb-3 border-bottom border-emerald-900 mb-3 px-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
            <h5 class="fw-bold mb-0 text-white text-center text-md-start"><i class="fa-solid fa-id-card me-2 text-emerald-500"></i>DAFTAR AKUN MITRA</h5>

            <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-md-auto">
                <a href="{{ route('mitra-accounts.export') }}" class="btn btn-outline-primary-custom border-white border-opacity-50 px-3 rounded-pill w-100 w-sm-auto text-center mb-0">
                    <i class="fa-solid fa-file-excel me-1"></i> EKSPORT EXCEL
                </a>
                <button type="button" class="btn btn-outline-primary-custom border-white border-opacity-50 px-3 rounded-pill w-100 w-sm-auto text-center mb-0" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="fa-solid fa-file-import me-1"></i> IMPORT CSV
                </button>
                <a href="{{ route('mitra-accounts.create') }}" class="btn btn-primary-custom px-3 rounded-pill w-100 w-sm-auto text-center mb-0 fw-bold">
                    <i class="fa-solid fa-plus me-1"></i> TAMBAH AKUN
                </a>
            </div>
        </div>

        <!-- Status Filter Tabs -->
        <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2">
            <button type="button" class="btn btn-sm px-3 rounded-pill btn-status-filter {{ $status === 'semua' ? 'active' : '' }} flex-grow-1 flex-md-grow-0" data-status="semua">
                <i class="fa-solid fa-list me-1"></i> SEMUA (<span id="cntSemua">{{ $counts['semua'] }}</span>)
            </button>
            <button type="button" class="btn btn-sm px-3 rounded-pill btn-status-filter {{ $status === 'aktif' ? 'active' : '' }} flex-grow-1 flex-md-grow-0" data-status="aktif">
                <i class="fa-solid fa-circle-check me-1"></i> AKTIF (<span id="cntAktif">{{ $counts['aktif'] }}</span>)
            </button>
            <button type="button" class="btn btn-sm px-3 rounded-pill btn-status-filter {{ $status === 'nonaktif' ? 'active' : '' }} flex-grow-1 flex-md-grow-0" data-status="nonaktif">
                <i class="fa-solid fa-circle-xmark me-1"></i> NONAKTIF (<span id="cntNonaktif">{{ $counts['nonaktif'] }}</span>)
            </button>
        </div>
    </div>

    <div class="card-body pt-0">
        <!-- Lightweight JSON Controls -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3 mt-1">
            <div class="d-flex align-items-center gap-2 small text-white opacity-75">
                <span>Tampilkan</span>
                <select id="mitraPageSize" class="form-select form-select-sm bg-black border-emerald-900 text-white" style="width: auto;">
                    <option value="10">10</option>
                    <option value="20" selected>20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="0">Semua</option>
                </select>
                <span>data</span>
            </div>
            <div class="d-flex align-items-center gap-2 small text-white opacity-75">
                <span>Cari:</span>
                <input type="text" id="mitraSearch" class="form-control form-control-sm bg-black border-emerald-900 text-white" placeholder="Owner / username / platform / HP..." style="width: 240px;">
            </div>
        </div>

        <div class="mb-3 table-responsive w-100 border-0">
            <table class="table align-middle" id="mitraTable" style="width: 100%; min-width: 1050px;">
                <thead>
                    <tr>
                        <th class="sortable" data-sort="platform">PLATFORM</th>
                        <th class="sortable" data-sort="owner_name">OWNER</th>
                        <th class="sortable" data-sort="username">USERNAME</th>
                        <th class="sortable" data-sort="password">PASSWORD</th>
                        <th class="sortable" data-sort="pin">PIN</th>
                        <th class="sortable" data-sort="bank_rdn">BANK RDN</th>
                        <th class="sortable" data-sort="rdn_account">NO. REKENING</th>
                        <th class="sortable" data-sort="device">DEVICE</th>
                        <th>NO. HP</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody id="mitraTableBody"></tbody>
            </table>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 pt-3 border-top border-emerald-900 border-opacity-50">
            <div id="mitraInfo" class="small text-white opacity-75"></div>
            <nav aria-label="Navigasi halaman daftar akun">
                <ul id="mitraPagination" class="pagination pagination-sm mb-0"></ul>
            </nav>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered mx-3 mx-sm-auto">
        <div class="modal-content stat-node border-0 shadow-lg rounded-4 w-100" style="background: #05160c !important;">
            <form action="{{ route('mitra-accounts.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom border-emerald-900 pb-3 p-4">
                    <h5 class="modal-title fw-bold text-white"><i class="fa-solid fa-file-csv me-2 text-emerald-500"></i>IMPORT AKUN VIA CSV / EXCEL</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    @if(Auth::user()->role === 'developer')
                    <div class="mb-3">
                        <label class="form-label text-emerald-500 small fw-bold">PERUSAHAAN (TENANT) TUJUAN</label>
                        <select name="tenant_id" class="form-select bg-black text-white border-emerald-900">
                            <option value="">-- Tanpa Perusahaan (Developer/Independen) --</option>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="mb-2">
                        <label class="form-label text-emerald-500 small fw-bold">FILE CSV / EXCEL</label>
                        <input type="file" name="file" class="form-control bg-black bg-opacity-20 text-white border-emerald-900" accept=".csv,.xlsx,.xls" required>
                    </div>
                    <small class="text-white-50 mt-2 d-block">Format kolom yang didukung: <strong>ID, PLATFORM, Nama Pemilik, Username, password, PIN, BANK RDN, Rekening RDN, Status, Device, HANDLER</strong></small>
                </div>
                <div class="modal-footer border-top border-emerald-900 pt-4 p-4 d-flex flex-column flex-sm-row justify-content-between gap-3">
                    <a href="{{ route('mitra-accounts.template') }}" class="btn btn-outline-info px-4 rounded-pill w-100 w-sm-auto text-center order-3 order-sm-1">
                        <i class="fa-solid fa-download me-1"></i> DOWNLOAD TEMPLATE EXCEL
                    </a>
                    <div class="d-flex flex-column-reverse flex-sm-row gap-2 w-100 w-sm-auto order-1 order-sm-2">
                        <button type="button" class="btn btn-outline-secondary px-4 rounded-pill w-100 w-sm-auto mb-0" data-bs-dismiss="modal">BATAL</button>
                        <button type="submit" class="btn btn-primary-custom border-white border-opacity-50 px-4 rounded-pill w-100 w-sm-auto fw-bold">MULAI IMPORT</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const accountsData = @json($accountsJson);
    const isInvestor = @json($isInvestor);
    const csrfToken = @json(csrf_token());

    let currentStatus = @json($status ?: 'semua');
    let pageSize = 20;
    let currentPage = 1;
    let searchQuery = '';
    let sortField = 'owner_name';
    let sortDir = 'asc';

    const tbody = document.getElementById('mitraTableBody');
    const pageSizeEl = document.getElementById('mitraPageSize');
    const searchEl = document.getElementById('mitraSearch');
    const infoEl = document.getElementById('mitraInfo');
    const paginationEl = document.getElementById('mitraPagination');

    function esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function updateStatusCounts() {
        let aktif = 0;
        let nonaktif = 0;
        for (let i = 0; i < accountsData.length; i++) {
            if (accountsData[i].status === 'aktif') aktif++;
            else nonaktif++;
        }
        document.getElementById('cntSemua').textContent = accountsData.length;
        document.getElementById('cntAktif').textContent = aktif;
        document.getElementById('cntNonaktif').textContent = nonaktif;
    }

    function getFilteredAndSorted() {
        let list = accountsData;
        if (currentStatus === 'aktif' || currentStatus === 'nonaktif') {
            list = list.filter(a => a.status === currentStatus);
        }
        if (searchQuery) {
            const q = searchQuery.toLowerCase();
            list = list.filter(a =>
                a.owner_name.toLowerCase().includes(q) ||
                a.username.toLowerCase().includes(q) ||
                a.platform.toLowerCase().includes(q) ||
                a.bank_rdn.toLowerCase().includes(q) ||
                a.rdn_account.toLowerCase().includes(q) ||
                a.device.toLowerCase().includes(q) ||
                a.phone.toLowerCase().includes(q)
            );
        }
        const sorted = list.slice().sort((a, b) => {
            const va = String(a[sortField] ?? '').toLowerCase();
            const vb = String(b[sortField] ?? '').toLowerCase();
            if (va < vb) return sortDir === 'asc' ? -1 : 1;
            if (va > vb) return sortDir === 'asc' ? 1 : -1;
            return 0;
        });
        return sorted;
    }

    function formatWaNumber(phone) {
        return String(phone || '').replace(/\D/g, '').replace(/^0+/, '');
    }

    function renderTable() {
        const filtered = getFilteredAndSorted();
        const total = filtered.length;
        const size = pageSize === 0 ? Math.max(1, total) : pageSize;
        const totalPages = Math.max(1, Math.ceil(total / size));
        if (currentPage > totalPages) currentPage = totalPages;

        const startIdx = (currentPage - 1) * size;
        const pageItems = filtered.slice(startIdx, startIdx + size);

        if (total === 0) {
            tbody.innerHTML = '<tr><td colspan="10" class="text-center py-5 text-white opacity-50">Tidak ada data akun mitra.</td></tr>';
        } else {
            const editableCls = isInvestor ? '' : 'editable-cell';
            let html = '';

            for (let i = 0; i < pageItems.length; i++) {
                const a = pageItems[i];
                const pendingBadge = a.status === 'nonaktif'
                    ? '<span class="badge text-white mt-1" style="background: rgba(245, 158, 11, 0.25); border: 1px solid rgba(245, 158, 11, 0.5); font-size: 0.65rem;"><i class="fa-solid fa-clock me-1"></i>MENUNGGU APPROVAL</span>'
                    : '';

                const cleanWa = formatWaNumber(a.phone);
                const waLink = a.phone && cleanWa
                    ? `<a href="https://wa.me/62${cleanWa}" target="_blank" class="text-emerald-400 text-decoration-none ms-2" title="Chat WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>`
                    : '';

                let actionHtml = '<span class="text-muted small"><i class="fa-solid fa-lock"></i> Read Only</span>';
                if (!isInvestor) {
                    const approveBtn = a.status === 'nonaktif'
                        ? `<button type="button" class="btn btn-sm btn-success px-2 py-1 rounded-pill btn-approve-mitra" data-id="${a.id}" style="font-size: 0.72rem;" title="Approve & Aktifkan Mitra"><i class="fa-solid fa-check me-1"></i>Approve</button>`
                        : '';
                    actionHtml = `
                        <div class="d-flex align-items-center gap-1">
                            ${approveBtn}
                            <a href="${esc(a.edit_url)}" class="btn btn-sm text-white border-0 rounded-circle" title="Edit">
                                <i class="fa-solid fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle btn-delete-mitra" data-id="${a.id}" data-url="${esc(a.destroy_url)}" data-name="${esc(a.owner_name)}" title="Hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>`;
                }

                html += `
                    <tr data-id="${a.id}">
                        <td><span class="badge bg-black bg-opacity-40 text-emerald-500 border border-emerald-900 border-opacity-30 small fw-normal">${esc(a.platform)}</span></td>
                        <td>
                            <a href="${esc(a.show_url)}" class="text-white text-decoration-none fw-bold hover-emerald d-block">${esc(a.owner_name)}</a>
                            ${pendingBadge}
                        </td>
                        <td><span class="ticker-font text-white opacity-75 ${editableCls}" data-id="${a.id}" data-field="username">${esc(a.username || '-')}</span></td>
                        <td><span class="ticker-font ${editableCls}" data-id="${a.id}" data-field="password">${esc(a.password || '-')}</span></td>
                        <td><span class="ticker-font ${editableCls}" data-id="${a.id}" data-field="pin">${esc(a.pin || '-')}</span></td>
                        <td><div class="fw-bold ${editableCls}" data-id="${a.id}" data-field="bank_rdn">${esc(a.bank_rdn || '-')}</div></td>
                        <td><span class="ticker-font ${editableCls}" data-id="${a.id}" data-field="rdn_account">${esc(a.rdn_account || '-')}</span></td>
                        <td><span class="${editableCls}" data-id="${a.id}" data-field="device">${esc(a.device || '-')}</span></td>
                        <td>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="ticker-font ${editableCls}" data-id="${a.id}" data-field="phone">${esc(a.phone || '-')}</span>
                                ${waLink}
                            </div>
                        </td>
                        <td>${actionHtml}</td>
                    </tr>`;
            }
            tbody.innerHTML = html;
        }

        infoEl.textContent = total === 0
            ? 'Tidak ada data'
            : `Menampilkan ${startIdx + 1}-${Math.min(startIdx + size, total)} dari ${total} akun`;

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

    // Status filter tabs (instant in-memory)
    document.querySelectorAll('.btn-status-filter').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.btn-status-filter').forEach(x => x.classList.remove('active'));
            btn.classList.add('active');
            currentStatus = btn.dataset.status || 'semua';
            currentPage = 1;
            renderTable();
        });
    });

    // Sortable columns (instant in-memory)
    document.querySelectorAll('#mitraTable th.sortable').forEach(th => {
        th.addEventListener('click', () => {
            const field = th.dataset.sort;
            if (sortField === field) {
                sortDir = sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                sortField = field;
                sortDir = 'asc';
            }
            currentPage = 1;
            renderTable();
        });
    });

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

    // Inline Double-Click Edit (JSON PATCH)
    tbody.addEventListener('dblclick', e => {
        const cell = e.target.closest('.editable-cell');
        if (!cell || cell.querySelector('input')) return;

        const id = Number(cell.dataset.id);
        const field = cell.dataset.field;
        const acc = accountsData.find(x => x.id === id);
        const currentText = acc ? String(acc[field] ?? '') : (cell.textContent.trim() === '-' ? '' : cell.textContent.trim());

        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control form-control-sm bg-black bg-opacity-50 text-white border-emerald-500';
        input.value = currentText;

        cell.innerHTML = '';
        cell.appendChild(input);
        input.focus();

        let committed = false;
        async function commitEdit() {
            if (committed) return;
            committed = true;
            const newValue = input.value.trim();

            if (newValue === currentText) {
                cell.textContent = currentText || '-';
                return;
            }

            cell.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-emerald-500"></i>';

            try {
                const res = await fetch(`/mitra-accounts/${id}/update-field`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ field, value: newValue })
                });
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal memperbarui data');

                if (acc) acc[field] = newValue;
                cell.textContent = newValue || '-';

                if (field === 'phone') {
                    const wrap = cell.closest('div');
                    let waLink = wrap.querySelector('a[title="Chat WhatsApp"]');
                    const cleanWa = formatWaNumber(newValue);
                    if (newValue && cleanWa) {
                        if (!waLink) {
                            waLink = document.createElement('a');
                            waLink.target = '_blank';
                            waLink.className = 'text-emerald-400 text-decoration-none ms-2';
                            waLink.title = 'Chat WhatsApp';
                            waLink.innerHTML = '<i class="fa-brands fa-whatsapp"></i>';
                            wrap.appendChild(waLink);
                        }
                        waLink.href = 'https://wa.me/62' + cleanWa;
                    } else if (waLink) {
                        waLink.remove();
                    }
                }

                Swal.fire({
                    toast: true, position: 'top-end', icon: 'success', title: 'Data diperbarui',
                    showConfirmButton: false, timer: 1500, background: '#05160c', color: '#ffffff'
                });
            } catch (err) {
                cell.textContent = currentText || '-';
                Swal.fire({
                    icon: 'error', title: 'Gagal memperbarui data', text: err.message,
                    background: '#05160c', color: '#ffffff'
                });
            }
        }

        input.addEventListener('blur', commitEdit);
        input.addEventListener('keydown', ev => {
            if (ev.key === 'Enter') {
                ev.preventDefault();
                input.blur();
            } else if (ev.key === 'Escape') {
                committed = true;
                cell.textContent = currentText || '-';
            }
        });
    });

    // Approve & Delete via JSON fetch
    tbody.addEventListener('click', async e => {
        const approveBtn = e.target.closest('.btn-approve-mitra');
        if (approveBtn) {
            const id = Number(approveBtn.dataset.id);
            const result = await Swal.fire({
                title: 'Approve Mitra Ini?',
                text: 'Akun ini akan diaktifkan dan masuk ke daftar mitra aktif.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Approve & Aktifkan',
                cancelButtonText: 'Batal',
                background: '#05160c',
                color: '#ffffff'
            });
            if (!result.isConfirmed) return;

            try {
                const res = await fetch(`/mitra-accounts/${id}/approve`, {
                    method: 'PATCH',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal approve mitra.');

                const acc = accountsData.find(x => x.id === id);
                if (acc) acc.status = 'aktif';
                updateStatusCounts();
                renderTable();

                Swal.fire({
                    icon: 'success', title: 'Berhasil!', text: data.message,
                    background: '#05160c', color: '#ffffff', timer: 1600, showConfirmButton: false
                });
            } catch (err) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: err.message, background: '#05160c', color: '#ffffff' });
            }
            return;
        }

        const delBtn = e.target.closest('.btn-delete-mitra');
        if (delBtn) {
            const id = Number(delBtn.dataset.id);
            const url = delBtn.dataset.url;
            const name = delBtn.dataset.name;

            const result = await Swal.fire({
                title: 'Hapus Akun Mitra?',
                html: `Yakin ingin menghapus akun <b>${esc(name)}</b>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#3f3f46',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#05160c',
                color: '#ffffff'
            });
            if (!result.isConfirmed) return;

            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menghapus akun.');

                const idx = accountsData.findIndex(x => x.id === id);
                if (idx !== -1) accountsData.splice(idx, 1);
                updateStatusCounts();
                renderTable();

                Swal.fire({
                    toast: true, position: 'top-end', icon: 'success', title: data.message || 'Akun dihapus',
                    showConfirmButton: false, timer: 1600, background: '#05160c', color: '#ffffff'
                });
            } catch (err) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: err.message, background: '#05160c', color: '#ffffff' });
            }
        }
    });

    renderTable();
});
</script>
@endsection
@endsection
