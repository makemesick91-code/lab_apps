<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shipment;
use App\Models\DeliveryVerification;
use App\Models\Clinic;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'orders_masuk');
        $clinics = Clinic::where('is_active', true)->orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();

        $data = $this->getData($request, $type);

        return view('reports.index', compact('data', 'type', 'clinics', 'doctors'));
    }

    private function getData(Request $request, string $type): array
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo   = $request->get('date_to', now()->toDateString());

        $query = Order::with(['clinic', 'doctor', 'shipment', 'verification'])
            ->whereBetween('order_date', [$dateFrom, $dateTo]);

        if ($request->filled('clinic_id')) {
            $query->where('clinic_id', $request->clinic_id);
        }
        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }
        if ($request->filled('product_type')) {
            $query->where('product_type', $request->product_type);
        }

        return match ($type) {
            'orders_masuk'    => ['orders' => $query->orderBy('order_date')->paginate(50)->appends($request->query()), 'title' => 'Laporan Order Masuk'],
            'orders_keluar'   => ['orders' => $query->whereIn('status', ['siap_dikirim', 'sudah_dikirim', 'sudah_diterima'])->orderBy('finished_at')->paginate(50)->appends($request->query()), 'title' => 'Laporan Order Keluar'],
            'orders_selesai'  => ['orders' => $query->whereIn('status', ['siap_dikirim', 'sudah_dikirim', 'sudah_diterima'])->orderBy('finished_at')->paginate(50)->appends($request->query()), 'title' => 'Laporan Order Selesai'],
            'pengiriman'      => ['shipments' => Shipment::with(['order.clinic', 'order.doctor', 'shippedBy'])->whereBetween('shipped_date', [$dateFrom, $dateTo])->orderBy('shipped_date')->paginate(50)->appends($request->query()), 'title' => 'Laporan Pengiriman'],
            'penerimaan'      => ['verifications' => DeliveryVerification::with(['order.clinic', 'order.doctor', 'shipment'])->whereBetween('received_date', [$dateFrom, $dateTo])->orderBy('received_date')->paginate(50)->appends($request->query()), 'title' => 'Laporan Penerimaan'],
            'keterlambatan'   => ['orders' => $query->overdue()->orderBy('deadline')->paginate(50)->appends($request->query()), 'title' => 'Laporan Keterlambatan'],
            default           => ['orders' => collect(), 'title' => 'Laporan'],
        };
    }

    public function exportPdf(Request $request)
    {
        $type = $request->get('type', 'orders_masuk');
        $data = $this->getData($request, $type);
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', now()->toDateString());

        $pdf = Pdf::loadView('reports.pdf.' . $type, array_merge($data, [
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ]))->setPaper('a4', 'landscape');

        return $pdf->download("laporan_{$type}_" . now()->format('Ymd') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $type = $request->get('type', 'orders_masuk');
        $data = $this->getData($request, $type);

        return Excel::download(
            new OrdersExport($data, $type),
            "laporan_{$type}_" . now()->format('Ymd') . '.xlsx'
        );
    }
}
