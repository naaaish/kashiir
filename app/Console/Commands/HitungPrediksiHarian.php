<?php

namespace App\Console\Commands;

use App\Models\Menu;
use App\Models\Prediksi;
use App\Services\SmaPrediksiService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Console\Command;

class HitungPrediksiHarian extends Command
{
    protected $signature = 'prediksi:hitung-harian
                            {--dari= : Tanggal awal prediksi}
                            {--sampai= : Tanggal akhir prediksi}';

    protected $description = 'Menghitung dan menyimpan prediksi permintaan menu';

    public function handle(SmaPrediksiService $sma): int
    {
        // Jika tidak ada rentang tanggal, hitung prediksi untuk besok.
        $dari = $this->option('dari')
            ? Carbon::parse($this->option('dari'))->startOfDay()
            : today()->addDay();

        $sampai = $this->option('sampai')
            ? Carbon::parse($this->option('sampai'))->startOfDay()
            : $dari->copy();

        if ($sampai->lt($dari)) {
            $this->error('Tanggal akhir tidak boleh sebelum tanggal awal.');
            return self::FAILURE;
        }

        $lauk = Menu::where('kategori', 'lauk')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        $disimpan = 0;
        $belumCukup = 0;

        foreach (CarbonPeriod::create($dari, $sampai) as $tanggal) {
            foreach ($lauk as $menu) {
                $nilai = $sma->sma($menu->id, $tanggal);

                if ($nilai === null) {
                    $belumCukup++;
                    continue;
                }

                // Perbarui jika sudah ada, buat baru jika belum ada.
                Prediksi::updateOrCreate(
                    [
                        'menu_id' => $menu->id,
                        'tanggal' => $tanggal->toDateString(),
                    ],
                    [
                        'jumlah_prediksi' => (int) round($nilai),
                    ]
                );

                $disimpan++;
            }
        }

        $this->info(
            "Prediksi tanggal {$dari->toDateString()} sampai {$sampai->toDateString()} selesai."
        );
        $this->info("Berhasil disimpan/diperbarui: {$disimpan} data.");
        $this->info("Data belum cukup: {$belumCukup} data.");

        return self::SUCCESS;
    }
}
