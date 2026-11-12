<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{
    public $table = 'categories';

    protected $fillable = [
        'name',
        'category_name',
        'image',
        'category_image',
        'description',
        'status',
        'is_active',
    ];

    protected static function booted()
    {
        static::saving(function (CategoryModel $model) {
            $name = $model->attributes['name'] ?? ($model->attributes['category_name'] ?? '');
            if ($model->isDirty('category_name') && !$model->isDirty('name')) {
                $name = $model->attributes['category_name'];
            }
            $model->attributes['name'] = $name;
            $model->attributes['category_name'] = $name;

            $img = $model->attributes['image'] ?? ($model->attributes['category_image'] ?? null);
            if ($model->isDirty('category_image') && !$model->isDirty('image')) {
                $img = $model->attributes['category_image'];
            }
            $model->attributes['image'] = $img;
            $model->attributes['category_image'] = $img;
        });
    }

    public function hotels()
    {
        return $this->hasMany(HotelModel::class, 'category_id');
    }

    public function getNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['category_name'] ?? '');
    }

    public function getCategoryNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['name'] ?? '');
    }

    public function getImageAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['category_image'] ?? 'hotel-resto-1.jpg');
    }

    public function getCategoryImageAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['image'] ?? 'hotel-resto-1.jpg');
    }
}
