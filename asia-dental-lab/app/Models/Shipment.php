<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_number', 'order_id', 'courier', 'tracking_number',
        'tracking_url', 'shipped_date', 'shipped_by', 'package_photo',
        'notes', 'status',
    ];

    protected $casts = [
        'shipped_date' => 'date',
    ];

    public static $statusLabels = [
        'pending'    => 'Pending',
        'in_transit' => 'Dalam Perjalanan',
        'delivered'  => 'Terkirim',
        'returned'   => 'Dikembalikan',
    ];

    public static $courierList = [
        'JNE', 'J&T Express', 'SiCepat', 'AnterAja', 'Gosend',
        'Grab Express', 'Pos Indonesia', 'TIKI', 'Lion Parcel', 'Kurir Internal',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function shippedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shipped_by');
    }

    public function verification(): HasOne
    {
        return $this->hasOne(DeliveryVerification::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::$statusLabels[$this->status] ?? $this->status;
    }

    public static function generateShipmentNumber(): string
    {
        $prefix = 'SHP';
        $date = now()->format('Ymd');
        $last = static::where('shipment_number', 'like', "{$prefix}-{$date}-%")
            ->orderBy('shipment_number', 'desc')
            ->first();

        $seq = $last ? (int) substr($last->shipment_number, -4) + 1 : 1;

        return "{$prefix}-{$date}-" . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
