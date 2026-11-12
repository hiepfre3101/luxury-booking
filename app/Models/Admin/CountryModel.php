<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class CountryModel extends Model
{
    protected $table = 'countries';

    protected $fillable = [
        'name',
        'country_name',
        'code',
        'country_code',
        'image',
        'description',
        'status',
        'is_active',
    ];

    protected static function booted()
    {
        static::saving(function (CountryModel $model) {
            $name = $model->attributes['name'] ?? ($model->attributes['country_name'] ?? '');
            if ($model->isDirty('country_name') && !$model->isDirty('name')) {
                $name = $model->attributes['country_name'];
            }
            $model->attributes['name'] = $name;
            $model->attributes['country_name'] = $name;

            $code = $model->attributes['code'] ?? ($model->attributes['country_code'] ?? null);
            if ($model->isDirty('country_code') && !$model->isDirty('code')) {
                $code = $model->attributes['country_code'];
            }
            $model->attributes['code'] = $code;
            $model->attributes['country_code'] = $code;
        });
    }

    public function provinces()
    {
        return $this->hasMany(ProvinceModel::class, 'country_id');
    }

    public function getNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['country_name'] ?? '');
    }

    public function getCountryNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['name'] ?? '');
    }

    public function getCodeAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['country_code'] ?? '');
    }

    public function getCountryCodeAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['code'] ?? '');
    }
}
