<?php

namespace App\Repositories\Frontend;

use App\Models\Frontend\StarRatingModel;
use App\Repositories\BaseRepository;

class StarRatingRepository extends BaseRepository
{
    public function getModel()
    {
        return StarRatingModel::class;
    }

    public function getStarRatingInHotel($hotel_id, $limit)
    {
        return $this->model->with(['guest', 'booking.room'])
            ->where('status', 'approved')
            ->whereHas('booking.room', function ($query) use ($hotel_id) {
                $query->where('hotel_id', $hotel_id);
            })
            ->orderBy('created_at', 'DESC')
            ->paginate($limit);
    }
}
