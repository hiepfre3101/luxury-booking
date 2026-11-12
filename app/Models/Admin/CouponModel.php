<?php

namespace App\Models\Admin;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class CouponModel extends Model
{
    protected $table = 'coupons';

    protected $fillable = [
        'code',
        'name',
        'title',
        'discount_type',
        'discount_value',
        'min_order_amount',
        'max_discount_amount',
        'usage_limit',
        'used_count',
        'start_date',
        'end_date',
        'description',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_active'  => 'boolean',
    ];

    public function getNameAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['title'] ?? $this->code);
    }

    public function getTitleAttribute($value)
    {
        return !empty($value) ? $value : ($this->attributes['name'] ?? $this->code);
    }

    /**
     * Kiểm tra mã giảm giá hiện đang còn hiệu lực theo trạng thái, thời hạn và tổng lượt dùng.
     */
    public function isValidNow(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $today = Carbon::now('Asia/Ho_Chi_Minh')->format('Y-m-d');
        if ($this->start_date && $today < Carbon::parse($this->start_date)->format('Y-m-d')) {
            return false;
        }
        if ($this->end_date && $today > Carbon::parse($this->end_date)->format('Y-m-d')) {
            return false;
        }
        if ($this->usage_limit > 0 && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function validateForOrder($orderAmount, $guestId = null, ?string $guestEmail = null)
    {
        if (!$this->is_active) {
            return [false, 'Mã giảm giá này hiện đang tạm ngừng áp dụng.', 0];
        }

        $today = Carbon::now('Asia/Ho_Chi_Minh')->format('Y-m-d');
        if ($this->start_date && $today < Carbon::parse($this->start_date)->format('Y-m-d')) {
            return [false, 'Mã giảm giá chưa đến thời gian có hiệu lực.', 0];
        }
        if ($this->end_date && $today > Carbon::parse($this->end_date)->format('Y-m-d')) {
            return [false, 'Mã giảm giá đã hết hạn sử dụng.', 0];
        }
        if ($this->usage_limit > 0 && $this->used_count >= $this->usage_limit) {
            return [false, 'Mã giảm giá đã hết lượt sử dụng.', 0];
        }
        if ($orderAmount < $this->min_order_amount) {
            return [
                false,
                'Đơn đặt phòng cần đạt tối thiểu ' . number_format($this->min_order_amount, 0, ',', '.') . ' VNĐ để áp dụng mã này.',
                0
            ];
        }

        // Kiểm tra giới hạn sử dụng mã giảm giá trên từng khách hàng (Per-Customer Coupon Limit)
        if ($guestId || !empty($guestEmail)) {
            $normalizedEmail = !empty($guestEmail) ? strtolower(trim($guestEmail)) : null;
            $customerUsedBookings = \App\Models\Frontend\BookingModel::where('coupon_code', $this->code)
                ->where('status', '!=', \App\Models\Frontend\BookingModel::STATUS_CANCELLED)
                ->where(function ($q) use ($guestId, $normalizedEmail) {
                    if ($guestId && $normalizedEmail) {
                        $q->where('guest_id', (int) $guestId)
                            ->orWhereRaw('LOWER(email) = ?', [$normalizedEmail]);
                    } elseif ($guestId) {
                        $q->where('guest_id', (int) $guestId);
                    } elseif ($normalizedEmail) {
                        $q->whereRaw('LOWER(email) = ?', [$normalizedEmail]);
                    }
                })
                ->get(['id', 'booking_code', 'transaction_ref']);

            // Nếu đặt gộp nhiều phòng (chung transaction_ref GRP-...), chỉ tính là 1 lần sử dụng đơn hàng
            $distinctOrderKeys = $customerUsedBookings->map(function ($b) {
                if (!empty($b->transaction_ref) && strpos((string) $b->transaction_ref, 'GRP-') === 0) {
                    return $b->transaction_ref;
                }
                return $b->booking_code ?: ('ID-' . $b->id);
            })->unique()->count();

            $perCustomerLimit = (stripos((string) $this->code, 'WELCOME') === 0) ? 1 : 3;
            if ($distinctOrderKeys >= $perCustomerLimit) {
                return [
                    false,
                    "Bạn đã sử dụng mã ưu đãi {$this->code} đạt giới hạn tối đa ({$perCustomerLimit} lần/khách hàng).",
                    0
                ];
            }
        }

        $discount = $this->calculateDiscount($orderAmount);
        return [true, 'Áp dụng mã ưu đãi thành công!', $discount];
    }

    public function calculateDiscount($orderAmount)
    {
        if ($this->discount_type === 'percent') {
            $discount = (int) round(($orderAmount * $this->discount_value) / 100);
            if ($this->max_discount_amount && $this->max_discount_amount > 0) {
                $discount = min($discount, (int) $this->max_discount_amount);
            }
        } else {
            $discount = (int) $this->discount_value;
        }

        return max(0, min((int) $orderAmount, $discount));
    }
}
