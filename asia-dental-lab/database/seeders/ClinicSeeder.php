<?php

namespace Database\Seeders;

use App\Models\Clinic;
use Illuminate\Database\Seeder;

class ClinicSeeder extends Seeder
{
    public function run(): void
    {
        $clinics = [
            [
                'code'           => 'KLN-001',
                'name'           => 'Klinik Gigi Senyum Sehat',
                'address'        => 'Jl. Sudirman No. 45',
                'city'           => 'Jakarta Selatan',
                'province'       => 'DKI Jakarta',
                'phone'          => '021-5551234',
                'email'          => 'info@senyumsehat.com',
                'contact_person' => 'Dr. Andi Wijaya',
                'contact_phone'  => '081234567890',
                'is_active'      => true,
            ],
            [
                'code'           => 'KLN-002',
                'name'           => 'Klinik Dental Prima',
                'address'        => 'Jl. Gatot Subroto No. 12',
                'city'           => 'Bandung',
                'province'       => 'Jawa Barat',
                'phone'          => '022-7771234',
                'email'          => 'dental.prima@gmail.com',
                'contact_person' => 'Siti Rahayu',
                'contact_phone'  => '082345678901',
                'is_active'      => true,
            ],
            [
                'code'           => 'KLN-003',
                'name'           => 'Rumah Sakit Gigi & Mulut Bunda',
                'address'        => 'Jl. Ahmad Yani No. 88',
                'city'           => 'Surabaya',
                'province'       => 'Jawa Timur',
                'phone'          => '031-8882345',
                'email'          => 'rsgm.bunda@mail.com',
                'contact_person' => 'drg. Hendra Kusuma',
                'contact_phone'  => '083456789012',
                'is_active'      => true,
            ],
            [
                'code'           => 'KLN-004',
                'name'           => 'Klinik Gigi Mutiara Indah',
                'address'        => 'Jl. Diponegoro No. 30',
                'city'           => 'Yogyakarta',
                'province'       => 'DI Yogyakarta',
                'phone'          => '0274-555678',
                'email'          => 'mutiara.indah@clinic.id',
                'contact_person' => 'Budi Santoso',
                'contact_phone'  => '084567890123',
                'is_active'      => true,
            ],
            [
                'code'           => 'KLN-005',
                'name'           => 'Pro Dental Center',
                'address'        => 'Jl. Pemuda No. 15',
                'city'           => 'Semarang',
                'province'       => 'Jawa Tengah',
                'phone'          => '024-4443456',
                'email'          => 'prodentalcenter@gmail.com',
                'contact_person' => 'Dewi Lestari',
                'contact_phone'  => '085678901234',
                'is_active'      => true,
            ],
        ];

        foreach ($clinics as $clinic) {
            Clinic::create($clinic);
        }
    }
}
