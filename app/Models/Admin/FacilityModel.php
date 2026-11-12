<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class FacilityModel extends Model
{
    protected $table = 'facility';

    protected $fillable = [
        'name',
        'facility',
        'icon',
        'description',
        'status',
        'is_active',
    ];

    protected static function booted()
    {
        static::saving(function (FacilityModel $model) {
            $name = $model->attributes['name'] ?? ($model->attributes['facility'] ?? '');
            if ($model->isDirty('facility') && !$model->isDirty('name')) {
                $name = $model->attributes['facility'];
            }
            $model->attributes['name'] = $name;
            $model->attributes['facility'] = $name;
        });
    }

    public function roomFacilities()
    {
        return $this->hasMany(RoomFacilityModel::class, 'facility_id');
    }

    public function rooms()
    {
        return $this->belongsToMany(RoomModel::class, 'room_facilities', 'facility_id', 'room_id');
    }

    public function getNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['facility'] ?? '');
    }

    public function getFacilityAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['name'] ?? '');
    }
}
