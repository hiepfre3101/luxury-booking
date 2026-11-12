<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class RoomTypeModel extends Model
{
    protected $table = 'room_types';

    protected $fillable = [
        'name',
        'room_type',
        'code',
        'person_number',
        'default_capacity',
        'area',
        'default_area',
        'bed_type',
        'room_price',
        'base_price',
        'image',
        'description',
        'status',
        'is_active',
    ];

    protected static function booted()
    {
        static::saving(function (RoomTypeModel $model) {
            $name = $model->attributes['name'] ?? ($model->attributes['room_type'] ?? '');
            if ($model->isDirty('room_type') && !$model->isDirty('name')) {
                $name = $model->attributes['room_type'];
            }
            $model->attributes['name'] = $name;
            $model->attributes['room_type'] = $name;

            $price = (int)($model->attributes['base_price'] ?? ($model->attributes['room_price'] ?? 0));
            if ($model->isDirty('room_price') && !$model->isDirty('base_price')) {
                $price = (int)$model->attributes['room_price'];
            }
            $model->attributes['base_price'] = $price;
            $model->attributes['room_price'] = $price;

            $cap = (int)($model->attributes['default_capacity'] ?? ($model->attributes['person_number'] ?? 2));
            if ($model->isDirty('person_number') && !$model->isDirty('default_capacity')) {
                $cap = (int)$model->attributes['person_number'];
            }
            $model->attributes['default_capacity'] = max(1, $cap);
            $model->attributes['person_number'] = max(1, $cap);

            $area = (int)($model->attributes['default_area'] ?? ($model->attributes['area'] ?? 28));
            if ($model->isDirty('area') && !$model->isDirty('default_area')) {
                $area = (int)$model->attributes['area'];
            }
            $model->attributes['default_area'] = max(1, $area);
            $model->attributes['area'] = max(1, $area);
        });
    }

    public function rooms()
    {
        return $this->hasMany(RoomModel::class, 'room_type_id');
    }

    public function getNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['room_type'] ?? 'Phòng Tiêu Chuẩn');
    }

    public function getRoomTypeAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['name'] ?? 'Phòng Tiêu Chuẩn');
    }

    public function getRoomPriceAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return (int) ($this->attributes['base_price'] ?? 0);
    }

    public function getBasePriceAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return (int) ($this->attributes['room_price'] ?? 0);
    }
}
