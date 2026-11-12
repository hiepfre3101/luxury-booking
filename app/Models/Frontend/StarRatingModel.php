<?php

namespace App\Models\Frontend;

use App\Models\Admin\HotelModel;
use App\Models\Admin\RoomModel;
use Illuminate\Database\Eloquent\Model;

class StarRatingModel extends Model
{
    protected $table = 'star_rating';

    const STATUS_APPROVED = 'approved';
    const STATUS_HIDDEN = 'hidden';
    const STATUS_PENDING = 'pending';

    const STATUS_LABELS = [
        'approved' => 'Hiển thị công khai',
        'hidden'   => 'Đã ẩn (Vi phạm)',
        'pending'  => 'Chờ kiểm duyệt',
    ];

    protected $fillable = [
        'guest_id',
        'hotel_id',
        'booking_id',
        'room_id',
        'level',
        'rating',
        'comment',
        'description',
        'is_approved',
        'status',
        'admin_reply',
    ];

    protected static function booted()
    {
        static::saving(function (StarRatingModel $model) {
            $rating = (int)($model->attributes['rating'] ?? ($model->attributes['level'] ?? 5));
            if ($model->isDirty('level') && !$model->isDirty('rating')) {
                $rating = (int)$model->attributes['level'];
            }
            $rating = max(1, min(5, $rating));
            $model->attributes['rating'] = $rating;
            $model->attributes['level'] = $rating;

            $desc = $model->attributes['description'] ?? ($model->attributes['comment'] ?? '');
            if ($model->isDirty('comment') && !$model->isDirty('description')) {
                $desc = $model->attributes['comment'];
            }
            $model->attributes['description'] = $desc;
            $model->attributes['comment'] = $desc;

            $status = $model->attributes['status'] ?? 'approved';
            if ($model->isDirty('is_approved') && !$model->isDirty('status')) {
                $status = ((int)$model->attributes['is_approved'] === 1) ? 'approved' : 'hidden';
            }
            if ($status === 1 || $status === '1') {
                $status = 'approved';
            } elseif ($status === 0 || $status === '0') {
                $status = 'hidden';
            }
            $model->attributes['status'] = $status;
            $model->attributes['is_approved'] = ($status === 'approved') ? 1 : 0;

            if (!empty($model->attributes['booking_id']) && (empty($model->attributes['room_id']) || empty($model->attributes['hotel_id']))) {
                $booking = BookingModel::find($model->attributes['booking_id']);
                if ($booking) {
                    if (empty($model->attributes['room_id']) && !empty($booking->room_id)) {
                        $model->attributes['room_id'] = $booking->room_id;
                    }
                    if (empty($model->attributes['hotel_id']) && !empty($booking->hotel_id)) {
                        $model->attributes['hotel_id'] = $booking->hotel_id;
                    }
                }
            }

            if (empty($model->attributes['hotel_id']) && !empty($model->attributes['room_id'])) {
                $room = RoomModel::find($model->attributes['room_id']);
                if ($room && !empty($room->hotel_id)) {
                    $model->attributes['hotel_id'] = $room->hotel_id;
                }
            }
        });
    }

    public function guest()
    {
        return $this->belongsTo(GuestModel::class, 'guest_id');
    }

    public function hotel()
    {
        return $this->belongsTo(HotelModel::class, 'hotel_id');
    }

    public function booking()
    {
        return $this->belongsTo(BookingModel::class, 'booking_id');
    }

    public function room()
    {
        return $this->belongsTo(RoomModel::class, 'room_id');
    }

    public function getRatingAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return (int) ($this->attributes['level'] ?? 5);
    }

    public function getLevelAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return (int) ($this->attributes['rating'] ?? 5);
    }

    public function getCommentAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }
        return $this->attributes['description'] ?? '';
    }

    public function getStatusLabelAttribute()
    {
        $st = (string) ($this->attributes['status'] ?? 'approved');
        if ($st === '1' || $st === 'approved') {
            return 'Hiển thị công khai';
        }
        if ($st === '0' || $st === 'hidden') {
            return 'Đã ẩn (Vi phạm)';
        }
        return 'Chờ kiểm duyệt';
    }
}
