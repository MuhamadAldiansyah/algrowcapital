@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&display=swap');

    .profile-stage {
        --bg3d: #04170f;
        --panel3d: #0a2a1c;
        --line3d: #17503a;
        --text3d: #e9f5ef;
        --mute3d: #88ab9b;
        --acc3d: #2fd3a0;
        position: relative;
        min-height: calc(100vh - 140px);
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 20px 12px 40px;
        overflow: hidden;
        border-radius: 20px;
    }

    #bgOrbit {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }

    .mono3d {
        font-family: 'JetBrains Mono', ui-monospace, monospace;
    }

    .scene3d {
        position: relative;
        z-index: 1;
        perspective: 1600px;
        width: 100%;
        max-width: 560px;
        margin: 0 auto;
        animation: cardEnter 0.9s cubic-bezier(0.2, 0.8, 0.2, 1) both;
    }

    .card3d {
        position: relative;
        aspect-ratio: 1.586;
        transform-style: preserve-3d;
        transition: transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        transform: rotateX(var(--rx, 0deg)) rotateY(calc(var(--ry, 0deg) + var(--flip, 0deg)));
    }

    @keyframes cardEnter {
        from {
            opacity: 0;
            transform: translateZ(-360px) rotateX(35deg);
        }
    }

    .face3d {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        background: radial-gradient(circle at 85% 110%, rgba(47, 211, 160, 0.18), transparent 55%), linear-gradient(150deg, var(--panel3d), var(--bg3d));
        border: 1px solid var(--line3d);
        border-radius: 20px;
        box-shadow: 0 40px 80px -30px rgba(0, 0, 0, 0.65), 0 0 40px -20px rgba(47, 211, 160, 0.4);
        overflow: hidden;
    }

    .face3d.back3d {
        transform: rotateY(180deg);
    }

    .face3d::after {
        content: "A";
        position: absolute;
        right: -10px;
        bottom: -40px;
        font-size: 11rem;
        font-weight: 800;
        color: var(--acc3d);
        opacity: 0.05;
        pointer-events: none;
        line-height: 1;
    }

    .head3d {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 22px;
        border-bottom: 2px solid var(--acc3d);
        background: linear-gradient(90deg, rgba(47, 211, 160, 0.18), transparent);
        font-weight: 800;
        letter-spacing: 0.02em;
        color: var(--text3d);
    }

    .btn3d {
        background: none;
        border: 1px solid var(--acc3d);
        color: var(--acc3d);
        border-radius: 8px;
        padding: 6px 12px;
        font: inherit;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn3d:hover {
        background: rgba(47, 211, 160, 0.14);
    }

    .ktp3d {
        display: grid;
        grid-template-columns: 1fr 110px;
        gap: 18px;
        align-items: center;
        padding: 16px 22px;
        flex: 1;
    }

    .av3d {
        width: 110px;
        height: 136px;
        flex: none;
        border-radius: 12px;
        border: 2px solid var(--line3d);
        background: linear-gradient(135deg, #5fe8bb, #14b98a);
        display: grid;
        place-items: center;
        font-size: 2.4rem;
        font-weight: 800;
        color: #02261b;
        box-shadow: 0 18px 30px -10px rgba(47, 211, 160, 0.6);
        animation: avBob 4s ease-in-out infinite;
    }

    @keyframes avBob {
        50% {
            transform: translateY(-6px) rotateY(12deg);
        }
    }

    .rows3d {
        padding: 14px 22px;
    }

    .ktp3d .rows3d {
        padding: 0;
    }

    .row3d {
        display: grid;
        grid-template-columns: 175px 12px 1fr;
        padding: 7px 0;
        font-size: 0.94rem;
        font-weight: 600;
        color: var(--text3d);
        align-items: center;
    }

    .row3d span:first-child {
        color: var(--mute3d);
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .chip3d {
        width: 36px;
        height: 25px;
        border-radius: 6px;
        background: linear-gradient(135deg, #e6c878, #a8812e);
    }

    .hint3d {
        color: var(--mute3d);
        font-size: 0.82rem;
        text-align: center;
        margin-top: 18px;
        position: relative;
        z-index: 1;
    }

    .eye3d {
        background: none;
        border: 0;
        color: var(--acc3d);
        font: inherit;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
        margin-left: 8px;
        padding: 0;
    }

    .eye3d:hover {
        text-decoration: underline;
    }

    .edit-panel3d {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 680px;
        margin: 0 auto;
        background: linear-gradient(155deg, rgba(10, 42, 28, 0.92), rgba(4, 23, 15, 0.96));
        border: 1px solid var(--line3d);
        border-radius: 20px;
        box-shadow: 0 30px 70px -25px rgba(0, 0, 0, 0.65);
        backdrop-filter: blur(12px);
        overflow: hidden;
    }

    @media (max-width: 768px) {
        .profile-stage {
            min-height: auto;
            padding: 12px 4px 28px;
        }
        .card3d {
            aspect-ratio: auto;
            min-height: 245px;
        }
        .face3d {
            position: relative;
            min-height: 245px;
        }
        .face3d.back3d {
            position: absolute;
            inset: 0;
        }
        .row3d {
            grid-template-columns: 112px 10px 1fr;
            font-size: 0.8rem;
            padding: 5px 0;
        }
        .row3d span:first-child {
            font-size: 0.64rem;
        }
        .ktp3d {
            grid-template-columns: 1fr 74px;
            gap: 10px;
            padding: 12px 14px;
        }
        .av3d {
            width: 74px;
            height: 92px;
            font-size: 1.65rem;
        }
        .head3d {
            padding: 10px 14px;
            font-size: 0.88rem;
        }
        .rows3d {
            padding: 10px 14px;
        }
        .btn3d {
            font-size: 0.74rem;
            padding: 5px 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .scene3d, .av3d { animation: none; }
        .card3d { transition: none; }
    }
</style>

<div class="profile-stage" id="profileStage">
    <canvas id="bgOrbit" aria-hidden="true"></canvas>

    <!-- VIEW MODE: 3D FLIP IDENTITY CARD -->
    <div id="profile-view" class="{{ $errors->any() ? 'd-none' : '' }}">
        <div class="scene3d">
            <div class="card3d" id="card3d">
                <!-- FRONT FACE -->
                <div class="face3d">
                    <div class="head3d">
                        <span>Profil Saya</span>
                        <button class="btn3d" type="button" onclick="toggleEditMode()">Perubahan Data</button>
                    </div>
                    <div class="ktp3d">
                        <div class="rows3d">
                            <div class="row3d">
                                <span>NAMA LENGKAP</span>
                                <span>:</span>
                                <span>{{ $user->name }}</span>
                            </div>
                            <div class="row3d">
                                <span>USERNAME</span>
                                <span>:</span>
                                <span class="mono3d">{{ $user->username }}</span>
                            </div>
                        </div>
                        <div class="av3d" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                    </div>
                </div>

                <!-- BACK FACE -->
                <div class="face3d back3d">
                    <div class="head3d">
                        <span>Informasi Sekuritas &amp; Bank</span>
                        <span class="chip3d" aria-hidden="true"></span>
                    </div>
                    <div class="rows3d">
                        <div class="row3d">
                            <span>SEKURITAS / PLATFORM</span>
                            <span>:</span>
                            <span>{{ $user->sekuritas ? strtoupper($user->sekuritas) : '—' }}</span>
                        </div>
                        <div class="row3d">
                            <span>PASSWORD SEKURITAS</span>
                            <span>:</span>
                            <span>
                                @if($user->password_sekuritas)
                                    <span class="mono3d sec-val" data-v="{{ $user->password_sekuritas }}">••••••</span>
                                    <button class="eye3d" type="button">Lihat</button>
                                @else
                                    <span class="mono3d">—</span>
                                @endif
                            </span>
                        </div>
                        <div class="row3d">
                            <span>PIN SEKURITAS</span>
                            <span>:</span>
                            <span>
                                @if($user->pin_sekuritas)
                                    <span class="mono3d sec-val" data-v="{{ $user->pin_sekuritas }}">••••</span>
                                    <button class="eye3d" type="button">Lihat</button>
                                @else
                                    <span class="mono3d">—</span>
                                @endif
                            </span>
                        </div>
                        <div class="row3d">
                            <span>REKENING BANK</span>
                            <span>:</span>
                            <span class="mono3d">BANK: {{ $user->bank ?? '—' }}<br>NO. REK: {{ $user->no_rek ?? '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <p class="hint3d">
                <button class="btn3d" type="button" id="flipCardBtn">Balik kartu: lihat Sekuritas &amp; Bank</button>
            </p>
        </div>
    </div>

    <!-- EDIT MODE -->
    <div id="profile-edit" class="edit-panel3d {{ $errors->any() ? '' : 'd-none' }}">
        <div class="head3d">
            <span><i class="fa-solid fa-pen-to-square me-2"></i>Perubahan Data Profil</span>
            <button type="button" class="btn3d" onclick="toggleEditMode()">Kembali ke Kartu</button>
        </div>
        <div class="p-4">
            <form action="{{ route('my-profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold">NAMA LENGKAP</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold">USERNAME</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                    </div>

                    <div class="col-12 mt-3">
                        <h6 class="text-emerald-400 border-bottom border-emerald-900 pb-2 mb-1 small fw-bold text-uppercase">Informasi Sekuritas &amp; Bank</h6>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label text-white small fw-bold">SEKURITAS YANG DIPAKAI (PLATFORM)</label>
                        <input type="text" name="sekuritas" class="form-control" value="{{ old('sekuritas', $user->sekuritas) }}" placeholder="Contoh: Stockbit, Ajaib">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold">PASSWORD SEKURITAS</label>
                        <input type="text" name="password_sekuritas" class="form-control" value="{{ old('password_sekuritas', $user->password_sekuritas) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold">PIN SEKURITAS</label>
                        <input type="text" name="pin_sekuritas" class="form-control" value="{{ old('pin_sekuritas', $user->pin_sekuritas) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold">NAMA BANK</label>
                        <input type="text" name="bank" class="form-control" value="{{ old('bank', $user->bank) }}" placeholder="Contoh: BCA, Jago, Mandiri">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white small fw-bold">NOMOR REKENING</label>
                        <input type="text" name="no_rek" class="form-control" value="{{ old('no_rek', $user->no_rek) }}">
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top border-emerald-900 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="toggleEditMode()">Batal</button>
                    <button type="submit" class="btn btn-primary-custom rounded-pill px-4">
                        <i class="fa-solid fa-save me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
    function toggleEditMode() {
        const viewDiv = document.getElementById('profile-view');
        const editDiv = document.getElementById('profile-edit');
        if (editDiv.classList.contains('d-none')) {
            editDiv.classList.remove('d-none');
            viewDiv.classList.add('d-none');
        } else {
            editDiv.classList.add('d-none');
            viewDiv.classList.remove('d-none');
        }
    }

    (function() {
        const card = document.getElementById('card3d');
        const flipBtn = document.getElementById('flipCardBtn');
        const stage = document.getElementById('profileStage');
        const red = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let isBack = false;

        if (flipBtn && card) {
            flipBtn.addEventListener('click', () => {
                isBack = !isBack;
                card.style.setProperty('--flip', isBack ? '180deg' : '0deg');
                flipBtn.textContent = isBack
                    ? 'Balik kartu: lihat Data Diri'
                    : 'Balik kartu: lihat Sekuritas & Bank';
            });
        }

        document.querySelectorAll('.eye3d').forEach(btn => {
            btn.addEventListener('click', () => {
                const span = btn.previousElementSibling;
                const show = btn.textContent === 'Lihat';
                span.dataset.masked = span.dataset.masked || span.textContent;
                span.textContent = show ? span.dataset.v : span.dataset.masked;
                btn.textContent = show ? 'Tutup' : 'Lihat';
            });
        });

        if (stage && card && !red) {
            stage.addEventListener('pointermove', e => {
                if (window.innerWidth <= 768) return;
                const b = stage.getBoundingClientRect();
                const x = (e.clientX - b.left) / b.width - 0.5;
                const y = (e.clientY - b.top) / b.height - 0.5;
                card.style.setProperty('--ry', (x * 8) + 'deg');
                card.style.setProperty('--rx', (-y * 6) + 'deg');
            });
            stage.addEventListener('pointerleave', () => {
                card.style.setProperty('--ry', '0deg');
                card.style.setProperty('--rx', '0deg');
            });
        }

        // 3D Orbit Rings Background
        const cv = document.getElementById('bgOrbit');
        if (!cv || typeof THREE === 'undefined') return;
        const r = new THREE.WebGLRenderer({ canvas: cv, antialias: true, alpha: true });
        r.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        const sc = new THREE.Scene();
        const cam = new THREE.PerspectiveCamera(45, 1, 0.1, 100);
        cam.position.z = 14;
        const acc = new THREE.Color(0x2fd3a0);
        const rings = [];
        [5, 6.5, 8].forEach((rad, i) => {
            const m = new THREE.Mesh(
                new THREE.TorusGeometry(rad, 0.02, 8, 160),
                new THREE.MeshBasicMaterial({ color: acc, transparent: true, opacity: 0.35 - i * 0.08 })
            );
            m.rotation.x = 1.1 + i * 0.25;
            m.rotation.y = i * 0.4;
            sc.add(m);
            rings.push(m);
        });
        const dots = rings.map((rg, i) => {
            const d = new THREE.Mesh(
                new THREE.SphereGeometry(0.14, 12, 12),
                new THREE.MeshBasicMaterial({ color: i === 1 ? 0xd9b35b : 0x2fd3a0 })
            );
            sc.add(d);
            return d;
        });

        function sz() {
            const w = stage.clientWidth || 320;
            const h = stage.clientHeight || 420;
            r.setSize(w, h, false);
            cam.aspect = w / h;
            cam.updateProjectionMatrix();
        }
        window.addEventListener('resize', sz);
        sz();

        const t0 = performance.now();
        const v = new THREE.Vector3();
        (function loop(now) {
            const t = red ? 0 : (now - t0) / 1000;
            rings.forEach((rg, i) => {
                rg.rotation.z = t * (0.1 + i * 0.05);
                const rad = rg.geometry.parameters.radius;
                const a = t * (0.5 - i * 0.1) + i * 2;
                v.set(Math.cos(a) * rad, Math.sin(a) * rad, 0).applyEuler(rg.rotation);
                dots[i].position.copy(v);
            });
            r.render(sc, cam);
            requestAnimationFrame(loop);
        })(t0);
    })();
</script>
@endsection
