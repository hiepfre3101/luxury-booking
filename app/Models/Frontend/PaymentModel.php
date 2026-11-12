<?php

namespace App\Models\Frontend;

use Illuminate\Database\Eloquent\Model;

class PaymentModel extends Model
{
    protected $table = 'payment';

    protected $fillable = [
        'name',
        'payment_method',
        'code',
        'payment_code',
        'description',
        'status',
        'is_active',
    ];

    protected static function booted()
    {
        static::saving(function (PaymentModel $model) {
            $name = $model->attributes['name'] ?? ($model->attributes['payment_method'] ?? '');
            if ($model->isDirty('payment_method') && !$model->isDirty('name')) {
                $name = $model->attributes['payment_method'];
            }
            $model->attributes['name'] = $name;
            $model->attributes['payment_method'] = $name;

            $code = $model->attributes['code'] ?? ($model->attributes['payment_code'] ?? null);
            if ($model->isDirty('payment_code') && !$model->isDirty('code')) {
                $code = $model->attributes['payment_code'];
            }
            $model->attributes['code'] = $code;
            $model->attributes['payment_code'] = $code;
        });
    }

    public function bookings()
    {
        return $this->hasMany(BookingModel::class, 'payment_id');
    }

    public function getNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['payment_method'] ?? 'Thanh toán tại quầy');
    }

    public function getPaymentMethodAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['name'] ?? 'Thanh toán tại quầy');
    }

    public function getCodeAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['payment_code'] ?? '');
    }

    public function getPaymentCodeAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['code'] ?? '');
    }
}
