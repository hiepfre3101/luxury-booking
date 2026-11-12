<?php

namespace App\Repositories\Frontend;

use App\Models\Frontend\BookingModel;
use App\Repositories\BaseRepository;

class BookingRepository extends BaseRepository
{
    public function getModel()
    {
        return BookingModel::class;
    }

    public function getCompleteBooking($user, $time, $limit)
    {
        return $this->model->with(['room.hotel', 'room.type', 'payment', 'starRating'])
            ->where('guest_id', $user)
            ->where(function ($q) use ($time) {
                $q->where('status', 'checked_out')
                  ->orWhere(function ($sub) use ($time) {
                      $sub->where('status', '!=', 'cancelled')
                          ->whereRaw('DATE(check_out_date) < ?', [$time]);
                  });
            })
            ->orderBy('created_at', 'DESC')
            ->paginate($limit);
    }

    public function getIncompleteBooking($user, $time, $limit)
    {
        return $this->model->with(['room.hotel', 'room.type', 'payment', 'starRating'])
            ->where('guest_id', $user)
            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
            ->whereRaw('DATE(check_out_date) >= ?', [$time])
            ->orderBy('created_at', 'DESC')
            ->paginate($limit);
    }

    /**
     * Lấy danh sách các đơn đặt phòng còn hiệu lực giao với khoảng thời gian [$times[0], $times[1])
     */
    public function getBooking($times = [])
    {
        if (empty($times) || count($times) < 2) {
            return collect([]);
        }
        $checkIn = date('Y-m-d', strtotime($times[0]));
        $checkOut = date('Y-m-d', strtotime($times[1]));

        return $this->model->whereIn('status', BookingModel::ACTIVE_STATUSES)
            ->whereRaw('DATE(check_in_date) < ?', [$checkOut])
            ->whereRaw('DATE(check_out_date) > ?', [$checkIn])
            ->get();
    }
}
