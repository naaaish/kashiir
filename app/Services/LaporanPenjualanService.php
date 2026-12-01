<?php

namespace App\Services;

use App\Models\Transaksi;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Laporan penjualan per periode dalam bentuk file Excel (.xlsx).
 *
 * Sheet: Ringkasan, Per Hari, Transaksi.
 * Sheet Transaksi: satu transaksi bisa terdiri dari beberapa baris
 * (satu baris per menu), kolom data transaksi digabung (merge) ke bawah.
 */
class LaporanPenjualanService
{
    private const NAMA_USAHA = 'Warung Makan Ramesan';
    private const RUPIAH = '"Rp"#,##0';
    private const ANGKA = '#,##0';
    private const WARNA_GARIS = 'DDD2CB';
    private const MIME_XLSX = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

    /**
     * Kumpulkan data transaksi pada rentang tanggal (inklusif).
     */
    public function kumpulkan(Carbon $dari, Carbon $sampai): array
    {
        $dari = $dari->copy()->startOfDay();
        $sampai = $sampai->copy()->startOfDay();

        $transaksi = Transaksi::with(['items.menu', 'kasir'])
            ->whereBetween('created_at', [$dari, $sampai->copy()->endOfDay()])
            ->orderBy('created_at')
            ->get();

        // Satu baris per hari, termasuk hari tanpa transaksi.
        $perHari = [];
        foreach (CarbonPeriod::create($dari, $sampai) as $hari) {
            $perHari[$hari->toDateString()] = [
                'tanggal'    => $hari->format('d/m/Y'),
                'transaksi'  => 0,
                'terjual'    => 0,
                'pendapatan' => 0,
            ];
        }

        $daftarTransaksi = [];
        $totalTerjual = 0;
        $totalPendapatan = 0;

        foreach ($transaksi as $trx) {
            $kunci = $trx->created_at->toDateString();
            $qtyTransaksi = 0;
            $items = [];

            foreach ($trx->items as $item) {
                $qty = (int) $item->qty;
                $qtyTransaksi += $qty;

                $items[] = [
                    'nama'     => $item->menu->nama ?? 'Menu dihapus',
                    'qty'      => $qty,
                    'harga'    => (int) $item->harga_satuan,
                    'subtotal' => (int) $item->subtotal,
                ];
            }

            // Jaga-jaga: transaksi tanpa item tetap tampil satu baris.
            if (empty($items)) {
                $items[] = ['nama' => '-', 'qty' => 0, 'harga' => 0, 'subtotal' => 0];
            }

            if (isset($perHari[$kunci])) {
                $perHari[$kunci]['transaksi']++;
                $perHari[$kunci]['terjual'] += $qtyTransaksi;
                $perHari[$kunci]['pendapatan'] += (int) $trx->total;
            }

            $totalTerjual += $qtyTransaksi;
            $totalPendapatan += (int) $trx->total;

            $daftarTransaksi[] = [
                'id'        => $trx->id,
                'tanggal'   => $trx->created_at->format('d/m/Y'),
                'jam'       => $trx->created_at->format('H:i'),
                'kasir'     => $trx->kasir->name ?? '-',
                'metode'    => $trx->metode_pembayaran === 'qris' ? 'QRIS' : 'Tunai',
                'items'     => $items,
                'total'     => (int) $trx->total,
                'uang'      => (int) $trx->uang_diterima,
                'kembalian' => (int) $trx->kembalian,
            ];
        }

        $jumlah = $transaksi->count();

        return [
            'dari'      => $dari,
            'sampai'    => $sampai,
            'ringkasan' => [
                'jumlah_transaksi' => $jumlah,
                'menu_terjual'     => $totalTerjual,
                'pendapatan'       => $totalPendapatan,
                'rata_rata'        => $jumlah > 0 ? (int) round($totalPendapatan / $jumlah) : 0,
            ],
            'per_hari'  => array_values($perHari),
            'transaksi' => $daftarTransaksi,
        ];
    }

    /**
     * Kirim file .xlsx sebagai unduhan langsung.
     *
     * Pengaman:
     * 1. Buffer output yang nyasar dibuang sebelum file dikirim.
     * 2. File diverifikasi berawalan "PK" (tanda zip/xlsx valid).
     * 3. Content-Length dikirim eksplisit agar tidak terpotong proxy.
     */
    public function unduh(array $data): BinaryFileResponse
    {
        $namaFile = 'laporan-penjualan_'
            . $data['dari']->format('Y-m-d') . '_sd_'
            . $data['sampai']->format('Y-m-d') . '.xlsx';

        $path = tempnam(sys_get_temp_dir(), 'laporan-');

        if ($path === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk laporan.');
        }

        try {
            $spreadsheet = $this->buatSpreadsheet($data);

            $writer = new Xlsx($spreadsheet);
            $writer->setPreCalculateFormulas(false);
            $writer->save($path);

            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);

            clearstatcache(true, $path);

            $ukuran = filesize($path);
            $kepala = file_get_contents($path, false, null, 0, 2);

            if ($ukuran === false || $ukuran < 100 || $kepala !== 'PK') {
                throw new RuntimeException('File laporan yang dihasilkan tidak valid.');
            }

            // Buang semua output yang terlanjur tercetak (spasi, warning, dll).
            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            return response()->download($path, $namaFile, [
                'Content-Type'           => self::MIME_XLSX,
                'Content-Length'         => (string) $ukuran,
                'Cache-Control'          => 'no-store, no-cache, must-revalidate',
                'X-Content-Type-Options' => 'nosniff',
            ])->deleteFileAfterSend(true);

        } catch (\Throwable $e) {
            if (is_file($path)) {
                unlink($path);
            }

            throw $e;
        }
    }

    private function buatSpreadsheet(array $data): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();

        $this->sheetRingkasan($spreadsheet->getActiveSheet(), $data);

        $this->sheetPerHari($spreadsheet->createSheet(), $data['per_hari']);

        $this->sheetTransaksi($spreadsheet->createSheet(), $data['transaksi'], $data['ringkasan']);

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    // =====================================================
    // Sheet 1: Ringkasan
    // =====================================================
    private function sheetRingkasan(Worksheet $sheet, array $data): void
    {
        $sheet->setTitle('Ringkasan');

        $r = $data['ringkasan'];

        $this->isi($sheet, [
            ['Laporan Penjualan ' . self::NAMA_USAHA],
            ['Periode', $data['dari']->format('d/m/Y') . ' - ' . $data['sampai']->format('d/m/Y')],
            ['Dicetak pada', now()->format('d/m/Y H:i')],
            [],
            ['Jumlah transaksi', $r['jumlah_transaksi']],
            ['Item terjual', $r['menu_terjual']],
            ['Total pendapatan', $r['pendapatan']],
            ['Rata-rata per transaksi', $r['rata_rata']],
        ]);

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2:A3')->getFont()->setBold(true);
        $sheet->getStyle('A5:A8')->getFont()->setBold(true);
        $sheet->getStyle('B5:B6')->getNumberFormat()->setFormatCode(self::ANGKA);
        $sheet->getStyle('B7:B8')->getNumberFormat()->setFormatCode(self::RUPIAH);
        $sheet->getStyle('B2:B8')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getColumnDimension('A')->setWidth(28);
        $sheet->getColumnDimension('B')->setWidth(28);
    }

    // =====================================================
    // Sheet 2: Per Hari
    // =====================================================
    private function sheetPerHari(Worksheet $sheet, array $perHari): void
    {
        $sheet->setTitle('Per Hari');

        $kepala = ['Tanggal', 'Jumlah Transaksi', 'Item Terjual', 'Pendapatan'];

        $baris = array_map(
            fn ($h) => [$h['tanggal'], $h['transaksi'], $h['terjual'], $h['pendapatan']],
            $perHari
        );

        $this->isi($sheet, array_merge([$kepala], $baris));
        $this->gayaHeader($sheet, count($kepala));
        $sheet->freezePane('A2');

        $akhir = count($baris) + 1;
        if ($akhir >= 2) {
            $sheet->getStyle("B2:C{$akhir}")->getNumberFormat()->setFormatCode(self::ANGKA);
            $sheet->getStyle("D2:D{$akhir}")->getNumberFormat()->setFormatCode(self::RUPIAH);
        }

        foreach (['A' => 14, 'B' => 18, 'C' => 14, 'D' => 18] as $kolom => $lebar) {
            $sheet->getColumnDimension($kolom)->setWidth($lebar);
        }
    }

    // =====================================================
    // Sheet 3: Transaksi
    // Satu baris per menu yang dibeli. Kolom data transaksi
    // (No, ID, Tanggal, Jam, Kasir, Metode, Total Belanja,
    // Uang Diterima, Kembalian) digabung ke bawah sepanjang
    // jumlah menu.
    // =====================================================
    private function sheetTransaksi(Worksheet $sheet, array $transaksi, array $ringkasan): void
    {
        $sheet->setTitle('Transaksi');

        $kepala = [
            'No.', 'ID Transaksi', 'Tanggal', 'Jam', 'Kasir', 'Metode Pembayaran',
            'Menu', 'Jumlah', 'Harga Satuan', 'Subtotal Item',
            'Total Belanja', 'Uang Diterima', 'Kembalian',
        ];
        $jumlahKolom = count($kepala);
        $kolomAkhir = Coordinate::stringFromColumnIndex($jumlahKolom);

        $this->isi($sheet, [$kepala]);
        $this->gayaHeader($sheet, $jumlahKolom);
        $sheet->freezePane('A2');

        // Kolom yang digabung per transaksi (nomor kolom).
        $kolomGabung = [1, 2, 3, 4, 5, 6, 11, 12, 13];
        $kotakTransaksi = [];
        $baris = 2;

        foreach ($transaksi as $i => $t) {
            $awal = $baris;
            $akhir = $awal + count($t['items']) - 1;
            $kotakTransaksi[] = [$awal, $akhir];

            // Satu baris per menu.
            foreach ($t['items'] as $k => $item) {
                $b = $awal + $k;
                $this->tulis($sheet, 7, $b, $item['nama']);
                $this->tulis($sheet, 8, $b, $item['qty']);
                $this->tulis($sheet, 9, $b, $item['harga']);
                $this->tulis($sheet, 10, $b, $item['subtotal']);
            }

            // Data transaksi, ditulis di baris pertama lalu digabung ke bawah.
            $this->tulis($sheet, 1, $awal, $i + 1);
            $this->tulis($sheet, 2, $awal, $t['id']);
            $this->tulis($sheet, 3, $awal, $t['tanggal']);
            $this->tulis($sheet, 4, $awal, $t['jam']);
            $this->tulis($sheet, 5, $awal, $t['kasir']);
            $this->tulis($sheet, 6, $awal, $t['metode']);
            $this->tulis($sheet, 11, $awal, $t['total']);
            $this->tulis($sheet, 12, $awal, $t['uang']);
            $this->tulis($sheet, 13, $awal, $t['kembalian']);

            if ($akhir > $awal) {
                foreach ($kolomGabung as $kolom) {
                    $huruf = Coordinate::stringFromColumnIndex($kolom);
                    $sheet->mergeCells("{$huruf}{$awal}:{$huruf}{$akhir}");
                }
            }

            $baris = $akhir + 1;
        }

        $terakhir = $baris - 1;

        if ($terakhir >= 2) {
            // Format angka
            $sheet->getStyle("H2:H{$terakhir}")->getNumberFormat()->setFormatCode(self::ANGKA);
            $sheet->getStyle("I2:M{$terakhir}")->getNumberFormat()->setFormatCode(self::RUPIAH);

            // Rata tengah vertikal (penting untuk sel yang digabung)
            $sheet->getStyle("A2:{$kolomAkhir}{$terakhir}")
                ->getAlignment()
                ->setVertical(Alignment::VERTICAL_CENTER);

            $sheet->getStyle("A2:D{$terakhir}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->getStyle("F2:F{$terakhir}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Garis tipis di semua sel
            $sheet->getStyle("A1:{$kolomAkhir}{$terakhir}")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)
                ->getColor()
                ->setRGB(self::WARNA_GARIS);

            // Baris total periode
            $total = $terakhir + 1;

            $this->tulis($sheet, 1, $total, 'TOTAL PERIODE');
            $sheet->mergeCells("A{$total}:G{$total}");
            $this->tulis($sheet, 8, $total, $ringkasan['menu_terjual']);
            $this->tulis($sheet, 11, $total, $ringkasan['pendapatan']);

            $sheet->getStyle("A{$total}:{$kolomAkhir}{$total}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '7A4A35']],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F5E9E2'],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => self::WARNA_GARIS],
                    ],
                ],
            ]);
            $sheet->getStyle("H{$total}")->getNumberFormat()->setFormatCode(self::ANGKA);
            $sheet->getStyle("K{$total}")->getNumberFormat()->setFormatCode(self::RUPIAH);
            $sheet->getStyle("A{$total}:{$kolomAkhir}{$total}")
                ->getAlignment()
                ->setVertical(Alignment::VERTICAL_CENTER);

            // Kotak tebal tiap transaksi
            foreach ($kotakTransaksi as [$a, $b]) {
                $sheet->getStyle("A{$a}:{$kolomAkhir}{$b}")
                    ->getBorders()
                    ->getOutline()
                    ->setBorderStyle(Border::BORDER_THICK)
                    ->getColor()
                    ->setRGB('000000');
            }
        }

        $lebar = [
            'A' => 6, 'B' => 14, 'C' => 12, 'D' => 8, 'E' => 18, 'F' => 18,
            'G' => 26, 'H' => 9, 'I' => 15, 'J' => 15,
            'K' => 16, 'L' => 16, 'M' => 14,
        ];

        foreach ($lebar as $kolom => $nilai) {
            $sheet->getColumnDimension($kolom)->setWidth($nilai);
        }
    }

    // =====================================================
    // Pembantu
    // =====================================================

    /**
     * Tulis satu sel. Teks ditulis sebagai string murni agar
     * tidak dibaca sebagai rumus.
     */
    private function tulis(Worksheet $sheet, int $kolom, int $baris, mixed $nilai): void
    {
        $koordinat = [$kolom, $baris];

        if (is_string($nilai)) {
            $sheet->setCellValueExplicit($koordinat, $nilai, DataType::TYPE_STRING);
        } else {
            $sheet->setCellValue($koordinat, $nilai);
        }
    }

    /**
     * Tulis baris dan kolom ke sheet mulai dari A1.
     */
    private function isi(Worksheet $sheet, array $baris): void
    {
        foreach ($baris as $r => $kolom) {
            foreach (array_values($kolom) as $c => $nilai) {
                $this->tulis($sheet, $c + 1, $r + 1, $nilai);
            }
        }
    }

    /**
     * Baris judul tabel berwarna coklat muda.
     */
    private function gayaHeader(Worksheet $sheet, int $jumlahKolom): void
    {
        $kolomAkhir = Coordinate::stringFromColumnIndex($jumlahKolom);

        $sheet->getStyle("A1:{$kolomAkhir}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '7A4A35']],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F5E9E2'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(24);
    }
}