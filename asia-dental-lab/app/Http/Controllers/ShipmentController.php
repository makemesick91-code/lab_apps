<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTracking;
use App\Models\Shipment;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::with(['order.clinic', 'order.doctor', 'shippedBy', 'verification']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('tracking_number', 'like', "%{$search}%")
                  ->orWhereHas('order', fn($oq) => $oq->where('order_number', 'like', "%{$search}%")
                      ->orWhere('patient_name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('courier')) {
            $query->where('courier', $request->courier);
        }

        $shipments = $query
            ->orderByRaw("FIELD(status, 'pending', 'in_transit', 'returned', 'delivered')")
            ->orderBy('created_at', 'desc')
            ->paginate(20)->appends($request->query());
        $couriers = Shipment::$courierList;

        return view('shipments.index', compact('shipments', 'couriers'));
    }

    public function create(Request $request)
    {
        $orderId = $request->get('order_id');
        $order = null;

        if ($orderId) {
            $order = Order::find($orderId);
        }

        $readyOrders = Order::where('status', 'siap_dikirim')
            ->whereDoesntHave('shipment')
            ->with(['clinic', 'doctor'])
            ->orderBy('deadline')
            ->get();

        $couriers = Shipment::$courierList;

        return view('shipments.create', compact('readyOrders', 'couriers', 'order'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id'        => 'required|exists:orders,id',
            'courier'         => 'required|string|max:100',
            'tracking_number' => 'nullable|string|max:100',
            'tracking_url'    => 'nullable|url|max:255',
            'shipped_date'    => 'required|date',
            'notes'           => 'nullable|string',
            'package_photo'   => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $order = Order::findOrFail($validated['order_id']);

            if ($request->hasFile('package_photo')) {
                $validated['package_photo'] = $request->file('package_photo')
                    ->store('shipments', 'public');
            }

            $validated['shipment_number'] = Shipment::generateShipmentNumber();
            $validated['shipped_by'] = Auth::id();
            $validated['status'] = 'in_transit';

            $shipment = Shipment::create($validated);

            $order->update([
                'status'     => 'sudah_dikirim',
                'shipped_at' => now(),
            ]);

            OrderTracking::create([
                'order_id'     => $order->id,
                'status'       => 'sudah_dikirim',
                'status_label' => 'Sudah Dikirim',
                'notes'        => "Dikirim via {$validated['courier']}" . ($validated['tracking_number'] ? " - Resi: {$validated['tracking_number']}" : ''),
                'updated_by'   => Auth::id(),
                'created_at'   => now(),
            ]);

            ActivityLog::create([
                'user_id'     => Auth::id(),
                'action'      => 'create_shipment',
                'model_type'  => 'Shipment',
                'model_id'    => $shipment->id,
                'description' => "Pengiriman {$shipment->shipment_number} dibuat untuk order {$order->order_number}",
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();
            return redirect()->route('shipments.show', $shipment)
                ->with('success', "Pengiriman {$shipment->shipment_number} berhasil dicatat.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal membuat pengiriman: ' . $e->getMessage());
        }
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['order.clinic', 'order.doctor', 'shippedBy', 'verification.verifiedBy']);
        return view('shipments.show', compact('shipment'));
    }

    public function edit(Shipment $shipment)
    {
        $couriers = Shipment::$courierList;
        return view('shipments.edit', compact('shipment', 'couriers'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'courier'         => 'required|string|max:100',
            'tracking_number' => 'nullable|string|max:100',
            'tracking_url'    => 'nullable|url|max:255',
            'shipped_date'    => 'required|date',
            'notes'           => 'nullable|string',
            'package_photo'   => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($request->hasFile('package_photo')) {
            if ($shipment->package_photo) {
                Storage::disk('public')->delete($shipment->package_photo);
            }
            $validated['package_photo'] = $request->file('package_photo')
                ->store('shipments', 'public');
        }

        $shipment->update($validated);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Data pengiriman berhasil diupdate.');
    }
}
