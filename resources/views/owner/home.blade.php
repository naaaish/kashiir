@extends('layouts.owner')

@section('title', 'Dashboard Owner')
@section('judul-error', 'Periksa kembali input tanggal:')

@push('styles')
    <style>
        .btn-unduh:focus-visible {
            outline: 2px solid var(--coklat);
            outline-offset: 2px;
        }

        .ringkasan-card {
            background: var(--krem);
            border: 1px solid var(--garis);
            border-radius: 16px;
        }

        /* ===== RINGKASAN ===== */
        .ringkasan-cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 26px;
        }

        .ringkasan-card {
            padding: 16px 18px;
        }

        .ringkasan-card .atas {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .chip {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--coklat-muda);
            color: var(--coklat);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .ringkasan-card .label {
            font-size: 13px;
            font-weight: 500;
            color: var(--teks-lembut);
        }

        .ringkasan-card .value {
            font-size: 24px;
            font-weight: 600;
            line-height: 1.15;
        }

        .ringkasan-card .caption {
            font-size: 11px;
            color: var(--teks-lembut);
            margin-top: 4px;
        }

        /* ===== BAWAH ===== */
        .grid-2col {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
            gap: 14px;
            align-items: start;
        }

        .list-head,
        .menu-terlaris-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .list-head {
            font-size: 11px;
            color: var(--teks-lembut);
            padding-bottom: 8px;
        }

        .menu-terlaris-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .menu-terlaris-list li {
            padding: 10px 0;
            border-top: 1px dashed #ddd2cb;
            font-size: 13px;
        }

        .menu-terlaris-list .kiri {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            font-weight: 500;
        }

        .rank {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            background: var(--coklat-muda);
            color: var(--coklat);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            flex-shrink: 0;
        }

        li:nth-child(1) > .kiri > .rank {
            background: var(--coklat);
            color: #fff;
        }

        .menu-terlaris-list .nilai strong {
            font-weight: 600;
        }

        .menu-terlaris-list .nilai small {
            color: var(--teks-lembut);
            font-size: 11px;
        }

        .menu-terlaris-list .kosong {
            color: var(--teks-lembut);
            font-size: 12px;
            justify-content: flex-start;
        }

        .laporan-row {
            margin-bottom: 12px;
        }

        .laporan-row label {
            display: block;
            font-size: 11px;
            color: var(--teks-lembut);
            margin-bottom: 6px;
        }

        .laporan-row input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--garis);
            background: var(--putih);
            border-radius: 10px;
            font-size: 13px;
            color: var(--teks);
            outline: none;
        }

        .laporan-row input:focus {
            border-color: var(--coklat);
        }

        .btn-unduh {
            width: 100%;
            margin-top: 4px;
            border: none;
            border-radius: 12px;
            background: var(--coklat);
            color: #fff;
            padding: 13px 0;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-unduh:hover {
            background: var(--coklat-tua);
        }

        /* ===== GRAFIK PENJUALAN ===== */
        :root {
            --biru: #3b6fd4;
        }

        .grafik-panel {
            margin-bottom: 26px;
        }

        .grafik-kepala {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px 16px;
            margin-bottom: 12px;
        }

        .grafik-kepala .section-title {
            margin-bottom: 0;
        }

        .grafik-meta {
            font-size: 11px;
            color: var(--teks-lembut);
        }

        .legenda {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 18px;
            font-size: 12px;
            color: var(--teks);
            margin-bottom: 8px;
        }

        .legenda span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .legenda i {
            width: 18px;
            height: 3px;
            border-radius: 2px;
            display: inline-block;
        }

        .legenda .biru { background: var(--biru); }
        .legenda .merah { background: var(--merah); }

        #grafik {
            position: relative;
            min-height: 300px;
        }

        #grafik svg {
            display: block;
            width: 100%;
            height: auto;
        }

        #grafik svg text {
            fill: var(--teks-lembut);
            font-size: 11px;
        }

        .grafik-kosong {
            padding: 90px 0;
            text-align: center;
            font-size: 13px;
            color: var(--teks-lembut);
        }

        #grafik-tip {
            position: absolute;
            display: none;
            pointer-events: none;
            z-index: 5;
            background: var(--teks);
            color: #fff;
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 12px;
            line-height: 1.6;
            white-space: nowrap;
            box-shadow: 0 8px 22px rgba(42, 34, 32, 0.25);
            transform: translate(-50%, calc(-100% - 12px));
        }

        #grafik-tip strong {
            display: block;
            font-weight: 600;
            margin-bottom: 2px;
        }

        #grafik-tip .baris {
            display: flex;
            justify-content: space-between;
            gap: 18px;
        }

        #grafik-tip .baris span:first-child {
            opacity: 0.75;
        }

        @media (max-width: 1000px) {
            .ringkasan-cards,
            .grid-2col {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('header')
            <h1>Dashboard</h1>
@endsection

@section('content')
            {{-- RINGKASAN --}}
            <div class="section-title">Ringkasan</div>

            <div class="ringkasan-cards">

                <div class="ringkasan-card">
                    <div class="atas">
                        <div class="chip"><svg class="ic"><use href="#receipt"/></svg></div>
                        <div class="label">Jumlah Pesanan</div>
                    </div>
                    <div class="value">{{ $ringkasan['jumlah_pesanan'] }}</div>
                    <div class="caption">Hari Ini</div>
                </div>

                <div class="ringkasan-card">
                    <div class="atas">
                        <div class="chip"><svg class="ic"><use href="#coins"/></svg></div>
                        <div class="label">Pendapatan</div>
                    </div>
                    <div class="value">
                        Rp{{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}
                    </div>
                    <div class="caption">Hari Ini</div>
                </div>

                <div class="ringkasan-card">
                    <div class="atas">
                        <div class="chip"><svg class="ic"><use href="#shopping-bag"/></svg></div>
                        <div class="label">Menu Terjual</div>
                    </div>
                    <div class="value">{{ $ringkasan['menu_terjual'] }}</div>
                    <div class="caption">Hari Ini</div>
                </div>

            </div>

            {{-- GRAFIK PENJUALAN LAUK --}}
            <div class="grafik-panel">
                <div class="grafik-kepala">
                    <div class="section-title">Penjualan Lauk Hari Ini</div>
                    <div class="grafik-meta">
                        <span id="grafik-tanggal"></span>
                        <span id="grafik-status">Memuat data...</span>
                    </div>
                </div>

                <div class="panel-box">
                    <div class="legenda">
                        <span><i class="biru"></i>Penjualan aktual</span>
                        <span><i class="merah"></i>Prediksi</span>
                    </div>

                    <div id="grafik" data-url="{{ route('owner.grafik.data') }}">
                        <div id="grafik-tip" role="status"></div>
                    </div>
                </div>
            </div>

            {{-- MENU TERLARIS DAN LAPORAN --}}
            <div class="grid-2col">

                {{-- MENU TERLARIS --}}
                <div>
                    <div class="section-title">Menu Terlaris</div>

                    <div class="panel-box">
                        <div class="list-head">
                            <span>Menu</span>
                            <span>Terjual</span>
                        </div>

                        <ul class="menu-terlaris-list">
                            @forelse ($menuTerlaris as $i => $item)
                                <li>
                                    <span class="kiri">
                                        <span class="rank">{{ $i + 1 }}</span>
                                        {{ $item['nama'] }}
                                    </span>
                                    <span class="nilai">
                                        <strong>{{ $item['terjual'] }}</strong>
                                        <small>terjual</small>
                                    </span>
                                </li>
                            @empty
                                <li class="kosong">
                                    Belum ada data penjualan hari ini.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                {{-- LAPORAN --}}
                <div>
                    <div class="section-title">Laporan</div>

                    <div class="panel-box">
                        <form method="GET" action="{{ route('owner.laporan.unduh', [], false) }}">

                            <div class="laporan-row">
                                <label for="dari_tanggal">Dari tanggal</label>
                                <input
                                    type="date"
                                    name="dari_tanggal"
                                    id="dari_tanggal"
                                    value="{{ old('dari_tanggal', request('dari_tanggal')) }}"
                                    required
                                >
                            </div>

                            <div class="laporan-row">
                                <label for="sampai_tanggal">Sampai tanggal</label>
                                <input
                                    type="date"
                                    name="sampai_tanggal"
                                    id="sampai_tanggal"
                                    value="{{ old('sampai_tanggal', request('sampai_tanggal')) }}"
                                    required
                                >
                            </div>

                            <button type="submit" class="btn-unduh">
                                <svg class="ic"><use href="#download-simple"/></svg>
                                Unduh Laporan
                            </button>

                        </form>
                    </div>
                </div>

            </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const wadah = document.getElementById('grafik');
            const tip = document.getElementById('grafik-tip');
            const elStatus = document.getElementById('grafik-status');
            const elTanggal = document.getElementById('grafik-tanggal');
            const URL_DATA = wadah.dataset.url;
            const NS = 'http://www.w3.org/2000/svg';
            const WARNA_AKTUAL = '#3b6fd4';
            const WARNA_PREDIKSI = '#d9534f';
            const TINGGI = 300;

            let data = null;

            function el(nama, atribut, teks) {
                const e = document.createElementNS(NS, nama);
                Object.keys(atribut || {}).forEach(k => e.setAttribute(k, atribut[k]));
                if (teks !== undefined) e.textContent = teks;
                return e;
            }

            function potong(teks, maks) {
                return teks.length > maks ? teks.slice(0, maks - 1) + '…' : teks;
            }

            // Skala sumbu Y: kelipatan bulat, maksimal sekitar 5 garis.
            function skala(maks) {
                const pilihan = [1, 2, 5, 10, 20, 25, 50, 100, 200, 500, 1000];
                const langkah = pilihan.find(p => maks / p <= 5) || 1000;
                const puncak = Math.max(langkah, Math.ceil(maks / langkah) * langkah);
                return { puncak, langkah };
            }

            function jalur(titik) {
                let d = '';
                let putus = true;
                titik.forEach(p => {
                    if (p === null) { putus = true; return; }
                    d += (putus ? 'M' : 'L') + p[0] + ' ' + p[1] + ' ';
                    putus = false;
                });
                return d.trim();
            }

            function sembunyikanTip() {
                tip.style.display = 'none';
            }

            function tampilkanTip(item, posX, posY) {
                tip.textContent = '';

                const judul = document.createElement('strong');
                judul.textContent = item.nama;
                tip.appendChild(judul);

                function baris(label, nilai) {
                    const b = document.createElement('div');
                    b.className = 'baris';
                    const l = document.createElement('span');
                    l.textContent = label;
                    const n = document.createElement('span');
                    n.textContent = nilai;
                    b.appendChild(l);
                    b.appendChild(n);
                    tip.appendChild(b);
                }

                baris('Aktual', item.aktual);

                if (item.prediksi === null) {
                    baris('Prediksi', 'belum ada');
                } else {
                    const selisih = item.aktual - item.prediksi;
                    baris('Prediksi', item.prediksi);
                    baris('Selisih', (selisih > 0 ? '+' : '') + selisih);
                }

                tip.style.display = 'block';

                const batas = wadah.clientWidth;
                const kiri = Math.min(Math.max(posX, 70), batas - 70);
                tip.style.left = kiri + 'px';
                tip.style.top = Math.max(posY, 60) + 'px';
            }

            function gambar() {
                const lama = wadah.querySelector('svg');
                if (lama) lama.remove();

                const lamaKosong = wadah.querySelector('.grafik-kosong');
                if (lamaKosong) lamaKosong.remove();

                sembunyikanTip();
                if (!data) return;

                const menu = data.menu || [];

                if (menu.length === 0) {
                    const k = document.createElement('div');
                    k.className = 'grafik-kosong';
                    k.textContent = 'Belum ada menu lauk.';
                    wadah.appendChild(k);
                    return;
                }

                const lebar = Math.max(wadah.clientWidth, 320);
                const m = { atas: 16, kanan: 16, bawah: 58, kiri: 40 };
                const pw = lebar - m.kiri - m.kanan;
                const ph = TINGGI - m.atas - m.bawah;

                const semua = [];
                menu.forEach(it => {
                    semua.push(it.aktual);
                    if (it.prediksi !== null) semua.push(it.prediksi);
                });

                const sk = skala(Math.max.apply(null, semua.concat([0])));
                const y = v => m.atas + ph - (v / sk.puncak) * ph;
                const lebarPita = pw / menu.length;
                const x = i => m.kiri + lebarPita * (i + 0.5);
                const miring = lebarPita < 90;

                const svg = el('svg', {
                    viewBox: '0 0 ' + lebar + ' ' + TINGGI,
                    role: 'img',
                    'aria-label': 'Grafik penjualan aktual dan prediksi per menu lauk hari ini'
                });

                // Garis bantu dan label sumbu Y
                for (let v = 0; v <= sk.puncak; v += sk.langkah) {
                    svg.appendChild(el('line', {
                        x1: m.kiri, x2: lebar - m.kanan, y1: y(v), y2: y(v),
                        stroke: '#efe7e2', 'stroke-width': 1
                    }));
                    svg.appendChild(el('text', {
                        x: m.kiri - 8, y: y(v) + 4, 'text-anchor': 'end'
                    }, v));
                }

                // Label sumbu X (nama menu)
                menu.forEach((it, i) => {
                    const label = potong(it.nama, miring ? 16 : 14);
                    const atribut = miring
                        ? {
                            x: x(i), y: TINGGI - m.bawah + 18, 'text-anchor': 'end',
                            transform: 'rotate(-30 ' + x(i) + ' ' + (TINGGI - m.bawah + 18) + ')'
                        }
                        : { x: x(i), y: TINGGI - m.bawah + 22, 'text-anchor': 'middle' };
                    svg.appendChild(el('text', atribut, label));
                });

                // Penghubung antara titik aktual dan prediksi (terlihat sebagai selisih)
                menu.forEach((it, i) => {
                    if (it.prediksi === null) return;
                    svg.appendChild(el('line', {
                        x1: x(i), x2: x(i), y1: y(it.aktual), y2: y(it.prediksi),
                        stroke: '#cdbfb7', 'stroke-width': 2, 'stroke-dasharray': '3 3'
                    }));
                });

                // Garis prediksi (merah) dan aktual (biru)
                const titikPrediksi = menu.map((it, i) => it.prediksi === null ? null : [x(i), y(it.prediksi)]);
                const titikAktual = menu.map((it, i) => [x(i), y(it.aktual)]);

                [
                    [titikPrediksi, WARNA_PREDIKSI],
                    [titikAktual, WARNA_AKTUAL]
                ].forEach(par => {
                    const d = jalur(par[0]);
                    if (d) {
                        svg.appendChild(el('path', {
                            d: d, fill: 'none', stroke: par[1], 'stroke-width': 2.5,
                            'stroke-linejoin': 'round', 'stroke-linecap': 'round'
                        }));
                    }

                    par[0].forEach(p => {
                        if (p === null) return;
                        svg.appendChild(el('circle', {
                            cx: p[0], cy: p[1], r: 4.5, fill: par[1],
                            stroke: '#fff', 'stroke-width': 2
                        }));
                    });
                });

                // Area sentuh per menu untuk tooltip
                menu.forEach((it, i) => {
                    const area = el('rect', {
                        x: m.kiri + lebarPita * i, y: m.atas, width: lebarPita, height: ph,
                        fill: 'transparent', tabindex: 0
                    });

                    const atas = Math.min(y(it.aktual), it.prediksi === null ? Infinity : y(it.prediksi));
                    const tampil = () => tampilkanTip(it, x(i), atas);

                    area.addEventListener('mouseenter', tampil);
                    area.addEventListener('focus', tampil);
                    area.addEventListener('touchstart', tampil, { passive: true });
                    area.addEventListener('mouseleave', sembunyikanTip);
                    area.addEventListener('blur', sembunyikanTip);
                    svg.appendChild(area);
                });

                wadah.appendChild(svg);
            }

            async function muat() {
                try {
                    const res = await fetch(URL_DATA, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });

                    if (!res.ok) throw new Error('HTTP ' + res.status);

                    data = await res.json();
                    elTanggal.textContent = data.tanggal ? data.tanggal + ' · ' : '';
                    elStatus.textContent = 'Diperbarui ' + data.diperbarui;
                    gambar();
                } catch (e) {
                    elStatus.textContent = 'Gagal memuat data, mencoba lagi...';
                }
            }

            // Gambar ulang saat lebar berubah
            let menunggu = false;
            new ResizeObserver(() => {
                if (menunggu) return;
                menunggu = true;
                requestAnimationFrame(() => { menunggu = false; gambar(); });
            }).observe(wadah);

            muat();
            setInterval(() => { if (!document.hidden) muat(); }, 20000);
            document.addEventListener('visibilitychange', () => { if (!document.hidden) muat(); });
        })();
    </script>
@endpush