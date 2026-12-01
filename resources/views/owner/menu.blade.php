@extends('layouts.owner')

@section('title', 'Kelola Menu')
@section('judul-error', 'Menu belum tersimpan:')

@push('styles')
    <style>
        /* ===== KELOLA MENU ===== */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 14px;
        }

        .tampil {
            font-size: 12px;
            color: var(--teks-lembut);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tampil select,
        .field select {
            border: 1px solid var(--garis);
            background: var(--krem);
            border-radius: 10px;
            padding: 8px 10px;
            font-size: 13px;
            color: var(--teks);
            outline: none;
        }

        .search-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--krem);
            border: 1px solid var(--garis);
            border-radius: 12px;
            padding: 10px 14px;
            width: 320px;
            max-width: 100%;
        }

        .search-bar .ic {
            font-size: 18px;
            color: var(--teks-lembut);
        }

        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: var(--teks);
        }

        .search-bar:focus-within {
            border-color: var(--coklat);
        }

        .btn-utama,
        .btn-batal,
        .btn-bahaya {
            border: none;
            border-radius: 12px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-utama {
            background: var(--coklat);
            color: #fff;
        }

        .btn-utama:hover { background: var(--coklat-tua); }
        .btn-utama:disabled { background: #c9bdb7; cursor: not-allowed; }

        .btn-batal {
            background: var(--coklat-muda);
            color: var(--coklat);
        }

        .btn-batal:hover { background: #ecd9cd; }

        .btn-bahaya {
            background: var(--merah);
            color: #fff;
        }

        .btn-bahaya:hover { background: #bf3f3b; }

        .btn-utama:focus-visible,
        .btn-batal:focus-visible,
        .btn-bahaya:focus-visible,
        .btn-ubah:focus-visible,
        .btn-tutup:focus-visible,
        .dropzone:focus-within,
        .paging button:focus-visible {
            outline: 2px solid var(--coklat);
            outline-offset: 2px;
        }

        /* ===== TABEL ===== */
        .c-no { width: 52px; }
        .c-foto { width: 76px; }
        .c-aksi { width: 1%; white-space: nowrap; }

        th.c-aksi { text-align: right; }

        .thumb {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--coklat-muda);
            color: var(--coklat);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            overflow: hidden;
        }

        .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        td.nama {
            font-weight: 600;
        }

        td.harga {
            font-weight: 600;
            white-space: nowrap;
        }

        .tag,
        .status {
            display: inline-block;
            font-size: 11px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .tag {
            background: var(--coklat-muda);
            color: var(--coklat);
        }

        .status.aktif {
            background: #e4f2ea;
            color: #2f6b4f;
        }

        .status.nonaktif {
            background: #eeeceb;
            color: var(--teks-lembut);
        }

        .aksi {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .btn-ubah,

        .btn-ubah {
            background: var(--coklat-muda);
            color: var(--coklat);
        }

        .btn-ubah:hover { background: #ecd9cd; }


        .tabel-kaki {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            border-top: 1px dashed #ddd2cb;
            padding-top: 12px;
            font-size: 12px;
            color: var(--teks-lembut);
        }

        .paging {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .paging button {
            border: 1px solid var(--garis);
            background: var(--putih);
            color: var(--coklat);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            cursor: pointer;
        }

        .paging button:hover:not(:disabled) {
            background: var(--coklat-muda);
        }

        .paging button:disabled {
            color: #c9bdb7;
            cursor: not-allowed;
        }

        /* ===== MODAL ===== */
        dialog {
            border: none;
            border-radius: 20px;
            padding: 0;
            margin: auto;
            width: min(480px, 92vw);
            color: var(--teks);
            background: var(--putih);
            box-shadow: 0 24px 60px rgba(42, 34, 32, 0.25);
        }

        dialog.kecil {
            width: min(380px, 92vw);
        }

        dialog::backdrop {
            background: rgba(42, 34, 32, 0.45);
        }

        .modal-kepala {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px 4px;
            border-bottom: 1px solid var(--garis);
            padding-bottom: 14px;
        }

        .modal-kepala h3,
        .modal-isi h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        .btn-tutup {
            border: none;
            background: var(--krem);
            width: 32px;
            height: 32px;
            border-radius: 10px;
            cursor: pointer;
            color: var(--teks-lembut);
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-tutup:hover { background: var(--coklat-muda); color: var(--coklat); }

        .modal-isi {
            padding: 18px 24px 8px;
            max-height: 72vh;
            overflow-y: auto;
        }

        .modal-kaki {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 10px 24px 22px;
        }

        .modal-kaki.tengah {
            justify-content: center;
        }

        .dua-kolom {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .field {
            margin-bottom: 14px;
        }

        .field > label:not(.dropzone) {
            display: block;
            font-size: 12px;
            color: var(--teks-lembut);
            margin-bottom: 6px;
        }

        .field input,
        .field select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid var(--garis);
            background: var(--krem);
            border-radius: 10px;
            font-size: 13px;
            color: var(--teks);
            outline: none;
        }

        .field input:focus,
        .field select:focus,
        .input-rp:focus-within {
            border-color: var(--coklat);
        }

        .input-rp {
            display: flex;
            align-items: center;
            border: 1px solid var(--garis);
            background: var(--krem);
            border-radius: 10px;
            padding-left: 12px;
            font-size: 13px;
            color: var(--teks-lembut);
        }

        .input-rp input {
            border: none;
            background: transparent;
            padding-left: 8px;
        }

        .dropzone {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 130px;
            border: 1.5px dashed #d3c3b9;
            background: var(--krem);
            border-radius: 12px;
            cursor: pointer;
            overflow: hidden;
            color: var(--teks-lembut);
            font-size: 12px;
            transition: border-color 0.15s ease, background 0.15s ease;
        }

        .dropzone:hover,
        .dropzone.aktif {
            border-color: var(--coklat);
            background: var(--coklat-muda);
        }

        .dz-kosong {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .dz-kosong .ic {
            font-size: 28px;
            color: var(--coklat);
        }

        .dz-kosong[hidden] { display: none; }

        .dropzone img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .bantuan {
            font-size: 11px;
            color: var(--teks-lembut);
            margin-top: 6px;
        }

        @media (max-width: 800px) {
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .search-bar {
                width: 100%;
            }

            .dua-kolom {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('header')
            <div class="judul-row">
                <h1>Kelola Menu</h1>

                <button type="button" class="btn-utama" id="btn-tambah">
                    <svg class="ic"><use href="#plus"/></svg>
                    Tambah Menu
                </button>
            </div>
@endsection

@section('content')
    @php
        $ikonKategori = ['nasi' => 'bowl-food', 'lauk' => 'cooking-pot', 'minuman' => 'coffee'];
        $daftarKategori = ['nasi' => 'Nasi', 'lauk' => 'Lauk', 'minuman' => 'Minuman'];
    @endphp

            {{-- KONTROL TABEL --}}
            <div class="toolbar">
                <label class="tampil">
                    Tampilkan
                    <select id="per-halaman">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    data
                </label>

                <div class="search-bar">
                    <svg class="ic"><use href="#magnifying-glass"/></svg>
                    <input type="text" id="cari-menu" placeholder="Cari menu" autocomplete="off">
                </div>
            </div>

            {{-- TABEL MENU --}}
            <div class="panel-box tabel">
                <div class="tabel-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th class="c-no">No.</th>
                                <th class="c-foto">Foto</th>
                                <th>Nama Menu</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th class="c-aksi">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($menus as $menu)
                                @php
                                    $ikon = $ikonKategori[$menu['kategori']] ?? 'fork-knife';
                                    $gambar = !empty($menu['gambar']) ? asset('storage/' . $menu['gambar']) : null;
                                    $aktif = (bool) $menu['tersedia'];
                                @endphp

                                <tr class="item-menu"
                                    data-id="{{ $menu['id'] }}"
                                    data-nama="{{ $menu['nama'] }}"
                                    data-kategori="{{ $menu['kategori'] }}"
                                    data-harga="{{ $menu['harga'] }}"
                                    data-gambar="{{ $gambar }}"
                                    data-tersedia="{{ $aktif ? 1 : 0 }}"
                                    data-update-url="{{ route('owner.menu.update', $menu['id']) }}"
                                    data-destroy-url="{{ route('owner.menu.destroy', $menu['id']) }}">

                                    <td class="no c-no"></td>

                                    <td class="c-foto">
                                        <div class="thumb">
                                            @if ($gambar)
                                                <img src="{{ $gambar }}" alt="{{ $menu['nama'] }}">
                                            @else
                                                <svg class="ic"><use href="#{{ $ikon }}"/></svg>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="nama">{{ $menu['nama'] }}</td>

                                    <td>
                                        <span class="tag">{{ $daftarKategori[$menu['kategori']] ?? ucfirst($menu['kategori']) }}</span>
                                    </td>

                                    <td class="harga">Rp{{ number_format($menu['harga'], 0, ',', '.') }}</td>

                                    <td>
                                        <span class="status {{ $aktif ? 'aktif' : 'nonaktif' }}">
                                            {{ $aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>

                                    <td class="c-aksi">
                                        <div class="aksi">
                                            <button type="button" class="btn-ubah" data-aksi="ubah">
                                                <svg class="ic"><use href="#pencil-simple"/></svg>
                                                Ubah
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                            <tr id="menu-kosong" style="display:none">
                                <td colspan="7" class="kosong">Menu tidak ditemukan</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="tabel-kaki">
                    <span id="info-menu"></span>

                    <div class="paging">
                        <button type="button" id="btn-sebelumnya">Sebelumnya</button>
                        <span id="info-halaman"></span>
                        <button type="button" id="btn-berikutnya">Berikutnya</button>
                    </div>
                </div>
            </div>


    {{-- ===== MODAL TAMBAH / UBAH ===== --}}
    <dialog id="modal-menu" aria-labelledby="judul-modal">
        <form method="POST" id="form-menu" enctype="multipart/form-data"
              data-store-url="{{ route('owner.menu.store') }}"
              data-update-template="{{ route('owner.menu.update', '__ID__') }}">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="input-method" disabled>
            <input type="hidden" name="_mode" id="input-mode" value="tambah">
            <input type="hidden" name="_id" id="input-id" value="">

            <div class="modal-kepala">
                <h3 id="judul-modal">Tambah Menu</h3>
                <button type="button" class="btn-tutup" data-tutup aria-label="Tutup">
                    <svg class="ic"><use href="#x"/></svg>
                </button>
            </div>

            <div class="modal-isi">

                <div class="field">
                    <label for="input-nama">Nama menu</label>
                    <input type="text" name="nama" id="input-nama" maxlength="100" required>
                </div>

                <div class="dua-kolom">
                    <div class="field">
                        <label for="input-kategori">Kategori</label>
                        <select name="kategori" id="input-kategori" required>
                            @foreach ($daftarKategori as $nilai => $label)
                                <option value="{{ $nilai }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="input-harga">Harga</label>
                        <div class="input-rp">
                            <span>Rp</span>
                            <input type="number" name="harga" id="input-harga" min="0" step="500" inputmode="numeric" required>
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label for="input-gambar">Foto</label>
                    <label class="dropzone" id="dropzone" for="input-gambar">
                        <span class="dz-kosong" id="dz-kosong">
                            <svg class="ic"><use href="#image"/></svg>
                            Klik atau seret gambar ke sini
                        </span>
                        <img id="dz-gambar" alt="Pratinjau foto menu" hidden>
                    </label>
                    <input type="file" name="gambar" id="input-gambar" accept="image/png,image/jpeg,image/webp" hidden>
                    <div class="bantuan" id="bantuan-gambar">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                </div>

                <div class="field">
                    <label for="input-tersedia">Status</label>
                    <select name="tersedia" id="input-tersedia" required>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

            </div>

            <div class="modal-kaki">
                <button type="button" class="btn-batal" data-tutup>Batal</button>
                <button type="submit" class="btn-utama" id="btn-simpan">Simpan</button>
            </div>
        </form>
    </dialog>


@endsection

@push('scripts')
    <script>
        const modalMenu = document.getElementById('modal-menu');
        const formMenu = document.getElementById('form-menu');

        const inputMethod = document.getElementById('input-method');
        const inputMode = document.getElementById('input-mode');
        const inputId = document.getElementById('input-id');
        const inputNama = document.getElementById('input-nama');
        const inputKategori = document.getElementById('input-kategori');
        const inputHarga = document.getElementById('input-harga');
        const inputTersedia = document.getElementById('input-tersedia');
        const inputGambar = document.getElementById('input-gambar');
        const dropzone = document.getElementById('dropzone');
        const dzKosong = document.getElementById('dz-kosong');
        const dzGambar = document.getElementById('dz-gambar');
        const bantuanGambar = document.getElementById('bantuan-gambar');

        // ===== Dropzone & preview gambar =====
        function tampilkanPreview(url) {
            if (url) {
                dzGambar.src = url;
                dzGambar.hidden = false;
                dzKosong.hidden = true;
            } else {
                dzGambar.removeAttribute('src');
                dzGambar.hidden = true;
                dzKosong.hidden = false;
            }
        }

        inputGambar.addEventListener('change', () => {
            const file = inputGambar.files[0];
            if (file) tampilkanPreview(URL.createObjectURL(file));
        });

        ['dragenter', 'dragover'].forEach(nama => {
            dropzone.addEventListener(nama, e => {
                e.preventDefault();
                dropzone.classList.add('aktif');
            });
        });

        ['dragleave', 'drop'].forEach(nama => {
            dropzone.addEventListener(nama, e => {
                e.preventDefault();
                dropzone.classList.remove('aktif');
            });
        });

        dropzone.addEventListener('drop', e => {
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                inputGambar.files = e.dataTransfer.files;
                tampilkanPreview(URL.createObjectURL(file));
            }
        });

        // ===== Buka modal tambah / ubah =====
        function bukaModalMenu(mode, data = {}) {
            const ubah = mode === 'ubah';

            document.getElementById('judul-modal').textContent = ubah ? 'Ubah Menu' : 'Tambah Menu';
            inputMode.value = mode;
            inputId.value = ubah ? data.id : '';
            inputMethod.disabled = !ubah;

            formMenu.action = ubah
                ? formMenu.dataset.updateTemplate.replace('__ID__', data.id)
                : formMenu.dataset.storeUrl;

            inputNama.value = data.nama || '';
            inputKategori.value = data.kategori || inputKategori.options[0].value;
            inputHarga.value = data.harga ?? '';
            inputTersedia.value = data.tersedia ?? '1';
            inputGambar.value = '';
            tampilkanPreview(data.gambar || null);

            bantuanGambar.textContent = ubah
                ? 'Kosongkan jika foto tidak diganti. Maksimal 2 MB.'
                : 'JPG, PNG, atau WEBP. Maksimal 2 MB.';

            document.getElementById('btn-simpan').disabled = false;
            document.getElementById('btn-simpan').textContent = 'Simpan';

            modalMenu.showModal();
            inputNama.focus();
        }

        document.getElementById('btn-tambah').addEventListener('click', () => bukaModalMenu('tambah'));

        // ===== Aksi di baris menu =====
        const rows = Array.from(document.querySelectorAll('.item-menu'));

        rows.forEach(row => {
            row.querySelector('[data-aksi="ubah"]').addEventListener('click', () => {
                bukaModalMenu('ubah', {
                    id: row.dataset.id,
                    nama: row.dataset.nama,
                    kategori: row.dataset.kategori,
                    harga: row.dataset.harga,
                    tersedia: row.dataset.tersedia,
                    gambar: row.dataset.gambar
                });
            });


        });

        // ===== Tutup modal =====
        [modalMenu].forEach(dlg => {
            dlg.querySelectorAll('[data-tutup]').forEach(btn => {
                btn.addEventListener('click', () => dlg.close());
            });

            // klik area gelap di luar kotak modal
            dlg.addEventListener('click', e => {
                if (e.target === dlg) dlg.close();
            });
        });

        // Cegah kirim ganda
        formMenu.addEventListener('submit', () => {
            const btn = document.getElementById('btn-simpan');
            btn.disabled = true;
            btn.textContent = 'Menyimpan...';
        });

        // ===== Pencarian + jumlah data + halaman =====
        const inputCari = document.getElementById('cari-menu');
        const selectPerHalaman = document.getElementById('per-halaman');
        const btnSebelumnya = document.getElementById('btn-sebelumnya');
        const btnBerikutnya = document.getElementById('btn-berikutnya');
        let halaman = 1;

        function renderTabel() {
            const kata = inputCari.value.toLowerCase().trim();
            const perHalaman = parseInt(selectPerHalaman.value, 10);
            const cocok = rows.filter(r => r.dataset.nama.toLowerCase().includes(kata));
            const total = cocok.length;
            const maks = Math.max(1, Math.ceil(total / perHalaman));

            if (halaman > maks) halaman = maks;

            const mulai = (halaman - 1) * perHalaman;

            rows.forEach(r => { r.style.display = 'none'; });

            cocok.slice(mulai, mulai + perHalaman).forEach((r, i) => {
                r.style.display = '';
                r.querySelector('.no').textContent = mulai + i + 1;
            });

            document.getElementById('menu-kosong').style.display = total === 0 ? '' : 'none';

            document.getElementById('info-menu').textContent = total === 0
                ? 'Tidak ada menu'
                : 'Menampilkan ' + (mulai + 1) + ' sampai ' + Math.min(mulai + perHalaman, total) + ' dari ' + total + ' menu';

            document.getElementById('info-halaman').textContent = halaman + ' / ' + maks;
            btnSebelumnya.disabled = halaman <= 1;
            btnBerikutnya.disabled = halaman >= maks;
        }

        inputCari.addEventListener('input', () => { halaman = 1; renderTabel(); });
        selectPerHalaman.addEventListener('change', () => { halaman = 1; renderTabel(); });
        btnSebelumnya.addEventListener('click', () => { halaman--; renderTabel(); });
        btnBerikutnya.addEventListener('click', () => { halaman++; renderTabel(); });
        renderTabel();

        // ===== Buka lagi modal jika validasi gagal =====
        @if ($errors->any() && old('_mode'))
            (function () {
                const mode = @json(old('_mode'));
                const id = @json(old('_id'));
                const row = id ? document.querySelector('.item-menu[data-id="' + id + '"]') : null;

                bukaModalMenu(mode, {
                    id: id,
                    nama: @json(old('nama')),
                    kategori: @json(old('kategori')),
                    harga: @json(old('harga')),
                    tersedia: @json(old('tersedia')),
                    gambar: row ? row.dataset.gambar : null
                });
            })();
        @endif
    </script>
@endpush