<?php

namespace App\Models\Frontend;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class GuestModel extends Authenticatable
{
    use Notifiable;

    protected $table = 'guests';

    protected $fillable = [
        'name',
        'full_name',
        'first_name',
        'last_name',
        'user_name',
        'email',
        'password',
        'birth_year',
        'phone',
        'phone_number',
        'address',
        'country_id',
        'image',
        'is_active',
        'provider',
        'provider_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function bookings()
    {
        return $this->hasMany(BookingModel::class, 'guest_id');
    }

    public function star_rating()
    {
        return $this->hasMany(StarRatingModel::class, 'guest_id');
    }

    public function starRatings()
    {
        return $this->hasMany(StarRatingModel::class, 'guest_id');
    }

    public function notifications()
    {
        return $this->hasMany(UserNotificationModel::class, 'guest_id')->orderBy('created_at', 'desc');
    }

    public function userNotifications()
    {
        return $this->hasMany(UserNotificationModel::class, 'guest_id')->orderBy('created_at', 'desc');
    }

    public function getUserNameAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }
        return !empty($this->attributes['email'])
            ? explode('@', $this->attributes['email'])[0]
            : ($this->attributes['name'] ?? 'khachhang');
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
        return $full !== '' ? $full : ($this->attributes['user_name'] ?? 'Khách hàng');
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
}
