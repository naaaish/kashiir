<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, kategori, harga]
        $data = [
            ['Nasi Putih',            'nasi',    3000],

            ['Ayam Goreng',           'lauk',    8000],
            ['Ayam Bakar',            'lauk',    8000],
            ['Pepes Ayam',            'lauk',    6000],
            ['Pepes Bandeng Presto',  'lauk',    9000],
            ['Pepes Jamur',           'lauk',    5000],
            ['Pepes Tahu',            'lauk',    2500],
            ['Sop Ayam',              'lauk',    5000],
            ['Sayur Asem',            'lauk',    3000],
            ['Sayur Lodeh',           'lauk',    3000],
            ['Perkedel',              'lauk',    2000],
            ['Terong Balado',         'lauk',    3000],
            ['Kentang Balado',        'lauk',    3000],
            ['Oreg Tempe Manis',      'lauk',    3000],
            ['Oreg Tempe Basah',      'lauk',    3000],
            ['Bandeng Goreng',        'lauk',    7000],
            ['Pudding',               'lauk',    2500],

            ['Es Nutrisari',          'minuman', 5000],
            ['Aqua',                  'minuman', 4000],
            ['Es Teh Manis',          'minuman', 3000],
        ];

        foreach ($data as [$nama, $kategori, $harga]) {
            Menu::updateOrCreate(
                ['nama' => $nama],
                [
                    'kategori' => $kategori,
                    'harga' => $harga,
                    'gambar' => null,
                    'tersedia' => true,
                ]
            );
        }
    }
}