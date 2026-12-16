<?php

namespace App\Services;

use App\Models\Transaksi;
use Carbon\Carbon;

/**
 * Perhitungan Simple Moving Average (SMA) periode 7 hari untuk menu lauk.
 *
 * Prediksi untuk tanggal T = rata-rata penjualan harian 7 hari sebelum T.
 *  - Prediksi hari ini : rata-rata 7 hari yang berakhir kemarin.
 *  - Prediksi besok    : rata-rata 7 hari yang berakhir hari ini
 *                        (penjualan hari ini ikut dihitung, jadi nilainya
 *                        bergerak mengikuti transaksi yang masuk).
 *
 * Data dianggap belum cukup jika riwayat penjualan menu itu kurang dari
 * 7 hari (dihitung sejak tanggal penjualan pertamanya).
 */
class SmaPrediksiService
{
    public const PERIODE = 7;

    /**
     * Jumlah terjual hari ini per menu, bentuk [menu_id => qty].
     */
    public function aktualHariIni(): array
    {
        $aktual = [];

        Transaksi::with('items')
            ->whereDate('created_at', today())
            ->get()
            ->each(function ($transaksi) use (&$aktual) {
                foreach ($transaksi->items as $item) {
                    $aktual[$item->menu_id] = ($aktual[$item->menu_id] ?? 0) + (int) $item->qty;
                }
            });

        return $aktual;
    }

    /**
     * Jumlah terjual per tanggal untuk satu menu (rentang inklusif),
     * bentuk ['Y-m-d' => qty]. Hari tanpa penjualan bernilai 0.
     */
    public function penjualanHarian(string $menuId, Carbon $dari, Carbon $sampai): array // ID STRING: sebelumnya int
    {
        $hasil = [];

        for ($t = $dari->copy(); $t->lte($sampai); $t->addDay()) {
            $hasil[$t->toDateString()] = 0;
        }

        Transaksi::with(['items' => fn ($q) => $q->where('menu_id', $menuId)])
            ->whereHas('items', fn ($q) => $q->where('menu_id', $menuId))
            ->whereBetween('created_at', [
                $dari->copy()->startOfDay(),
                $sampai->copy()->endOfDay(),
            ])
            ->get()
            ->each(function ($transaksi) use (&$hasil) {
                $tanggal = $transaksi->created_at->toDateString();

                foreach ($transaksi->items as $item) {
                    $hasil[$tanggal] += (int) $item->qty;
                }
            });

        return $hasil;
    }

    /**
     * Jumlah hari riwayat penjualan menu, dari penjualan pertama sampai $sampai.
     */
    public function hariData(string $menuId, Carbon $sampai): int // ID STRING: sebelumnya int
    {
        $pertama = Transaksi::whereHas('items', fn ($q) => $q->where('menu_id', $menuId))
            ->min('created_at');

        if (! $pertama) {
            return 0;
        }

        $mulai = Carbon::parse($pertama)->startOfDay();
        $akhir = $sampai->copy()->startOfDay();

        if ($mulai->gt($akhir)) {
            return 0;
        }

        return (int) $mulai->diffInDays($akhir) + 1;
    }

    /**
     * Apakah riwayat menu cukup (>= 7 hari) untuk memprediksi tanggal target.
     */
    public function cukup(string $menuId, Carbon $target): bool
    {
        if ($target->copy()->startOfDay()->gt(today()->addDay())) {
            return false;
        }

        $akhirJendela = $target->copy()
            ->subDay()
            ->startOfDay();

        return $this->hariData(
            $menuId,
            $akhirJendela
        ) >= self::PERIODE;
    }
    /**
     * Prediksi SMA untuk tanggal target, atau null jika data belum cukup.
     */
    public function sma(string $menuId, Carbon $target): ?float // ID STRING: sebelumnya int
    {
        if (! $this->cukup($menuId, $target)) {
            return null;
        }

        $akhir = $target->copy()->subDay()->startOfDay();

        $awal = $akhir->copy()
            ->subDays(self::PERIODE - 1);

        $harian = $this->penjualanHarian(
            $menuId,
            $awal,
            $akhir
        );

        return array_sum($harian) / self::PERIODE;
    }
}