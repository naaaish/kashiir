<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Prediksi;
use Illuminate\Database\Seeder;

class PrediksiSeeder extends Seeder
{
    /**
     * Prediksi DUMMY hari ini saja (hari ke-1), memakai rumus sederhana.
     * Hanya menu lauk. Nanti diganti hasil perhitungan SMA di tabel yang sama.
     */
    public function run(): void
    {
        $lauk = Menu::where('kategori', 'lauk')->get();

        foreach ($lauk as $menu) {
            // Id menu berformat M1, M2, dst. Ambil angkanya saja.
            $nomor = (int) substr($menu->id, 1);

            Prediksi::updateOrCreate(
                ['menu_id' => $menu->id, 'tanggal' => today()->toDateString()],
                ['jumlah_prediksi' => 8 + (($nomor * 5) % 15)]
            );
        }
    }
}