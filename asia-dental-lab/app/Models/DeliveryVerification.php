<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id', 'order_id', 'received_by', 'received_date',
        'signature_path', 'photo_path', 'notes', 'condition',
        'verified_ip', 'verified_by',
    ];

    protected $casts = [
        'received_date' => 'date',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getConditionLabelAttribute(): string
    {
        return match ($this->condition) {
            'good'       => 'Baik',
            'damaged'    => 'Rusak',
            'incomplete' => 'Tidak Lengkap',
            default      => $this->condition,
        };
    }
}
