@extends('layouts.owner')

@section('title', 'Prediksi Menu')

@push('styles')
    <style>
        /* ===== DAFTAR PREDIKSI ===== */
        .meta {
            font-size: 11px;
            color: var(--teks-lembut);
        }

        th.angka,
        td.angka {
            text-align: center;
        }

        td.nama {
            font-weight: 600;
        }

        td.angka {
            font-size: 15px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .belum {
            display: inline-block;
            background: #eeeceb;
            color: var(--teks-lembut);
            font-size: 11px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .catatan {
            margin: 14px 2px 0;
            font-size: 12px;
            line-height: 1.7;
            color: var(--teks-lembut);
        }

        table.lega td {
            padding: 14px 10px;
        }

        /* ===== IMPOR RIWAYAT ===== */
        .impor {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            background: #faf6f3;
            border: 1px solid #eee5df;
            border-radius: 16px;
            padding: 14px 18px;
            margin-bottom: 16px;
        }

        .impor-info strong {
            display: block;
            font-size: 13px;
            margin-bottom: 2px;
        }

        .impor-aksi {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .impor-file {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            max-width: 260px;
            padding: 9px 14px;
            border: 1px dashed #cdb8ab;
            border-radius: 10px;
            background: #fff;
            font-size: 12px;
            color: var(--teks-lembut);
            cursor: pointer;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .impor-file:hover { border-color: #7b4a35; }
        .impor-file input { display: none; }

        .impor-btn {
            border: 0;
            border-radius: 10px;
            padding: 10px 20px;
            background: #7b4a35;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .impor-btn:disabled { opacity: .4; cursor: not-allowed; }

        .alert {
            margin-bottom: 14px;
            padding: 11px 16px;
            border-radius: 12px;
            font-size: 12px;
            line-height: 1.6;
            white-space: pre-line;
        }

        .alert.ok  { background: #eaf4ea; color: #2e6b32; }
        .alert.err { background: #fbeaea; color: #a32626; }        
    </style>
@endpush

@section('header')
            <div class="judul-row">
                <h1>Prediksi Menu</h1>
                <div class="meta">
                    <span id="info-tanggal"></span>
                    <span id="info-status">Memuat data...</span>
                </div>
            </div>
@endsection

@section('content')
    @if (session('info'))
        <div class="alert ok">{{ session('info') }}</div>
    @endif
    @error('file')
        <div class="alert err">{{ $message }}</div>
    @enderror

    <form class="impor" method="POST" action="{{ route('owner.transaksi.import') }}"
        enctype="multipart/form-data">
        @csrf
        <div class="impor-info">
            <strong>Impor Riwayat Penjualan</strong>
            <span class="meta">Format CSV: tanggal, menu, qty</span>
        </div>
        <div class="impor-aksi">
            <label class="impor-file" id="impor-label">
                <input type="file" name="file" id="impor-file" accept=".csv,.txt" required>
                <span id="impor-nama">Pilih file CSV...</span>
            </label>
            <button type="submit" class="impor-btn" id="impor-btn" disabled>Impor</button>
        </div>
    </form>

            <div class="panel-box tabel">
                <div class="tabel-scroll">
                    <table class="lega">
                        <thead>
                            <tr>
                                <th>Nama Menu</th>
                                <th class="angka">Prediksi Hari Ini</th>
                                <th class="angka">Penjualan Hari Ini</th>
                                <th class="angka">Prediksi Besok</th>
                            </tr>
                        </thead>
                        <tbody id="isi-prediksi" data-url="{{ route('owner.prediksi.data') }}">
                            <tr>
                                <td colspan="4" class="kosong">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="catatan">
                Prediksi dihitung menggunakan Simple Moving Average (SMA)
                periode 7 hari, khusus menu lauk.
                Perhitungan dilakukan secara otomatis setiap hari setelah
                operasional warung berakhir. Hasil perhitungan disimpan
                dalam tabel prediksi untuk ditampilkan sebagai prediksi
                hari berikutnya dan digunakan sebagai prediksi hari ini
                pada tanggal target. Menu dengan riwayat penjualan kurang
                dari 7 hari ditandai "Data belum cukup".
            </p>
@endsection

@push('scripts')
    <script>
        (function () {
            const isi = document.getElementById('isi-prediksi');
            const elStatus = document.getElementById('info-status');
            const elTanggal = document.getElementById('info-tanggal');
            const URL_DATA = isi.dataset.url;

            function sel(kelas, teks) {
                const td = document.createElement('td');
                if (kelas) td.className = kelas;
                if (teks !== undefined) td.textContent = teks;
                return td;
            }

            function selAngkaAtauKet(nilai, ket) {
                const td = sel('angka');

                if (nilai !== null) {
                    td.textContent = nilai;
                } else {
                    const span = document.createElement('span');
                    span.className = 'belum';
                    span.textContent = ket;
                    td.appendChild(span);
                }

                return td;
            }

            function render(menu) {
                isi.textContent = '';

                if (menu.length === 0) {
                    const tr = document.createElement('tr');
                    const td = sel('kosong', 'Belum ada menu lauk.');
                    td.colSpan = 4;
                    tr.appendChild(td);
                    isi.appendChild(tr);
                    return;
                }

                menu.forEach(it => {
                    const tr = document.createElement('tr');

                    tr.appendChild(sel('nama', it.nama));

                    tr.appendChild(selAngkaAtauKet(
                        it.prediksi_hari_ini,
                        it.cukup_hari_ini ? 'Belum dihitung' : 'Data belum cukup'
                    ));

                    tr.appendChild(sel('angka', it.aktual));

                    tr.appendChild(selAngkaAtauKet(
                        it.prediksi_besok,
                        it.cukup_besok ? 'Belum dihitung' : 'Data belum cukup'
                    ));

                    isi.appendChild(tr);
                });
            }

            async function muat() {
                try {
                    const res = await fetch(URL_DATA, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });

                    if (!res.ok) throw new Error('HTTP ' + res.status);

                    const data = await res.json();
                    elTanggal.textContent = data.tanggal ? data.tanggal + ' · ' : '';
                    elStatus.textContent = 'Diperbarui ' + data.diperbarui;
                    render(data.menu || []);
                } catch (e) {
                    elStatus.textContent = 'Gagal memuat data, mencoba lagi...';
                }
            }

            muat();
            setInterval(() => { if (!document.hidden) muat(); }, 20000);
            document.addEventListener('visibilitychange', () => { if (!document.hidden) muat(); });
        })();
    </script>

    <script>
        (function () {
            const input = document.getElementById('impor-file');
            const nama  = document.getElementById('impor-nama');
            const btn   = document.getElementById('impor-btn');

            input.addEventListener('change', function () {
                const f = input.files[0];
                nama.textContent = f ? f.name : 'Pilih file CSV...';
                btn.disabled = !f;
            });

            // Cegah klik ganda saat proses impor berjalan
            input.form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.textContent = 'Mengimpor...';
            });
        })();
    </script>
@endpush