<?php

namespace App\Models\Frontend;

use Illuminate\Database\Eloquent\Model;

class BookingStatusHistoryModel extends Model
{
    protected $table = 'booking_status_histories';

    protected $fillable = [
        'booking_id',
        'from_status',
        'to_status',
        'changed_by_type',
        'changed_by_id',
        'changed_by_name',
        'note',
    ];

    public function booking()
    {
        return $this->belongsTo(BookingModel::class, 'booking_id');
    }
}
