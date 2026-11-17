<?php

namespace App\Models\Frontend;

use App\Models\Admin\CouponModel;
use App\Models\Admin\HotelModel;
use App\Models\Admin\RoomModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class BookingModel extends Model
{
    protected $table = 'booking';

    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_CHECKED_IN = 'checked_in';
    const STATUS_CHECKED_OUT = 'checked_out';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_NO_SHOW = 'no_show';

    const PAYMENT_UNPAID = 'unpaid';
    const PAYMENT_PAID = 'paid';
    const PAYMENT_REFUNDED = 'refunded';
    const PAYMENT_FAILED = 'failed';

    const STATUS_LABELS = [
        'pending'     => 'Chờ xác nhận',
        'confirmed'   => 'Đã xác nhận',
        'checked_in'  => 'Đã nhận phòng',
        'checked_out' => 'Đã trả phòng',
        'cancelled'   => 'Đã hủy',
        'no_show'     => 'Vắng mặt (No-Show)',
    ];

    const PAYMENT_LABELS = [
        'unpaid'   => 'Chưa thanh toán',
        'paid'     => 'Đã thanh toán',
        'refunded' => 'Đã hoàn tiền',
        'failed'   => 'Thanh toán thất bại',
    ];

    const PAYMENT_STATUS_LABELS = self::PAYMENT_LABELS;

    /**
     * Trạng thái yêu cầu Check-in muộn (Late Arrival). Không phải trạng thái đơn:
     * đơn vẫn giữ status hiện tại (pending/confirmed), cờ này chỉ đánh dấu thêm.
     */
    const LATE_ARRIVAL_REQUESTED = 'requested';
    const LATE_ARRIVAL_CONFIRMED = 'confirmed';
    const LATE_ARRIVAL_REJECTED = 'rejected';

    const LATE_ARRIVAL_LABELS = [
        'requested' => 'Chờ khách sạn xác nhận',
        'confirmed' => 'Đã xác nhận',
        'rejected'  => 'Bị từ chối',
    ];

    /**
     * Các trạng thái đặt phòng đang có hiệu lực giữ phòng
     */
    const ACTIVE_STATUSES = ['pending', 'confirmed', 'checked_in'];

    /**
     * Ma trận chuyển đổi trạng thái hợp lệ (State Machine)
     */
    const ALLOWED_TRANSITIONS = [
        'pending'     => ['confirmed', 'cancelled', 'no_show'],
        'confirmed'   => ['checked_in', 'cancelled', 'no_show'],
        'checked_in'  => ['checked_out'],
        'checked_out' => [],
        'cancelled'   => [],
        'no_show'     => [],
    ];

    protected $fillable = [
        'booking_code',
        'guest_id',
        'hotel_id',
        'room_id',
        'name',
        'email',
        'phone',
        'phone_number',
        'address',
        'booking_date',
        'check_in_date',
        'check_out_date',
        'subtotal_price',
        'total_price',
        'quantity',
        'room_number',
        'number_room',
        'adults',
        'adult_number',
        'children',
        'children_number',
        'guests_count',
        'nights',
        'total_nights',
        'nights_count',
        'room_price_per_night',
        'discount_amount',
        'coupon_id',
        'coupon_code',
        'note',
        'booking_note',
        'admin_note',
        'cancel_reason',
        'cancelled_at',
        'checked_in_at',
        'checked_out_at',
        'payment_id',
        'is_payment',
        'status',
        'booking_status',
        'payment_status',
        'payment_reference',
        'transaction_ref',
        'late_arrival_status',
        'expected_arrival_date',
        'late_arrival_note',
        'late_arrival_requested_at',
        'late_arrival_confirmed_at',
        'late_arrival_confirmed_by',
        'no_show_fee',
    ];

    public static function generateBookingCode(): string
    {
        return 'BK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
    }

    /**
     * Laravel 6 không gọi static booted() (chỉ có từ Laravel 7), nên phải đăng ký sự kiện trong boot().
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function (BookingModel $model) {
            // Đồng bộ cột trạng thái (status / booking_status)
            $st = $model->attributes['status'] ?? ($model->attributes['booking_status'] ?? 'pending');
            if (!empty($model->attributes['booking_status']) && $model->isDirty('booking_status') && !$model->isDirty('status')) {
                $st = $model->attributes['booking_status'];
            }
            $model->attributes['status'] = $st;
            $model->attributes['booking_status'] = $st;

            // Đồng bộ cột số lượng phòng (quantity / room_number / number_room)
            $qty = max(1, (int)($model->attributes['room_number'] ?? ($model->attributes['quantity'] ?? ($model->attributes['number_room'] ?? 1))));
            if ($model->isDirty('quantity') && !$model->isDirty('room_number')) {
                $qty = max(1, (int)$model->attributes['quantity']);
            } elseif ($model->isDirty('number_room') && !$model->isDirty('room_number')) {
                $qty = max(1, (int)$model->attributes['number_room']);
            }
            $model->attributes['quantity'] = $qty;
            $model->attributes['room_number'] = $qty;
            $model->attributes['number_room'] = $qty;

            // Đồng bộ cột người lớn (adults / adult_number) và trẻ em (children / children_number)
            $adults = max(1, (int)($model->attributes['adults'] ?? ($model->attributes['adult_number'] ?? 2)));
            if ($model->isDirty('adult_number') && !$model->isDirty('adults')) {
                $adults = max(1, (int)$model->attributes['adult_number']);
            }
            $model->attributes['adults'] = $adults;
            $model->attributes['adult_number'] = $adults;

            $children = max(0, (int)($model->attributes['children'] ?? ($model->attributes['children_number'] ?? 0)));
            if ($model->isDirty('children_number') && !$model->isDirty('children')) {
                $children = max(0, (int)$model->attributes['children_number']);
            }
            $model->attributes['children'] = $children;
            $model->attributes['children_number'] = $children;
            $model->attributes['guests_count'] = $adults + $children;

            // Đồng bộ cột số đêm lưu trú (nights / total_nights / nights_count)
            $nights = max(1, (int)($model->attributes['nights'] ?? ($model->attributes['total_nights'] ?? ($model->attributes['nights_count'] ?? 1))));
            if ($model->isDirty('total_nights') && !$model->isDirty('nights')) {
                $nights = max(1, (int)$model->attributes['total_nights']);
            } elseif ($model->isDirty('nights_count') && !$model->isDirty('nights')) {
                $nights = max(1, (int)$model->attributes['nights_count']);
            }
            $model->attributes['nights'] = $nights;
            $model->attributes['total_nights'] = $nights;
            $model->attributes['nights_count'] = $nights;

            // Đồng bộ cột số điện thoại (phone / phone_number)
            $phone = $model->attributes['phone_number'] ?? ($model->attributes['phone'] ?? '');
            if ($model->isDirty('phone') && !$model->isDirty('phone_number')) {
                $phone = $model->attributes['phone'];
            }
            $model->attributes['phone'] = $phone;
            $model->attributes['phone_number'] = $phone;

            // Đồng bộ cột ghi chú (note / message / booking_note)
            if ($model->isDirty('note') && !$model->isDirty('message')) {
                $model->attributes['message'] = $model->attributes['note'];
                $model->attributes['booking_note'] = $model->attributes['note'];
            } elseif ($model->isDirty('message') && !$model->isDirty('note')) {
                $model->attributes['note'] = $model->attributes['message'];
                $model->attributes['booking_note'] = $model->attributes['message'];
            } elseif ($model->isDirty('booking_note') && !$model->isDirty('note')) {
                $model->attributes['note'] = $model->attributes['booking_note'];
                $model->attributes['message'] = $model->attributes['booking_note'];
            }

            // Đồng bộ trạng thái thanh toán (payment_status / is_payment)
            if ($model->isDirty('payment_status') && !$model->isDirty('is_payment')) {
                $model->attributes['is_payment'] = ($model->attributes['payment_status'] === self::PAYMENT_PAID) ? 1 : 0;
            } elseif ($model->isDirty('is_payment') && !$model->isDirty('payment_status')) {
                $model->attributes['payment_status'] = ((int)$model->attributes['is_payment'] === 1) ? self::PAYMENT_PAID : self::PAYMENT_UNPAID;
            }

            // Đồng bộ khóa ngoại mã giảm giá (coupon_id / coupon_code)
            if ($model->isDirty('coupon_code') && empty($model->attributes['coupon_code'])) {
                $model->attributes['coupon_id'] = null;
            } elseif (!empty($model->attributes['coupon_code']) && (empty($model->attributes['coupon_id']) || $model->isDirty('coupon_code'))) {
                $couponId = CouponModel::where('code', strtoupper(trim((string)$model->attributes['coupon_code'])))->value('id');
                if ($couponId) {
                    $model->attributes['coupon_id'] = $couponId;
                }
            } elseif (!empty($model->attributes['coupon_id']) && empty($model->attributes['coupon_code'])) {
                $couponCode = CouponModel::where('id', (int)$model->attributes['coupon_id'])->value('code');
                if ($couponCode) {
                    $model->attributes['coupon_code'] = $couponCode;
                }
            }

            // Tự động gán hotel_id từ room_id nếu chưa có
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

    public function room()
    {
        return $this->belongsTo(RoomModel::class, 'room_id');
    }

    public function hotel()
    {
        return $this->belongsTo(HotelModel::class, 'hotel_id');
    }

    public function starRating()
    {
        return $this->hasOne(StarRatingModel::class, 'booking_id');
    }

    public function payment()
    {
        return $this->belongsTo(PaymentModel::class, 'payment_id');
    }

    public function coupon()
    {
        return $this->belongsTo(CouponModel::class, 'coupon_id');
    }

    public function statusHistories()
    {
        return $this->hasMany(BookingStatusHistoryModel::class, 'booking_id')->orderBy('created_at', 'desc');
    }

    public function getBookingStatusAttribute($value)
    {
        if (!empty($value) && array_key_exists($value, self::STATUS_LABELS)) {
            return $value;
        }
        $rawSt = $this->attributes['status'] ?? 'pending';
        if (array_key_exists((string)$rawSt, self::STATUS_LABELS)) {
            return (string)$rawSt;
        }
        $intMap = ['0' => 'pending', '1' => 'confirmed', '2' => 'cancelled', '3' => 'checked_in', '4' => 'checked_out'];
        return $intMap[(string)$rawSt] ?? 'pending';
    }

    public function getPhoneAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['phone_number'] ?? '');
    }

    public function getPhoneNumberAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['phone'] ?? '');
    }

    public function getRoomNumberAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return max(1, (int) ($this->attributes['quantity'] ?? 1));
    }

    public function getQuantityAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return max(1, (int) ($this->attributes['number_room'] ?? 1));
    }

    public function getTotalNightsAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        if (!empty($this->attributes['nights_count']) && $this->attributes['nights_count'] > 0) {
            return (int) $this->attributes['nights_count'];
        }
        if (!empty($this->attributes['check_in_date']) && !empty($this->attributes['check_out_date'])) {
            return max(1, Carbon::parse($this->attributes['check_in_date'])->startOfDay()->diffInDays(Carbon::parse($this->attributes['check_out_date'])->startOfDay()));
        }
        return 1;
    }

    public function canTransitionTo($targetStatus)
    {
        $current = $this->booking_status;
        if ($current === $targetStatus) {
            return true;
        }
        $allowed = self::ALLOWED_TRANSITIONS[$current] ?? [];
        return in_array($targetStatus, $allowed, true);
    }

    public function getFreeCancelDeadlineAttribute(): ?Carbon
    {
        if (empty($this->check_in_date)) {
            return null;
        }
        try {
            // Giờ nhận phòng tiêu chuẩn là 14:00; hạn hủy miễn phí là trước đó 24 giờ
            return Carbon::parse($this->check_in_date)->startOfDay()->addHours(14)->subHours(24);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Đơn có yêu cầu Check-in muộn đã được khách sạn xác nhận hay chưa.
     */
    public function hasConfirmedLateArrival(): bool
    {
        return ($this->late_arrival_status ?? null) === self::LATE_ARRIVAL_CONFIRMED
            && !empty($this->expected_arrival_date);
    }

    /**
     * Số đêm giữ phòng (khách chưa đến nhưng khách sạn vẫn giữ phòng & tính 100% giá):
     * từ ngày nhận phòng đến trước ngày dự kiến đến đã được xác nhận.
     */
    public function getHeldNightsAttribute(): int
    {
        if (!$this->hasConfirmedLateArrival() || empty($this->check_in_date)) {
            return 0;
        }
        $checkIn = Carbon::parse($this->check_in_date)->startOfDay();
        $arrival = Carbon::parse($this->expected_arrival_date)->startOfDay();
        if ($arrival->lte($checkIn)) {
            return 0;
        }
        return min(max(0, (int)$this->total_nights - 1), $checkIn->diffInDays($arrival));
    }

    /**
     * Giá trung bình 1 đêm của đơn (đã gồm số phòng và chiết khấu).
     */
    public function getNightlyRateAttribute(): float
    {
        return (float)$this->total_price / max(1, (int)$this->total_nights);
    }

    /**
     * Ngày khách được kỳ vọng có mặt muộn nhất: ngày dự kiến đến (nếu đã xác nhận check-in muộn)
     * hoặc ngày nhận phòng. Hết ngày này mà khách chưa đến thì mới được ghi nhận No-Show.
     */
    public function getArrivalDeadlineDateAttribute(): ?Carbon
    {
        if (empty($this->check_in_date)) {
            return null;
        }
        $date = $this->hasConfirmedLateArrival() ? $this->expected_arrival_date : $this->check_in_date;
        return Carbon::parse($date)->startOfDay();
    }

    /**
     * Chỉ được ghi nhận No-Show sau giờ chốt (qua nửa đêm của ngày khách phải có mặt).
     */
    public function canBeMarkedNoShow(): bool
    {
        if (!in_array($this->booking_status, [self::STATUS_PENDING, self::STATUS_CONFIRMED], true)) {
            return false;
        }
        $deadline = $this->arrival_deadline_date;
        return $deadline !== null && Carbon::today()->gt($deadline);
    }

    /**
     * Số đêm bị tính phí khi No-Show: các đêm đã giữ phòng + đêm của ngày dự kiến đến
     * (mặc định 1 đêm nếu không có check-in muộn), không vượt quá tổng số đêm.
     */
    public function getNoShowChargeNightsAttribute(): int
    {
        return min(max(1, (int)$this->total_nights), $this->held_nights + 1);
    }

    /**
     * Khách có thể gửi yêu cầu Check-in muộn: đơn đang hoạt động, chưa được xác nhận check-in muộn
     * và vẫn còn ít nhất 1 ngày hợp lệ (>= hôm nay và < ngày trả phòng).
     */
    public function canRequestLateArrival(): bool
    {
        if (!in_array($this->booking_status, [self::STATUS_PENDING, self::STATUS_CONFIRMED], true)) {
            return false;
        }
        if ($this->hasConfirmedLateArrival() || empty($this->check_out_date)) {
            return false;
        }
        return Carbon::today()->lt(Carbon::parse($this->check_out_date)->startOfDay());
    }

    /**
     * Khoảng ngày hợp lệ cho ngày dự kiến đến: [max(ngày nhận phòng, hôm nay), ngày trả phòng - 1].
     */
    public function getLateArrivalDateRangeAttribute(): array
    {
        $checkIn = Carbon::parse($this->check_in_date)->startOfDay();
        $min = $checkIn->gt(Carbon::today()) ? $checkIn : Carbon::today();
        $max = Carbon::parse($this->check_out_date)->startOfDay()->subDay();
        return [$min, $max];
    }

    public function getLateArrivalLabelAttribute(): string
    {
        return self::LATE_ARRIVAL_LABELS[$this->late_arrival_status ?? ''] ?? '';
    }

    public function canBeCancelledByGuest()
    {
        $current = $this->booking_status;
        if (!in_array($current, ['pending', 'confirmed'], true)) {
            return false;
        }
        $deadline = $this->free_cancel_deadline;
        if ($deadline && Carbon::now()->gt($deadline)) {
            return false;
        }
        return true;
    }

    public function canBeReviewed()
    {
        $current = $this->booking_status;
        if ($current === 'cancelled') {
            return false;
        }
        $isCheckedOut = ($current === 'checked_out')
            || (Carbon::now('Asia/Ho_Chi_Minh')->format('Y-m-d') > Carbon::parse($this->check_out_date)->format('Y-m-d'));
        return $isCheckedOut && !$this->starRating()->exists();
    }

    public function getStatusLabelAttribute()
    {
        return self::STATUS_LABELS[$this->booking_status] ?? 'Chờ xác nhận';
    }

    public function getStatusBadgeAttribute()
    {
        $map = [
            'pending'     => 'warning',
            'confirmed'   => 'info',
            'checked_in'  => 'primary',
            'checked_out' => 'success',
            'cancelled'   => 'danger',
            'no_show'     => 'dark',
        ];
        return $map[$this->booking_status] ?? 'secondary';
    }

    public function getPaymentStatusLabelAttribute()
    {
        $map = [
            'unpaid'   => 'Chưa thanh toán',
            'paid'     => 'Đã thanh toán',
            'refunded' => 'Đã hoàn tiền',
            'failed'   => 'Thanh toán lỗi',
        ];
        return $map[$this->payment_status ?? 'unpaid'] ?? 'Chưa thanh toán';
    }

    public function getPaymentStatusBadgeAttribute()
    {
        $map = [
            'unpaid'   => 'secondary',
            'paid'     => 'success',
            'refunded' => 'info',
            'failed'   => 'danger',
        ];
        return $map[$this->payment_status ?? 'unpaid'] ?? 'secondary';
    }

    /**
     * Nghiệp vụ Quản trị: Trích xuất số phòng vật lý cụ thể (P.101, P.102) được gán trong đơn
     * (Lưu cấu trúc trong admin_note, không cần thêm bảng).
     */
    public function getAllocatedRoomNumbersAttribute(): string
    {
        $text = (string)($this->admin_note ?? '');
        if (preg_match('/\[Phòng gán:\s*([^\]]+)\]/u', $text, $matches)) {
            return trim($matches[1]);
        }
        return '';
    }

    /**
     * Nghiệp vụ Quản trị: Trích xuất phụ thu phát sinh Minibar / Dịch vụ / Check-in sớm
     */
    public function getExtraChargesAttribute(): int
    {
        $text = (string)($this->admin_note ?? '');
        if (preg_match('/\[Phụ thu:\s*\+?([\d\.,]+)\s*VNĐ/u', $text, $matches)) {
            return (int)str_replace(['.', ','], '', $matches[1]);
        }
        return 0;
    }

    /**
     * Chi tiết danh mục dịch vụ phụ thu (Minibar, giặt là, xe đưa đón...)
     */
    public function getExtraChargesDetailAttribute(): string
    {
        $text = (string)($this->admin_note ?? '');
        if (preg_match('/\[Chi tiết phụ thu:\s*([^\]]+)\]/u', $text, $matches)) {
            return trim($matches[1]);
        }
        return '';
    }

    /**
     * Tổng số tiền thanh toán cuối cùng (Bao gồm tiền phòng gốc + phụ thu Minibar / dịch vụ)
     */
    public function getFinalBillTotalAttribute(): int
    {
        return (int)$this->total_price + $this->extra_charges;
    }
}
