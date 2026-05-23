<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderTracking;
use App\Models\Shipment;
use App\Models\DeliveryVerification;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $productTypes = ['crown', 'bridge', 'full_denture', 'partial_denture', 'veneer', 'implant'];
        $shades = ['A1', 'A2', 'A3', 'B1', 'B2', 'C1', 'C2', 'D2'];
        $priorities = ['normal', 'normal', 'normal', 'urgent'];

        $statuses = [
            'menunggu', 'diproses', 'finishing',
            'siap_dikirim', 'sudah_dikirim', 'sudah_diterima',
        ];

        $patients = [
            'Ahmad Fauzi', 'Budi Santoso', 'Citra Dewi', 'Dani Prasetyo', 'Eka Putri',
            'Fahmi Rahman', 'Gita Sari', 'Hendra Wijaya', 'Indah Lestari', 'Joko Susilo',
            'Kartini Wulandari', 'Lukman Hakim', 'Maya Anggraeni', 'Nanda Kusuma',
            'Odi Pratama', 'Putri Rahayu', 'Qori Hidayat', 'Rini Setiawati',
            'Sandi Nugroho', 'Tari Wahyuni', 'Umar Abdullah', 'Vina Marlina',
            'Wahyu Hartono', 'Xian Lie', 'Yanti Puspita', 'Zulfa Amira',
        ];

        $notes = [
            'Shade sesuai permintaan pasien',
            'Perhatikan kontur gingival',
            'Metal free, full ceramic',
            'Perlu fitting sebelum final glazing',
            'Minta dikirim sebelum deadline',
            null, null, null,
        ];

        $doctorClinicMap = [
            1 => [1, 2, 3],
            2 => [4, 5],
            3 => [6, 7, 8],
            4 => [9, 10],
            5 => [11, 12],
        ];

        $orderDate = Carbon::now()->subDays(60);

        for ($i = 1; $i <= 50; $i++) {
            $clinicId  = rand(1, 5);
            $doctorIds = $doctorClinicMap[$clinicId];
            $doctorId  = $doctorIds[array_rand($doctorIds)];
            $priority  = $priorities[array_rand($priorities)];
            $productType = $productTypes[array_rand($productTypes)];
            $status    = $statuses[array_rand($statuses)];
            $orderDate = Carbon::now()->subDays(rand(1, 55));
            $deadline  = $orderDate->copy()->addDays(rand(5, 14));

            $orderNumber = 'ADL-' . $orderDate->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT);

            $order = Order::create([
                'order_number'   => $orderNumber,
                'clinic_id'      => $clinicId,
                'doctor_id'      => $doctorId,
                'patient_name'   => $patients[array_rand($patients)],
                'product_type'   => $productType,
                'shade'          => $shades[array_rand($shades)],
                'quantity'       => rand(1, 3),
                'teeth_positions'=> implode(',', array_unique([rand(11, 27), rand(31, 47), rand(11, 27)])),
                'special_notes'  => $notes[array_rand($notes)],
                'order_date'     => $orderDate->toDateString(),
                'deadline'       => $deadline->toDateString(),
                'priority'       => $priority,
                'status'         => $status,
                'price'          => rand(300, 1500) * 1000,
                'created_by'     => rand(1, 4),
                'started_at'     => in_array($status, ['diproses','finishing','siap_dikirim','sudah_dikirim','sudah_diterima']) ? $orderDate->copy()->addDays(1) : null,
                'finished_at'    => in_array($status, ['siap_dikirim','sudah_dikirim','sudah_diterima']) ? $orderDate->copy()->addDays(3) : null,
                'shipped_at'     => in_array($status, ['sudah_dikirim','sudah_diterima']) ? $orderDate->copy()->addDays(4) : null,
                'received_at'    => $status === 'sudah_diterima' ? $orderDate->copy()->addDays(5) : null,
            ]);

            // Add tracking entries
            OrderTracking::create([
                'order_id'     => $order->id,
                'status'       => 'menunggu',
                'status_label' => 'Menunggu',
                'notes'        => 'Order baru diterima dari klinik',
                'updated_by'   => 1,
                'created_at'   => $orderDate,
            ]);

            if (in_array($status, ['diproses', 'finishing', 'siap_dikirim', 'sudah_dikirim', 'sudah_diterima'])) {
                OrderTracking::create([
                    'order_id'     => $order->id,
                    'status'       => 'diproses',
                    'status_label' => 'Diproses',
                    'notes'        => 'Mulai proses pengerjaan',
                    'updated_by'   => rand(3, 4),
                    'created_at'   => $orderDate->copy()->addDay(),
                ]);
            }

            if (in_array($status, ['finishing', 'siap_dikirim', 'sudah_dikirim', 'sudah_diterima'])) {
                OrderTracking::create([
                    'order_id'     => $order->id,
                    'status'       => 'finishing',
                    'status_label' => 'Finishing',
                    'notes'        => 'Tahap finishing dan quality control',
                    'updated_by'   => rand(3, 4),
                    'created_at'   => $orderDate->copy()->addDays(2),
                ]);
            }

            if (in_array($status, ['siap_dikirim', 'sudah_dikirim', 'sudah_diterima'])) {
                OrderTracking::create([
                    'order_id'     => $order->id,
                    'status'       => 'siap_dikirim',
                    'status_label' => 'Siap Dikirim',
                    'notes'        => 'Model sudah selesai dan siap dikirim ke klinik',
                    'updated_by'   => rand(3, 4),
                    'created_at'   => $orderDate->copy()->addDays(3),
                ]);
            }

            if (in_array($status, ['sudah_dikirim', 'sudah_diterima'])) {
                $couriers = ['JNE', 'J&T Express', 'SiCepat', 'AnterAja', 'Kurir Internal'];
                $courier  = $couriers[array_rand($couriers)];
                $shipNum  = 'SHP-' . $orderDate->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT);

                $shipment = Shipment::create([
                    'shipment_number' => $shipNum,
                    'order_id'        => $order->id,
                    'courier'         => $courier,
                    'tracking_number' => strtoupper(substr($courier, 0, 3)) . rand(100000, 999999),
                    'shipped_date'    => $orderDate->copy()->addDays(4)->toDateString(),
                    'shipped_by'      => 5,
                    'status'          => $status === 'sudah_diterima' ? 'delivered' : 'in_transit',
                    'notes'           => 'Paket dikemas dengan baik',
                ]);

                OrderTracking::create([
                    'order_id'     => $order->id,
                    'status'       => 'sudah_dikirim',
                    'status_label' => 'Sudah Dikirim',
                    'notes'        => "Dikirim via {$courier}",
                    'updated_by'   => 5,
                    'created_at'   => $orderDate->copy()->addDays(4),
                ]);

                if ($status === 'sudah_diterima') {
                    DeliveryVerification::create([
                        'shipment_id'   => $shipment->id,
                        'order_id'      => $order->id,
                        'received_by'   => 'Resepsionis Klinik',
                        'received_date' => $orderDate->copy()->addDays(5)->toDateString(),
                        'condition'     => 'good',
                        'notes'         => 'Paket diterima dalam kondisi baik',
                        'verified_ip'   => '127.0.0.1',
                        'verified_by'   => 1,
                    ]);

                    OrderTracking::create([
                        'order_id'     => $order->id,
                        'status'       => 'sudah_diterima',
                        'status_label' => 'Sudah Diterima',
                        'notes'        => 'Penerimaan dikonfirmasi oleh klinik',
                        'updated_by'   => 1,
                        'created_at'   => $orderDate->copy()->addDays(5),
                    ]);
                }
            }
        }
    }
}
