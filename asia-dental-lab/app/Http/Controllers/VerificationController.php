<?php

namespace App\Http\Controllers;

use App\Models\DeliveryVerification;
use App\Models\Order;
use App\Models\OrderTracking;
use App\Models\Shipment;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    public function index(Request $request)
    {
        $query = DeliveryVerification::with(['order.clinic', 'order.doctor', 'shipment', 'verifiedBy']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('order', fn($q) => $q->where('order_number', 'like', "%{$search}%")
                ->orWhere('patient_name', 'like', "%{$search}%"));
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        $verifications = $query->orderBy('created_at', 'desc')->paginate(20)->appends($request->query());

        return view('verifications.index', compact('verifications'));
    }

    public function showForm(Order $order)
    {
        if (!$order->shipment || $order->status !== 'sudah_dikirim') {
            return back()->with('error', 'Order belum dikirim atau sudah diverifikasi.');
        }

        return view('verifications.form', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'received_by'   => 'required|string|max:255',
            'received_date' => 'required|date',
            'condition'     => 'required|in:good,damaged,incomplete',
            'notes'         => 'nullable|string',
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'signature'     => 'nullable|string',
        ]);

        if ($order->verification) {
            return back()->with('error', 'Order ini sudah diverifikasi sebelumnya.');
        }

        DB::beginTransaction();
        try {
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('verifications', 'public');
            }

            $signaturePath = null;
            if ($request->filled('signature')) {
                $signatureData = $request->signature;
                $signatureData = str_replace('data:image/png;base64,', '', $signatureData);
                $signatureData = str_replace(' ', '+', $signatureData);
                $decoded = base64_decode($signatureData);
                $signaturePath = 'signatures/' . uniqid() . '.png';
                Storage::disk('public')->makeDirectory('signatures');
                Storage::disk('public')->put($signaturePath, $decoded);
            }

            $verification = DeliveryVerification::create([
                'shipment_id'   => $order->shipment->id,
                'order_id'      => $order->id,
                'received_by'   => $validated['received_by'],
                'received_date' => $validated['received_date'],
                'condition'     => $validated['condition'],
                'notes'         => $validated['notes'],
                'photo_path'    => $photoPath,
                'signature_path'=> $signaturePath,
                'verified_ip'   => $request->ip(),
                'verified_by'   => Auth::id(),
            ]);

            $order->shipment->update(['status' => 'delivered']);
            $order->update([
                'status'      => 'sudah_diterima',
                'received_at' => now(),
            ]);

            OrderTracking::create([
                'order_id'     => $order->id,
                'status'       => 'sudah_diterima',
                'status_label' => 'Sudah Diterima',
                'notes'        => "Diterima oleh: {$validated['received_by']} - Kondisi: " . $verification->condition_label,
                'updated_by'   => Auth::id() ?? 1,
                'created_at'   => now(),
            ]);

            ActivityLog::create([
                'user_id'     => Auth::id(),
                'action'      => 'verify_delivery',
                'model_type'  => 'DeliveryVerification',
                'model_id'    => $verification->id,
                'description' => "Penerimaan order {$order->order_number} diverifikasi oleh {$validated['received_by']}",
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();
            return redirect()->route('orders.show', $order)
                ->with('success', 'Verifikasi penerimaan berhasil dicatat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan verifikasi: ' . $e->getMessage());
        }
    }

    public function show(DeliveryVerification $verification)
    {
        $verification->load(['order.clinic', 'order.doctor', 'shipment', 'verifiedBy']);
        return view('verifications.show', compact('verification'));
    }

    // Public verification form (no auth required)
    public function publicForm(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['clinic', 'doctor', 'shipment'])
            ->firstOrFail();

        if ($order->status !== 'sudah_dikirim') {
            return view('verifications.public-status', compact('order'));
        }

        return view('verifications.public-form', compact('order'));
    }

    public function publicStore(Request $request, string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        return $this->store($request, $order);
    }
}
