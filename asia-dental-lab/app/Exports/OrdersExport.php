<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class OrdersExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    public function __construct(
        private array $data,
        private string $type
    ) {}

    public function title(): string
    {
        return match ($this->type) {
            'orders_masuk'   => 'Order Masuk',
            'orders_keluar'  => 'Order Keluar',
            'orders_selesai' => 'Order Selesai',
            'pengiriman'     => 'Pengiriman',
            'penerimaan'     => 'Penerimaan',
            'keterlambatan'  => 'Keterlambatan',
            default          => 'Laporan',
        };
    }

    public function collection()
    {
        if (isset($this->data['orders'])) {
            return $this->data['orders']->map(fn($order) => [
                $order->order_number,
                $order->order_date->format('d/m/Y'),
                $order->patient_name,
                $order->doctor->name,
                $order->clinic->name,
                $order->product_type_label,
                $order->shade ?? '-',
                $order->quantity,
                $order->deadline->format('d/m/Y'),
                $order->priority === 'urgent' ? 'URGENT' : 'Normal',
                $order->status_label,
                $order->price ? 'Rp ' . number_format($order->price, 0, ',', '.') : '-',
            ]);
        }

        if (isset($this->data['shipments'])) {
            return $this->data['shipments']->map(fn($s) => [
                $s->shipment_number,
                $s->order->order_number,
                $s->order->clinic->name,
                $s->courier,
                $s->tracking_number ?? '-',
                $s->shipped_date->format('d/m/Y'),
                $s->status_label,
            ]);
        }

        if (isset($this->data['verifications'])) {
            return $this->data['verifications']->map(fn($v) => [
                $v->order->order_number,
                $v->order->patient_name,
                $v->order->clinic->name,
                $v->received_by,
                $v->received_date->format('d/m/Y'),
                $v->condition_label,
                $v->notes ?? '-',
            ]);
        }

        return collect();
    }

    public function headings(): array
    {
        if (isset($this->data['orders'])) {
            return ['No. Order', 'Tgl Order', 'Pasien', 'Dokter', 'Klinik', 'Jenis', 'Shade', 'Qty', 'Deadline', 'Prioritas', 'Status', 'Harga'];
        }
        if (isset($this->data['shipments'])) {
            return ['No. Pengiriman', 'No. Order', 'Klinik', 'Kurir', 'No. Resi', 'Tgl Kirim', 'Status'];
        }
        if (isset($this->data['verifications'])) {
            return ['No. Order', 'Pasien', 'Klinik', 'Diterima Oleh', 'Tgl Terima', 'Kondisi', 'Catatan'];
        }
        return [];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'    => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1565C0']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
