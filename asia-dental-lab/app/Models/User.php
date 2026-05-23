<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'clinic_id',
        'phone', 'avatar', 'is_active', 'dark_mode',
        'last_login', 'last_login_ip',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login'        => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
        'dark_mode'         => 'boolean',
    ];

    public static $roleLabels = [
        'admin'             => 'Admin',
        'staff_produksi'    => 'Staff Produksi',
        'staff_pengiriman'  => 'Staff Pengiriman',
        'manajemen'         => 'Manajemen',
        'klinik'            => 'Klinik/Dokter',
    ];

    public function clinic(): BelongsTo
    {
        return $this->belongsTo(Clinic::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'created_by');
    }

    public function assignedOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'assigned_to');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManagement(): bool
    {
        return in_array($this->role, ['admin', 'manajemen']);
    }

    public function isStaffProduksi(): bool
    {
        return $this->role === 'staff_produksi';
    }

    public function isStaffPengiriman(): bool
    {
        return $this->role === 'staff_pengiriman';
    }

    public function isKlinik(): bool
    {
        return $this->role === 'klinik';
    }

    public function canManageOrders(): bool
    {
        return in_array($this->role, ['admin', 'manajemen', 'staff_produksi']);
    }

    public function getRoleLabelAttribute(): string
    {
        return self::$roleLabels[$this->role] ?? $this->role;
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=0D47A1&color=fff&size=128";
    }
}
