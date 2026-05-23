<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            // Klinik 1 - Jakarta
            ['code' => 'DRG-001', 'name' => 'drg. Andi Wijaya, Sp.Pros', 'clinic_id' => 1, 'specialization' => 'Prostodontist', 'phone' => '081234567890', 'email' => 'andi.wijaya@mail.com', 'is_active' => true],
            ['code' => 'DRG-002', 'name' => 'drg. Maya Kusuma', 'clinic_id' => 1, 'specialization' => 'Gigi Umum', 'phone' => '081298765432', 'is_active' => true],
            ['code' => 'DRG-003', 'name' => 'drg. Rizki Pratama, Sp.Ort', 'clinic_id' => 1, 'specialization' => 'Ortodontis', 'phone' => '081311112222', 'is_active' => true],

            // Klinik 2 - Bandung
            ['code' => 'DRG-004', 'name' => 'drg. Siti Rahayu, Sp.Pros', 'clinic_id' => 2, 'specialization' => 'Prostodontist', 'phone' => '082345678901', 'email' => 'siti.rahayu@mail.com', 'is_active' => true],
            ['code' => 'DRG-005', 'name' => 'drg. Budi Hartono', 'clinic_id' => 2, 'specialization' => 'Gigi Umum', 'phone' => '082399887766', 'is_active' => true],

            // Klinik 3 - Surabaya
            ['code' => 'DRG-006', 'name' => 'drg. Hendra Kusuma, Sp.Pros', 'clinic_id' => 3, 'specialization' => 'Prostodontist', 'phone' => '083456789012', 'email' => 'hendra.k@mail.com', 'is_active' => true],
            ['code' => 'DRG-007', 'name' => 'drg. Putri Andini', 'clinic_id' => 3, 'specialization' => 'Gigi Umum', 'phone' => '083412345678', 'is_active' => true],
            ['code' => 'DRG-008', 'name' => 'drg. Fajar Nugroho, Sp.BM', 'clinic_id' => 3, 'specialization' => 'Bedah Mulut', 'phone' => '083477889900', 'is_active' => true],

            // Klinik 4 - Yogyakarta
            ['code' => 'DRG-009', 'name' => 'drg. Budi Santoso', 'clinic_id' => 4, 'specialization' => 'Gigi Umum', 'phone' => '084567890123', 'is_active' => true],
            ['code' => 'DRG-010', 'name' => 'drg. Laila Wulandari, Sp.Pros', 'clinic_id' => 4, 'specialization' => 'Prostodontist', 'phone' => '084511223344', 'is_active' => true],

            // Klinik 5 - Semarang
            ['code' => 'DRG-011', 'name' => 'drg. Dewi Lestari', 'clinic_id' => 5, 'specialization' => 'Gigi Umum', 'phone' => '085678901234', 'is_active' => true],
            ['code' => 'DRG-012', 'name' => 'drg. Ahmad Fauzi, Sp.Pros', 'clinic_id' => 5, 'specialization' => 'Prostodontist', 'phone' => '085622334455', 'is_active' => true],
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }
    }
}
