<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function search(Request $request)
    {
        return view('tracking.search');
    }

    public function result(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
        ]);

        $order = Order::where('order_number', $request->order_number)
            ->with(['clinic', 'doctor', 'tracking.updatedBy', 'shipment', 'verification'])
            ->first();

        return view('tracking.result', compact('order'));
    }

    public function public(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['clinic', 'doctor', 'tracking.updatedBy', 'shipment.shippedBy', 'verification'])
            ->firstOrFail();

        return view('tracking.public', compact('order'));
    }
}
