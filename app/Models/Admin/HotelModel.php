<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class HotelModel extends Model
{
    public $table = 'hotels';

    protected $fillable = [
        'province_id',
        'category_id',
        'star_level',
        'name',
        'hotel_name',
        'address',
        'hotel_address',
        'phone',
        'hotel_phone',
        'email',
        'hotel_email',
        'website',
        'hotel_website',
        'image',
        'hotel_image',
        'price',
        'status',
        'description',
        'is_active',
    ];

    protected static function booted()
    {
        static::saving(function (HotelModel $model) {
            $name = $model->attributes['name'] ?? ($model->attributes['hotel_name'] ?? '');
            if ($model->isDirty('hotel_name') && !$model->isDirty('name')) {
                $name = $model->attributes['hotel_name'];
            }
            $model->attributes['name'] = $name;
            $model->attributes['hotel_name'] = $name;

            $addr = $model->attributes['address'] ?? ($model->attributes['hotel_address'] ?? '');
            if ($model->isDirty('hotel_address') && !$model->isDirty('address')) {
                $addr = $model->attributes['hotel_address'];
            }
            $model->attributes['address'] = $addr;
            $model->attributes['hotel_address'] = $addr;

            $phone = $model->attributes['phone'] ?? ($model->attributes['hotel_phone'] ?? null);
            if ($model->isDirty('hotel_phone') && !$model->isDirty('phone')) {
                $phone = $model->attributes['hotel_phone'];
            }
            $model->attributes['phone'] = $phone;
            $model->attributes['hotel_phone'] = $phone;

            $email = $model->attributes['email'] ?? ($model->attributes['hotel_email'] ?? null);
            if ($model->isDirty('hotel_email') && !$model->isDirty('email')) {
                $email = $model->attributes['hotel_email'];
            }
            $model->attributes['email'] = $email;
            $model->attributes['hotel_email'] = $email;

            $website = $model->attributes['website'] ?? ($model->attributes['hotel_website'] ?? null);
            if ($model->isDirty('hotel_website') && !$model->isDirty('website')) {
                $website = $model->attributes['hotel_website'];
            }
            $model->attributes['website'] = $website;
            $model->attributes['hotel_website'] = $website;

            $img = $model->attributes['image'] ?? ($model->attributes['hotel_image'] ?? null);
            if ($model->isDirty('hotel_image') && !$model->isDirty('image')) {
                $img = $model->attributes['hotel_image'];
            }
            $model->attributes['image'] = $img;
            $model->attributes['hotel_image'] = $img;
        });
    }

    public function getPhoneAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['hotel_phone'] ?? '');
    }

    public function getHotelPhoneAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['phone'] ?? '');
    }

    public function getEmailAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['hotel_email'] ?? '');
    }

    public function getHotelEmailAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['email'] ?? '');
    }

    public function getWebsiteAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['hotel_website'] ?? '');
    }

    public function getHotelWebsiteAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['website'] ?? '');
    }

    public function rooms()
    {
        return $this->hasMany(RoomModel::class, 'hotel_id');
    }

    public function province()
    {
        return $this->belongsTo(ProvinceModel::class, 'province_id');
    }

    public function category()
    {
        return $this->belongsTo(CategoryModel::class, 'category_id');
    }

    public function getNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['hotel_name'] ?? 'Khách sạn Pacific');
    }

    public function getHotelNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['name'] ?? 'Khách sạn Pacific');
    }

    public function getAddressAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['hotel_address'] ?? 'Việt Nam');
    }

    public function getHotelAddressAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['address'] ?? 'Việt Nam');
    }

    public function getImageAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['hotel_image'] ?? 'hotel-resto-1.jpg');
    }

    public function getHotelImageAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['image'] ?? 'hotel-resto-1.jpg');
    }

    public function getPriceAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return $this->min_price ?: 1200000;
    }

    public function getMinPriceAttribute()
    {
        $min = $this->rooms()->min('price');
        if (!$min) {
            $min = $this->rooms()->min('room_price');
        }
        return $min ?: ($this->attributes['price'] ?? 1200000);
    }
}
