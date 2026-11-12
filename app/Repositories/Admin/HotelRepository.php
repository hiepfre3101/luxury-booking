<?php

namespace App\Repositories\Admin;

use App\Models\Admin\HotelModel;
use App\Repositories\Admin\HotelRepositoryInterface;
use App\Repositories\BaseRepository;

class HotelRepository extends BaseRepository implements HotelRepositoryInterface
{
    public function getModel()
    {
        return HotelModel::class;
    }

    public function getHotel($province_id, $person_number, $limit)
    {
        $query = $this->model->with(['province', 'category', 'rooms.type'])
            ->where('is_active', 1);

        if (!empty($province_id)) {
            $query->where('province_id', $province_id);
        }

        if (!empty($person_number)) {
            $query->whereHas('rooms', function ($q) use ($person_number) {
                $q->where('status', '!=', 'inactive')
                  ->where(function ($sub) use ($person_number) {
                      $sub->where('capacity', '>=', $person_number)
                          ->orWhereHas('type', function ($tq) use ($person_number) {
                              $tq->where('person_number', '>=', $person_number);
                          });
                  });
            });
        }

        return $query->paginate($limit);
    }

    public function search($keyword)
    {
        $query = $this->model->with(['province.country', 'category'])->orderBy('created_at', 'DESC');
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('hotel_name', 'LIKE', "%{$keyword}%")
                  ->orWhere('hotel_email', 'LIKE', "%{$keyword}%")
                  ->orWhere('hotel_phone', 'LIKE', "%{$keyword}%")
                  ->orWhere('hotel_address', 'LIKE', "%{$keyword}%")
                  ->orWhere('hotel_website', 'LIKE', "%{$keyword}%");
            });
        }
        return $query->paginate(10);
    }
}
