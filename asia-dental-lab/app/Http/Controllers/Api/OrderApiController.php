<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OrderApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['clinic:id,name', 'doctor:id,name']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('patient_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($orders);
    }

    public function show(string $orderNumber): JsonResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['clinic', 'doctor', 'tracking.updatedBy:id,name', 'shipment', 'verification'])
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order tidak ditemukan.'], 404);
        }

        return response()->json([
            'order'     => $order,
            'tracking'  => $order->tracking,
            'shipment'  => $order->shipment,
            'verification' => $order->verification,
        ]);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'total'          => Order::count(),
            'menunggu'       => Order::where('status', 'menunggu')->count(),
            'diproses'       => Order::whereIn('status', ['diproses', 'finishing'])->count(),
            'siap_dikirim'   => Order::where('status', 'siap_dikirim')->count(),
            'sudah_dikirim'  => Order::where('status', 'sudah_dikirim')->count(),
            'sudah_diterima' => Order::where('status', 'sudah_diterima')->count(),
            'overdue'        => Order::overdue()->count(),
        ]);
    }

    public function getDoctorsByClinic(int $clinicId): JsonResponse
    {
        $doctors = Doctor::where('clinic_id', $clinicId)
            ->where('is_active', true)
            ->select('id', 'name', 'code')
            ->orderBy('name')
            ->get();

        return response()->json($doctors);
    }
}
