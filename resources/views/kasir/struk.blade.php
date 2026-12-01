
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#4A2E1B">

    <title>Struk Pembayaran - Ramesan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 35px 20px;
            background: #e9e9f4;
            color: #2a2220;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        .halaman-struk {
            max-width: 720px;
            margin: auto;
            animation: masuk 0.45s ease both;
        }

        @keyframes masuk {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            text-align: center;
            margin-bottom: 22px;
        }

        .header h1 {
            margin: 0;
            color: #5e3626;
            font-size: 25px;
        }

        .header p {
            margin: 6px 0 0;
            color: #8a7f7a;
            font-size: 13px;
        }

        .panel {
            padding: 30px 20px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(74, 46, 27, 0.08);
        }

        .struk {
            width: 58mm;
            max-width: 100%;
            margin: auto;
            padding: 4mm 3mm;
            background: #fff;
            color: #000;
            font-family: "Courier New", monospace;
            font-size: 11px;
        }

        .center {
            text-align: center;
        }

        .nama-toko {
            margin: 0 0 4px;
            font-size: 15px;
            font-weight: bold;
        }

        .info-toko {
            margin: 2px 0;
            font-size: 10px;
            line-height: 1.4;
        }

        .garis {
            border: 0;
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .baris {
            display: flex;
            justify-content: space-between;
            gap: 5px;
            margin: 4px 0;
        }

        .baris span:last-child {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .item {
            margin: 7px 0;
        }

        .nama-item {
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .rincian-item {
            display: flex;
            justify-content: space-between;
            gap: 5px;
            margin-top: 2px;
        }

        .total {
            font-size: 13px;
            font-weight: bold;
        }

        .footer {
            margin-top: 12px;
            line-height: 1.5;
        }

        .aksi {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 25px;
        }

        .aksi button {
            padding: 12px 22px;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-cetak {
            background: #7a4a35;
            color: #fff;
        }

        .btn-cetak:hover {
            background: #5e3626;
        }

        .btn-kembali {
            background: #f5e9e2;
            color: #5e3626;
        }

        .btn-kembali:hover {
            background: #ead8cc;
        }

        @media print {
            @page {
                size: 58mm auto;
                margin: 0;
            }

            html, body {
                width: 58mm;
                margin: 0;
                padding: 0;
                background: #fff;
            }

            .header,
            .aksi {
                display: none !important;
            }

            .halaman-struk,
            .panel {
                width: 58mm;
                max-width: none;
                margin: 0;
                padding: 0;
                border: 0;
                border-radius: 0;
                box-shadow: none;
                animation: none;
            }

            .struk {
                width: 58mm;
                max-width: none;
                margin: 0;
                padding: 3mm;
            }
        }
    </style>
</head>

<body>

    <main class="halaman-struk">

        <header class="header">
            <h1>Pembayaran Berhasil</h1>
            <p>Transaksi telah tersimpan. Silakan cetak struk pembayaran.</p>
        </header>

        <section class="panel">

            <main class="struk">

                <header class="center">
                    <h1 class="nama-toko">WARUNG MAKAN RAMESAN</h1>

                    <p class="info-toko">
                        Jl. Kalisapu Kec. Gunung Jati
                        Kabupaten Cirebon, Jawa Barat, 45151
                    </p>

                    <p class="info-toko">STRUK PEMBAYARAN</p>
                </header>

                <hr class="garis">

                <div>No. Transaksi: {{ $transaksi->id }}</div>

                <div>
                    Tanggal:
                    {{ $transaksi->created_at->format('d/m/Y H:i') }}
                </div>

                <div>Kasir: {{ $transaksi->kasir->name ?? '-' }}</div>

                <div>
                    Metode:
                    {{ $transaksi->metode_pembayaran === 'qris' ? 'QRIS' : 'Tunai' }}
                </div>

                <hr class="garis">

                @foreach ($transaksi->items as $item)
                    <div class="item">
                        <div class="nama-item">
                            {{ $item->menu->nama ?? 'Menu dihapus' }}
                        </div>

                        <div class="rincian-item">
                            <span>
                                {{ $item->qty }} x
                                Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}
                            </span>

                            <span>
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @endforeach

                <hr class="garis">

                <div class="baris">
                    <span>Subtotal</span>
                    <span>
                        Rp{{ number_format($transaksi->total, 0, ',', '.') }}
                    </span>
                </div>

                <div class="baris total">
                    <span>TOTAL</span>
                    <span>
                        Rp{{ number_format($transaksi->total, 0, ',', '.') }}
                    </span>
                </div>

                <div class="baris">
                    <span>
                        {{ $transaksi->metode_pembayaran === 'qris' ? 'QRIS' : 'Tunai' }}
                    </span>
                    <span>
                        Rp{{ number_format($transaksi->uang_diterima, 0, ',', '.') }}
                    </span>
                </div>

                <div class="baris">
                    <span>Kembalian</span>
                    <span>
                        Rp{{ number_format($transaksi->kembalian, 0, ',', '.') }}
                    </span>
                </div>

                <hr class="garis">

                <footer class="center footer">
                    <div>Terima kasih atas kunjungan Anda.</div>
                    <div>Selamat menikmati!</div>
                </footer>

            </main>

        </section>

        <div class="aksi">
            <button class="btn-cetak" onclick="window.print()">
                Cetak Ulang Struk
            </button>

            <button class="btn-kembali"
                onclick="window.location.href='{{ route('home-kasir') }}'">
                Kembali ke Kasir
            </button>
        </div>

    </main>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 700);
        });
    </script>

</body>
</html>
