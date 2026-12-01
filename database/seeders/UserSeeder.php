<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'owner'],
            [
                'name'     => 'Pemilik Rumah Makan',
                'email'    => 'owner@rumahmakan.test',
                'password' => Hash::make('owner123'),
                'role'     => 'owner',
            ]
        );

        User::updateOrCreate(
            ['username' => 'kasir1'],
            [
                'name'     => 'Kasir A',
                'email'    => 'kasir1@rumahmakan.test',
                'password' => Hash::make('kasir123'),
                'role'     => 'kasir',
            ]
        );
    }
}