<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shipment;
use App\Models\DeliveryVerification;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Order::query();

        if ($user->isKlinik() && $user->clinic_id) {
            $query->where('clinic_id', $user->clinic_id);
        }

        $stats = [
            'total_orders'     => (clone $query)->count(),
            'menunggu'         => (clone $query)->where('status', 'menunggu')->count(),
            'diproses'         => (clone $query)->whereIn('status', ['diproses', 'finishing'])->count(),
            'siap_dikirim'     => (clone $query)->where('status', 'siap_dikirim')->count(),
            'sudah_dikirim'    => (clone $query)->where('status', 'sudah_dikirim')->count(),
            'sudah_diterima'   => (clone $query)->where('status', 'sudah_diterima')->count(),
            'overdue'          => (clone $query)->overdue()->count(),
            'due_soon'         => (clone $query)->dueSoon()->count(),
            'urgent'           => (clone $query)->where('priority', 'urgent')->active()->count(),
        ];

        // Chart data - orders per day (last 14 days)
        $dailyData = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dailyData[] = [
                'date'  => $date->format('d M'),
                'count' => (clone $query)->whereDate('order_date', $date)->count(),
            ];
        }

        // Chart data - orders per month (last 6 months)
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::today()->startOfMonth()->subMonths($i);
            $monthlyData[] = [
                'month' => $month->format('M Y'),
                'count' => (clone $query)->whereYear('order_date', $month->year)
                    ->whereMonth('order_date', $month->month)->count(),
            ];
        }

        // Chart data - by product type
        $typeData = Order::query()
            ->when($user->isKlinik() && $user->clinic_id, fn($q) => $q->where('clinic_id', $user->clinic_id))
            ->selectRaw('product_type, count(*) as total')
            ->groupBy('product_type')
            ->pluck('total', 'product_type')
            ->toArray();

        $recentOrders = (clone $query)
            ->with(['clinic', 'doctor'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $overdueOrders = (clone $query)->overdue()
            ->with(['clinic', 'doctor'])
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        $unverifiedShipments = Shipment::where('status', 'in_transit')
            ->whereDoesntHave('verification')
            ->with(['order.clinic'])
            ->orderBy('shipped_date')
            ->limit(5)
            ->get();

        $activityLogs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'stats', 'dailyData', 'monthlyData', 'typeData',
            'recentOrders', 'overdueOrders', 'unverifiedShipments', 'activityLogs'
        ));
    }

    public function notifications()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->paginate(20);
        $user->unreadNotifications->markAsRead();
        return view('dashboard.notifications', compact('notifications'));
    }

    public function toggleDarkMode(Request $request)
    {
        $user = Auth::user();
        $user->update(['dark_mode' => !$user->dark_mode]);
        return response()->json(['dark_mode' => $user->dark_mode]);
    }

    public function getStats()
    {
        $user = Auth::user();
        $query = Order::query();

        if ($user->isKlinik() && $user->clinic_id) {
            $query->where('clinic_id', $user->clinic_id);
        }

        return response()->json([
            'total_orders'   => (clone $query)->count(),
            'menunggu'       => (clone $query)->where('status', 'menunggu')->count(),
            'diproses'       => (clone $query)->whereIn('status', ['diproses', 'finishing'])->count(),
            'siap_dikirim'   => (clone $query)->where('status', 'siap_dikirim')->count(),
            'sudah_dikirim'  => (clone $query)->where('status', 'sudah_dikirim')->count(),
            'sudah_diterima' => (clone $query)->where('status', 'sudah_diterima')->count(),
            'overdue'        => (clone $query)->overdue()->count(),
        ]);
    }
}
