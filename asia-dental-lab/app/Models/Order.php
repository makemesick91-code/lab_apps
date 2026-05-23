<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number', 'clinic_id', 'doctor_id', 'patient_id', 'patient_name',
        'product_type', 'shade', 'quantity', 'teeth_positions', 'special_notes',
        'order_date', 'deadline', 'priority', 'status', 'revision_notes',
        'created_by', 'assigned_to', 'price', 'qr_code',
        'started_at', 'finished_at', 'shipped_at', 'received_at',
    ];

    protected $casts = [
        'order_date' => 'date',
        'deadline' => 'date',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'shipped_at' => 'datetime',
        'received_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    public static $statusLabels = [
        'menunggu'      => 'Menunggu',
        'diproses'      => 'Diproses',
        'finishing'     => 'Finishing',
        'siap_dikirim'  => 'Siap Dikirim',
        'sudah_dikirim' => 'Sudah Dikirim',
        'sudah_diterima'=> 'Sudah Diterima',
        'revision'      => 'Revisi',
        'cancelled'     => 'Dibatalkan',
    ];

    public static $statusColors = [
        'menunggu'      => 'secondary',
        'diproses'      => 'primary',
        'finishing'     => 'info',
        'siap_dikirim'  => 'warning',
        'sudah_dikirim' => 'indigo',
        'sudah_diterima'=> 'success',
        'revision'      => 'danger',
        'cancelled'     => 'dark',
    ];

    public static $productTypeLabels = [
        'crown'          => 'Crown',
        'bridge'         => 'Bridge',
        'full_denture'   => 'Full Denture',
        'partial_denture'=> 'Partial Denture',
        'veneer'         => 'Veneer',
        'implant'        => 'Implant',
        'other'          => 'Lainnya',
    ];

    public function clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function tracking(): HasMany
    {
        return $this->hasMany(OrderTracking::class)->orderBy('created_at', 'desc');
    }

    public function images(): HasMany
    {
        return $this->hasMany(OrderImage::class);
    }

    public function shipment(): HasOne
    {
        return $this->hasOne(Shipment::class);
    }

    public function verification(): HasOne
    {
        return $this->hasOne(DeliveryVerification::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::$statusLabels[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::$statusColors[$this->status] ?? 'secondary';
    }

    public function getProductTypeLabelAttribute(): string
    {
        return self::$productTypeLabels[$this->product_type] ?? $this->product_type;
    }

    public function getIsOverdueAttribute(): bool
    {
        return !in_array($this->status, ['sudah_diterima', 'cancelled'])
            && $this->deadline->isPast();
    }

    public function getIsDueSoonAttribute(): bool
    {
        return !in_array($this->status, ['sudah_diterima', 'cancelled'])
            && !$this->deadline->isPast()
            && $this->deadline->diffInDays(now()) <= 2;
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['sudah_diterima', 'cancelled']);
    }

    public function scopeOverdue($query)
    {
        return $query->active()->where('deadline', '<', now()->toDateString());
    }

    public function scopeDueSoon($query)
    {
        return $query->active()
            ->where('deadline', '>=', now()->toDateString())
            ->where('deadline', '<=', now()->addDays(2)->toDateString());
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'ADL';
        $date = now()->format('Ymd');
        $last = static::where('order_number', 'like', "{$prefix}-{$date}-%")
            ->orderBy('order_number', 'desc')
            ->first();

        if ($last) {
            $seq = (int) substr($last->order_number, -4) + 1;
        } else {
            $seq = 1;
        }

        return "{$prefix}-{$date}-" . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
