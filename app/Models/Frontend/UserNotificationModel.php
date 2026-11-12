<?php

namespace App\Models\Frontend;

use Illuminate\Database\Eloquent\Model;

class UserNotificationModel extends Model
{
    protected $table = 'user_notifications';

    protected $fillable = [
        'guest_id',
        'booking_id',
        'title',
        'message',
        'type',
        'is_read',
    ];

    public function guest()
    {
        return $this->belongsTo(GuestModel::class, 'guest_id');
    }

    public function booking()
    {
        return $this->belongsTo(BookingModel::class, 'booking_id');
    }
}
