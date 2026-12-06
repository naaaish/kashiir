<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
use App\Models\Prediksi;
use App\Services\SmaPrediksiService;
use App\Services\LaporanPenjualanService;
use Illuminate\Support\Facades\Auth;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $hariIni = Carbon::today();

        // Ringkasan penjualan hari ini
        $ringkasan = [
            'jumlah_pesanan' => Transaksi::whereDate(
                'created_at',
                $hariIni
            )->count(),

            'pendapatan' => Transaksi::whereDate(
                'created_at',
                $hariIni
            )->sum('total'),

            'menu_terjual' => TransaksiItem::whereHas(
                'transaksi',
                function ($query) use ($hariIni) {
                    $query->whereDate('created_at', $hariIni);
                }
            )->sum('qty'),
        ];

        // Lima menu terlaris hari ini
        $menuTerlaris = TransaksiItem::select(
                'menu_id',
                DB::raw('SUM(qty) as terjual')
            )
            ->whereHas('transaksi', function ($query) use ($hariIni) {
                $query->whereDate('created_at', $hariIni);
            })
            ->groupBy('menu_id')
            ->orderByDesc('terjual')
            ->with('menu')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'nama' => $item->menu->nama
                        ?? 'Menu tidak tersedia',
                    'terjual' => (int) $item->terjual,
                ];
            });

        return view('owner.home', compact(
            'ringkasan',
            'menuTerlaris'
        ));
    }

    public function unduhLaporan(Request $request, LaporanPenjualanService $laporan)
    {
        $request->validate([
            'dari_tanggal'   => ['required', 'date'],
            'sampai_tanggal' => ['required', 'date', 'after_or_equal:dari_tanggal'],
        ], [
            'dari_tanggal.required'            => 'Tanggal awal wajib diisi.',
            'dari_tanggal.date'                => 'Tanggal awal tidak valid.',
            'sampai_tanggal.required'          => 'Tanggal akhir wajib diisi.',
            'sampai_tanggal.date'              => 'Tanggal akhir tidak valid.',
            'sampai_tanggal.after_or_equal'    => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);
    
        $dari = Carbon::parse($request->input('dari_tanggal'));
        $sampai = Carbon::parse($request->input('sampai_tanggal'));
    
        // Batasi rentang agar file tidak terlalu besar.
        if ($dari->diffInDays($sampai) > 366) {
            return back()
                ->withInput()
                ->withErrors(['sampai_tanggal' => 'Rentang laporan maksimal 1 tahun.']);
        }
    
        $data = $laporan->kumpulkan($dari, $sampai);
    
        if ($data['ringkasan']['jumlah_transaksi'] === 0) {
            return back()
                ->withInput()
                ->with('info', 'Tidak ada transaksi pada periode yang dipilih.');
        }
    
        return $laporan->unduh($data);
    }


    public function prediksi()
    {
        return view('owner.prediksi');
    }
    


    public function dataPrediksi(SmaPrediksiService $sma)
    {
        $hariIni = today();
        $besok = today()->addDay();

        $lauk = Menu::where('kategori', 'lauk')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        // Hitung dan simpan prediksi hari ini.
        foreach ($lauk as $menu) {
            if (! $sma->cukup($menu->id, $hariIni)) {
                continue;
            }

            $nilaiPrediksi = $sma->sma($menu->id, $hariIni);

            if ($nilaiPrediksi === null) {
                continue;
            }

            Prediksi::updateOrCreate(
                [
                    'menu_id' => $menu->id,
                    'tanggal' => $hariIni->toDateString(),
                ],
                [
                    'jumlah_prediksi' => (int) round($nilaiPrediksi),
                ]
            );
        }

        // Ambil prediksi hari ini yang sudah disimpan.
        $tersimpan = Prediksi::whereDate('tanggal', $hariIni)
            ->pluck('jumlah_prediksi', 'menu_id');

        $aktual = $sma->aktualHariIni();

        return response()->json([
            'tanggal'    => $hariIni->format('d/m/Y'),
            'diperbarui' => now()->format('H:i:s'),

            'menu' => $lauk->map(function ($menu) use (
                $sma, $aktual, $tersimpan, $hariIni, $besok
            ) {
                // Prediksi besok dihitung ulang mengikuti penjualan hari ini.
                $prediksiBesok = $sma->sma($menu->id, $besok);

                return [
                    'nama' => $menu->nama,

                    'prediksi_hari_ini' => $tersimpan->has($menu->id)
                        ? (int) $tersimpan[$menu->id]
                        : null,

                    'cukup_hari_ini' => $sma->cukup($menu->id, $hariIni),

                    'aktual' => (int) ($aktual[$menu->id] ?? 0),

                    'prediksi_besok' => $prediksiBesok === null
                        ? null
                        : (int) round($prediksiBesok),
                ];
            })->values(),
        ]);
    }


    public function importTransaksi(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ], [
            'file.required' => 'File CSV wajib dipilih.',
            'file.mimes'    => 'File harus berformat CSV.',
            'file.max'      => 'Ukuran file maksimal 2MB.',
            'file.file'     => 'File tidak valid.',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');

        // Excel Indonesia sering menyimpan CSV dengan pemisah ";".
        $baris = fgets($handle);
        $baris = preg_replace('/^\xEF\xBB\xBF/', '', $baris); // buang BOM
        $pemisah = substr_count($baris, ';') > substr_count($baris, ',') ? ';' : ',';
        $header = array_map(fn ($h) => strtolower(trim($h)), str_getcsv($baris, $pemisah));

        if ($header !== ['tanggal', 'menu', 'qty']) {
            return back()->withErrors(['file' => 'Header harus persis: tanggal, menu, qty.']);
        }

        $menuByNama = Menu::all()->keyBy(fn ($m) => mb_strtolower(trim($m->nama)));
        $perTanggal = [];
        $error = [];
        $no = 1;

        while (($row = fgetcsv($handle, 0, $pemisah)) !== false) {
            $no++;
            if (count(array_filter($row, fn ($v) => trim($v) !== '')) === 0) continue;

            [$tgl, $namaMenu, $qty] = array_pad($row, 3, '');

            try {
                $tanggal = Carbon::createFromFormat('Y-m-d', trim($tgl))->toDateString();
            } catch (\Throwable $e) {
                $error[] = "Baris $no: tanggal \"$tgl\" tidak valid (format Y-m-d).";
                continue;
            }

            $menu = $menuByNama->get(mb_strtolower(trim($namaMenu)));
            if (! $menu) {
                $error[] = "Baris $no: menu \"$namaMenu\" tidak ditemukan.";
                continue;
            }

            if (! ctype_digit(trim($qty)) || (int) $qty < 1) {
                $error[] = "Baris $no: qty harus bilangan bulat > 0.";
                continue;
            }

            $perTanggal[$tanggal][$menu->id] = ($perTanggal[$tanggal][$menu->id] ?? 0) + (int) $qty;
        }
        fclose($handle);

        // Semua atau tidak sama sekali: kalau ada baris salah, tidak ada yang disimpan.
        if ($error) {
            return back()->withErrors(['file' => implode("\n", array_slice($error, 0, 10))]);
        }

        DB::transaction(function () use ($perTanggal, $menuByNama) {
            $menuById = $menuByNama->keyBy('id');

            foreach ($perTanggal as $tanggal => $items) {
                $total = 0;
                $rows = [];

                foreach ($items as $menuId => $qty) {
                    $harga = (int) $menuById[$menuId]->harga;  
                    $rows[] = [
                        'menu_id' => $menuId,
                        'harga_satuan' => $harga,
                        'qty' => $qty,
                        'subtotal' => $harga * $qty,
                    ];
                    $total += $harga * $qty;
                }

                $trx = new Transaksi([
                    'kasir_id' => Auth::id(),
                    'metode_pembayaran' => 'tunai',            
                    'total' => $total,
                    'uang_diterima' => $total,
                    'kembalian' => 0,
                ]);
                $waktu = Carbon::parse($tanggal)->setTime(12, 0);
                $trx->created_at = $waktu;
                $trx->updated_at = $waktu;
                $trx->save();

                $trx->items()->createMany($rows);
            }
        });

        return back()->with('info', count($perTanggal) . ' hari transaksi berhasil diimpor.');
    }
    

    public function dataGrafik(SmaPrediksiService $sma)
    {
        $hariIni = today();

        // Menu lauk saja.
        $lauk = Menu::where('kategori', 'lauk')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        // Jumlah penjualan aktual hari ini.
        $aktual = [];

        Transaksi::with('items')
            ->whereDate('created_at', $hariIni)
            ->get()
            ->each(function ($transaksi) use (&$aktual) {
                foreach ($transaksi->items as $item) {
                    $aktual[$item->menu_id] =
                        ($aktual[$item->menu_id] ?? 0) + (int) $item->qty;
                }
            });

        return response()->json([
            'tanggal'    => $hariIni->format('d/m/Y'),
            'diperbarui' => now()->format('H:i:s'),
            'menu'       => $lauk->map(function ($menu) use ($aktual, $sma, $hariIni) {

                // Prediksi hari ini dihitung dari tujuh hari sebelumnya.
                $nilaiPrediksi = $sma->sma($menu->id, $hariIni);

                return [
                    'nama'     => $menu->nama,
                    'aktual'   => (int) ($aktual[$menu->id] ?? 0),
                    'prediksi' => $nilaiPrediksi === null
                        ? null
                        : (int) round($nilaiPrediksi),
                ];
            })->values(),
        ]);
    }

}
