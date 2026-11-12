<?php

namespace App\Models\Admin;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AdminModel extends Authenticatable
{
    use Notifiable;

    public $table = 'admins';

    const ROLES = [
        'super_admin' => 'Tổng Quản Trị',
        'manager'     => 'Quản Lý',
        'staff'       => 'Nhân Viên Vận Hành',
        'admin'       => 'Quản Trị Viên',
    ];

    protected $fillable = [
        'name',
        'full_name',
        'first_name',
        'last_name',
        'user_name',
        'email',
        'role',
        'password',
        'birth_year',
        'address',
        'phone',
        'phone_number',
        'country_id',
        'location',
        'image',
        'is_active',
        'provider',
        'provider_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function getUserNameAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }
        return $this->attributes['name'] ?? ($this->attributes['full_name'] ?? 'admin');
    }

    public function getNameAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }
        return $this->full_name;
    }

    public function getFullNameAttribute($value = null)
    {
        if (!empty($value)) {
            return $value;
        }
        if (!empty($this->attributes['full_name'])) {
            return $this->attributes['full_name'];
        }
        if (!empty($this->attributes['name'])) {
            return $this->attributes['name'];
        }
        $full = trim(($this->attributes['first_name'] ?? '') . ' ' . ($this->attributes['last_name'] ?? ''));
        return $full !== '' ? $full : ($this->attributes['user_name'] ?? 'Quản trị viên');
    }

    public function getDisplayNameAttribute()
    {
        return $this->full_name;
    }

    public function getPhoneAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['phone_number'] ?? '');
    }

    public function getPhoneNumberAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['phone'] ?? '');
    }

    public function getRoleLabelAttribute()
    {
        $map = [
            'super_admin' => 'Tổng Quản Trị (Super Admin)',
            'manager'     => 'Quản Lý Khách Sạn (Manager)',
            'staff'       => 'Nhân Viên Vận Hành (Staff)',
            'admin'       => 'Quản Trị Viên',
        ];
        return $map[$this->role ?? ''] ?? 'Nhân viên';
    }

    public function isSuperAdmin(): bool
    {
        return in_array($this->role ?? 'staff', ['super_admin', 'admin'], true);
    }

    public function isManagerOrAbove(): bool
    {
        return in_array($this->role ?? 'staff', ['super_admin', 'manager', 'admin'], true);
    }

    public function isStaff(): bool
    {
        return ($this->role ?? '') === 'staff';
    }
}
