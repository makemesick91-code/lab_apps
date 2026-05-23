<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'      => 'Administrator',
                'email'     => 'admin@asiadentallab.com',
                'password'  => Hash::make('password'),
                'role'      => 'admin',
                'is_active' => true,
                'phone'     => '081200000001',
            ],
            [
                'name'      => 'Manajer Produksi',
                'email'     => 'manajemen@asiadentallab.com',
                'password'  => Hash::make('password'),
                'role'      => 'manajemen',
                'is_active' => true,
                'phone'     => '081200000002',
            ],
            [
                'name'      => 'Agus Teknisi',
                'email'     => 'produksi1@asiadentallab.com',
                'password'  => Hash::make('password'),
                'role'      => 'staff_produksi',
                'is_active' => true,
                'phone'     => '081200000003',
            ],
            [
                'name'      => 'Sari Teknisi',
                'email'     => 'produksi2@asiadentallab.com',
                'password'  => Hash::make('password'),
                'role'      => 'staff_produksi',
                'is_active' => true,
                'phone'     => '081200000004',
            ],
            [
                'name'      => 'Rudi Pengiriman',
                'email'     => 'pengiriman@asiadentallab.com',
                'password'  => Hash::make('password'),
                'role'      => 'staff_pengiriman',
                'is_active' => true,
                'phone'     => '081200000005',
            ],
            [
                'name'      => 'Klinik Senyum Sehat',
                'email'     => 'klinik1@klinik.com',
                'password'  => Hash::make('password'),
                'role'      => 'klinik',
                'clinic_id' => 1,
                'is_active' => true,
                'phone'     => '081200000006',
            ],
            [
                'name'      => 'Klinik Dental Prima',
                'email'     => 'klinik2@klinik.com',
                'password'  => Hash::make('password'),
                'role'      => 'klinik',
                'clinic_id' => 2,
                'is_active' => true,
                'phone'     => '081200000007',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
