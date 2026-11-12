<?php

namespace App\Repositories\Admin;

use App\Models\Admin\RoomModel;
use App\Repositories\BaseRepository;

class RoomRepository extends BaseRepository implements RoomRepositoryInterface
{
    public function getModel()
    {
        return RoomModel::class;
    }

    public function getRoom($hotel_id, $person_number, $times = [])
    {
        $query = $this->model->with(['hotel', 'type', 'roomFacilities'])
            ->where('hotel_id', $hotel_id)
            ->where('room_number', '>', 0)
            ->whereNotIn('status', ['maintenance', 'inactive']);

        if (!empty($person_number)) {
            $query->where(function ($q) use ($person_number) {
                $q->where('capacity', '>=', $person_number)
                  ->orWhereHas('type', function ($tq) use ($person_number) {
                      $tq->where('person_number', '>=', $person_number);
                  });
            });
        }

        $rooms = $query->get();

        // Nếu có truyền khoảng thời gian [check_in, check_out], tính số phòng trống thực tế và chỉ trả về phòng còn trống
        if (is_array($times) && count($times) === 2 && !empty($times[0]) && !empty($times[1])) {
            return $rooms->filter(function (RoomModel $room) use ($times) {
                $available = $room->getAvailableQuantity($times[0], $times[1]);
                $room->available_rooms = $available;
                return $available > 0;
            })->values();
        }

        foreach ($rooms as $room) {
            $room->available_rooms = $room->room_number;
        }

        return $rooms;
    }

    public function search($keyword)
    {
        $query = $this->model->with(['hotel.province', 'type'])->orderBy('created_at', 'DESC');
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('room_name', 'LIKE', "%{$keyword}%")
                  ->orWhere('room_code', 'LIKE', "%{$keyword}%")
                  ->orWhereHas('hotel', function ($hq) use ($keyword) {
                      $hq->where('hotel_name', 'LIKE', "%{$keyword}%");
                  })
                  ->orWhereHas('type', function ($tq) use ($keyword) {
                      $tq->where('room_type', 'LIKE', "%{$keyword}%");
                  });
            });
        }
        return $query->paginate(10);
    }
}
