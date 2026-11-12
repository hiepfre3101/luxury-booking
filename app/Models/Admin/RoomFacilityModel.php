<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class RoomFacilityModel extends Model
{
    protected $table = 'room_facilities';

    protected $fillable = [
        'room_id',
        'facility_id',
        'room_facility_id',
        'facilities_json',
        'description',
    ];

    protected static function booted()
    {
        static::saving(function (RoomFacilityModel $model) {
            // Đồng bộ hai cột khóa ngoại facility_id và room_facility_id
            $facId = $model->attributes['facility_id'] ?? ($model->attributes['room_facility_id'] ?? null);
            if ($model->isDirty('room_facility_id') && !$model->isDirty('facility_id') && is_numeric($model->attributes['room_facility_id'])) {
                $facId = (int)$model->attributes['room_facility_id'];
            } elseif ($model->isDirty('facility_id') && !$model->isDirty('room_facility_id') && is_numeric($model->attributes['facility_id'])) {
                $facId = (int)$model->attributes['facility_id'];
            }
            if (is_numeric($facId) && (int)$facId > 0) {
                $model->attributes['facility_id'] = (int)$facId;
                $model->attributes['room_facility_id'] = (int)$facId;
            }
        });
    }

    public function room()
    {
        return $this->belongsTo(RoomModel::class, 'room_id');
    }

    public function room_facility()
    {
        return $this->belongsTo(FacilityModel::class, 'room_facility_id');
    }

    public function facilityItem()
    {
        return $this->belongsTo(FacilityModel::class, 'facility_id');
    }

    public function facility()
    {
        return $this->belongsTo(FacilityModel::class, 'facility_id');
    }

    public function getFacilityIdsAttribute()
    {
        if (!empty($this->facilities_json)) {
            $decoded = json_decode($this->facilities_json, true);
            if (is_array($decoded) && !empty($decoded)) {
                return array_values(array_unique(array_map('intval', $decoded)));
            }
        }
        if (!empty($this->room_facility_id)) {
            $decoded = json_decode($this->room_facility_id, true);
            if (is_array($decoded) && !empty($decoded)) {
                return array_values(array_unique(array_map('intval', $decoded)));
            }
        }
        if (!empty($this->room_id)) {
            $ids = static::where('room_id', $this->room_id)
                ->whereNotNull('facility_id')
                ->pluck('facility_id')
                ->map(function ($v) {
                    return (int) $v;
                })
                ->filter()
                ->values()
                ->all();
            if (!empty($ids)) {
                return array_values(array_unique($ids));
            }
        }
        if (!empty($this->facility_id)) {
            return [(int) $this->facility_id];
        }
        if (!empty($this->room_facility_id) && is_numeric($this->room_facility_id)) {
            return [(int) $this->room_facility_id];
        }
        return [];
    }

    public function getFacilityIdsArrayAttribute()
    {
        return $this->facility_ids;
    }
}
