<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTracking;
use App\Models\OrderImage;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['clinic', 'doctor', 'createdBy']);

        if (Auth::user()->isKlinik() && Auth::user()->clinic_id) {
            $query->where('clinic_id', Auth::user()->clinic_id);
        }

        // Filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('patient_name', 'like', "%{$search}%")
                  ->orWhereHas('doctor', fn($dq) => $dq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('clinic', fn($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('product_type')) {
            $query->where('product_type', $request->product_type);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('clinic_id')) {
            $query->where('clinic_id', $request->clinic_id);
        }

        if ($request->filled('date_from')) {
            $query->where('order_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('order_date', '<=', $request->date_to);
        }

        $sortBy = $request->get('sort', 'created_at');
        $sortDir = $request->get('dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $orders = $query->paginate(20)->appends($request->query());
        $clinics = Clinic::where('is_active', true)->orderBy('name')->get();

        return view('orders.index', compact('orders', 'clinics'));
    }

    public function create()
    {
        $clinics = Clinic::where('is_active', true)->orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();
        $productTypes = Order::$productTypeLabels;
        return view('orders.create', compact('clinics', 'doctors', 'productTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'clinic_id'      => 'required|exists:clinics,id',
            'doctor_id'      => 'required|exists:doctors,id',
            'patient_name'   => 'required|string|max:255',
            'product_type'   => 'required|in:' . implode(',', array_keys(Order::$productTypeLabels)),
            'shade'          => 'nullable|string|max:100',
            'quantity'       => 'required|integer|min:1',
            'teeth_positions'=> 'nullable|string',
            'special_notes'  => 'nullable|string',
            'order_date'     => 'required|date',
            'deadline'       => 'required|date|after_or_equal:order_date',
            'priority'       => 'required|in:normal,urgent',
            'price'          => 'nullable|numeric|min:0',
            'images.*'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $validated['order_number'] = Order::generateOrderNumber();
            $validated['created_by'] = Auth::id();
            $validated['status'] = 'menunggu';

            $order = Order::create($validated);

            // Generate QR Code
            $qrData = route('tracking.public', $order->order_number);
            $qrPath = 'qrcodes/' . $order->order_number . '.png';
            Storage::disk('public')->makeDirectory('qrcodes');
            $qrCode = QrCode::format('png')->size(200)->generate($qrData);
            Storage::disk('public')->put($qrPath, $qrCode);
            $order->update(['qr_code' => $qrPath]);

            // Save tracking entry
            OrderTracking::create([
                'order_id'     => $order->id,
                'status'       => 'menunggu',
                'status_label' => 'Menunggu',
                'notes'        => 'Order baru diterima',
                'updated_by'   => Auth::id(),
                'created_at'   => now(),
            ]);

            // Upload images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store("orders/{$order->id}", 'public');
                    OrderImage::create([
                        'order_id'      => $order->id,
                        'image_path'    => $path,
                        'original_name' => $image->getClientOriginalName(),
                        'type'          => 'model',
                        'uploaded_by'   => Auth::id(),
                    ]);
                }
            }

            ActivityLog::create([
                'user_id'     => Auth::id(),
                'action'      => 'create_order',
                'model_type'  => 'Order',
                'model_id'    => $order->id,
                'description' => 'Order ' . $order->order_number . ' dibuat',
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();
            return redirect()->route('orders.show', $order)
                ->with('success', "Order {$order->order_number} berhasil dibuat.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal membuat order: ' . $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['clinic', 'doctor', 'createdBy', 'assignedTo', 'tracking.updatedBy', 'images', 'shipment.shippedBy', 'verification']);
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $this->authorizeOrder($order);
        $clinics = Clinic::where('is_active', true)->orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();
        $productTypes = Order::$productTypeLabels;
        return view('orders.edit', compact('order', 'clinics', 'doctors', 'productTypes'));
    }

    public function update(Request $request, Order $order)
    {
        $this->authorizeOrder($order);

        $validated = $request->validate([
            'clinic_id'      => 'required|exists:clinics,id',
            'doctor_id'      => 'required|exists:doctors,id',
            'patient_name'   => 'required|string|max:255',
            'product_type'   => 'required|in:' . implode(',', array_keys(Order::$productTypeLabels)),
            'shade'          => 'nullable|string|max:100',
            'quantity'       => 'required|integer|min:1',
            'teeth_positions'=> 'nullable|string',
            'special_notes'  => 'nullable|string',
            'order_date'     => 'required|date',
            'deadline'       => 'required|date',
            'priority'       => 'required|in:normal,urgent',
            'price'          => 'nullable|numeric|min:0',
            'images.*'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $order->update($validated);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store("orders/{$order->id}", 'public');
                    OrderImage::create([
                        'order_id'      => $order->id,
                        'image_path'    => $path,
                        'original_name' => $image->getClientOriginalName(),
                        'type'          => 'model',
                        'uploaded_by'   => Auth::id(),
                    ]);
                }
            }

            ActivityLog::create([
                'user_id'     => Auth::id(),
                'action'      => 'update_order',
                'model_type'  => 'Order',
                'model_id'    => $order->id,
                'description' => 'Order ' . $order->order_number . ' diupdate',
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();
            return redirect()->route('orders.show', $order)
                ->with('success', "Order {$order->order_number} berhasil diupdate.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal update order: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', array_keys(Order::$statusLabels)),
            'notes'  => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $oldStatus = $order->status;
            $newStatus = $request->status;

            $timestamps = [
                'diproses'      => 'started_at',
                'finishing'     => null,
                'siap_dikirim'  => 'finished_at',
                'sudah_dikirim' => 'shipped_at',
                'sudah_diterima'=> 'received_at',
            ];

            $updateData = ['status' => $newStatus];
            if (isset($timestamps[$newStatus]) && $timestamps[$newStatus]) {
                $updateData[$timestamps[$newStatus]] = now();
            }

            $order->update($updateData);

            OrderTracking::create([
                'order_id'     => $order->id,
                'status'       => $newStatus,
                'status_label' => Order::$statusLabels[$newStatus],
                'notes'        => $request->notes,
                'updated_by'   => Auth::id(),
                'created_at'   => now(),
            ]);

            ActivityLog::create([
                'user_id'     => Auth::id(),
                'action'      => 'update_status',
                'model_type'  => 'Order',
                'model_id'    => $order->id,
                'description' => "Status order {$order->order_number} diubah dari {$oldStatus} ke {$newStatus}",
                'old_values'  => ['status' => $oldStatus],
                'new_values'  => ['status' => $newStatus],
                'ip_address'  => $request->ip(),
                'created_at'  => now(),
            ]);

            DB::commit();
            return back()->with('success', 'Status order berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update status: ' . $e->getMessage());
        }
    }

    public function destroy(Order $order)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $order->delete();
        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'delete_order',
            'model_type'  => 'Order',
            'model_id'    => $order->id,
            'description' => 'Order ' . $order->order_number . ' dihapus',
            'ip_address'  => request()->ip(),
            'created_at'  => now(),
        ]);

        return redirect()->route('orders.index')->with('success', 'Order berhasil dihapus.');
    }

    public function deleteImage(OrderImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function printOrder(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load(['clinic', 'doctor', 'createdBy', 'images']);
        return view('orders.print', compact('order'));
    }

    private function authorizeOrder(Order $order): void
    {
        $user = Auth::user();
        if ($user->isKlinik() && $user->clinic_id !== $order->clinic_id) {
            abort(403);
        }
    }
}
