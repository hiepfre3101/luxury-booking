<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class ProvinceModel extends Model
{
    protected $table = 'provinces';

    protected $fillable = [
        'country_id',
        'name',
        'province_name',
        'image',
        'province_image',
        'description',
        'status',
        'is_active',
    ];

    protected static function booted()
    {
        static::saving(function (ProvinceModel $model) {
            $name = $model->attributes['name'] ?? ($model->attributes['province_name'] ?? '');
            if ($model->isDirty('province_name') && !$model->isDirty('name')) {
                $name = $model->attributes['province_name'];
            }
            $model->attributes['name'] = $name;
            $model->attributes['province_name'] = $name;

            $img = $model->attributes['image'] ?? ($model->attributes['province_image'] ?? null);
            if ($model->isDirty('province_image') && !$model->isDirty('image')) {
                $img = $model->attributes['province_image'];
            }
            $model->attributes['image'] = $img;
            $model->attributes['province_image'] = $img;
        });
    }

    public function hotels()
    {
        return $this->hasMany(HotelModel::class, 'province_id');
    }

    public function country()
    {
        return $this->belongsTo(CountryModel::class, 'country_id');
    }

    public function getNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['province_name'] ?? '');
    }

    public function getProvinceNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['name'] ?? '');
    }

    public function getImageAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['province_image'] ?? 'place-1.jpg');
    }

    public function getProvinceImageAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['image'] ?? 'place-1.jpg');
    }
}
