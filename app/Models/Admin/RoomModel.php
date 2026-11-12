<?php

namespace App\Models\Admin;

use App\Models\Frontend\BookingModel;
use App\Models\Frontend\StarRatingModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class RoomModel extends Model
{
    protected $table = 'room';

    const STATUS_AVAILABLE = 'available';
    const STATUS_OCCUPIED = 'occupied';
    const STATUS_MAINTENANCE = 'maintenance';
    const STATUS_INACTIVE = 'inactive';

    const STATUS_LABELS = [
        'available'   => 'Đang trống / Sẵn sàng',
        'occupied'    => 'Đang sử dụng',
        'maintenance' => 'Đang bảo trì',
        'inactive'    => 'Ngừng kinh doanh',
    ];

    protected $fillable = [
        'hotel_id',
        'room_type_id',
        'room_code',
        'name',
        'room_name',
        'price',
        'room_price',
        'quantity',
        'room_number',
        'area',
        'capacity',
        'number_people',
        'max_children',
        'image',
        'images',
        'room_images',
        'gallery_images',
        'thumbnail',
        'description',
        'status',
        'availability_status',
    ];

    public function hotel()
    {
        return $this->belongsTo(HotelModel::class, 'hotel_id');
    }

    public function type()
    {
        return $this->belongsTo(RoomTypeModel::class, 'room_type_id');
    }

    public function roomType()
    {
        return $this->belongsTo(RoomTypeModel::class, 'room_type_id');
    }

    public function facility()
    {
        return $this->hasOne(RoomFacilityModel::class, 'room_id');
    }

    public function roomFacilities()
    {
        return $this->hasMany(RoomFacilityModel::class, 'room_id');
    }

    public function facilities()
    {
        return $this->belongsToMany(FacilityModel::class, 'room_facilities', 'room_id', 'facility_id');
    }

    public function bookings()
    {
        return $this->hasMany(BookingModel::class, 'room_id');
    }

    public function reviews()
    {
        return $this->hasMany(StarRatingModel::class, 'room_id');
    }

    public function approvedReviews()
    {
        return $this->hasMany(StarRatingModel::class, 'room_id')->where('status', 'approved');
    }

    public function getAverageRatingAttribute()
    {
        if ($this->relationLoaded('approvedReviews')) {
            $list = $this->getRelation('approvedReviews');
            if ($list->isEmpty()) {
                return 5.0;
            }
            return round($list->avg(function ($r) {
                return (float)$r->rating;
            }), 1);
        }
        if ($this->relationLoaded('reviews')) {
            $list = $this->getRelation('reviews')->where('status', 'approved');
            if ($list->isEmpty()) {
                return 5.0;
            }
            return round($list->avg(function ($r) {
                return (float)$r->rating;
            }), 1);
        }
        $avg = $this->approvedReviews()->avg('rating');
        return $avg !== null ? round((float)$avg, 1) : 5.0;
    }

    public function getReviewCountDisplayAttribute()
    {
        if ($this->relationLoaded('approvedReviews')) {
            return $this->getRelation('approvedReviews')->count();
        }
        if ($this->relationLoaded('reviews')) {
            return $this->getRelation('reviews')->where('status', 'approved')->count();
        }
        return 0;
    }

    protected static function booted()
    {
        static::saving(function (RoomModel $room) {
            if (!empty($room->attributes['name']) && empty($room->attributes['room_name'])) {
                $room->attributes['room_name'] = $room->attributes['name'];
            } elseif (!empty($room->attributes['room_name']) && empty($room->attributes['name'])) {
                $room->attributes['name'] = $room->attributes['room_name'];
            }

            $price = (int)($room->attributes['price'] ?? ($room->attributes['room_price'] ?? 0));
            if ($room->isDirty('room_price') && !$room->isDirty('price')) {
                $price = (int)$room->attributes['room_price'];
            }
            $room->attributes['price'] = $price;
            $room->attributes['room_price'] = $price;

            $qty = max(1, (int)($room->attributes['quantity'] ?? ($room->attributes['room_number'] ?? 1)));
            if ($room->isDirty('room_number') && !$room->isDirty('quantity')) {
                $qty = max(1, (int)$room->attributes['room_number']);
            }
            $room->attributes['quantity'] = $qty;
            $room->attributes['room_number'] = $qty;

            $st = $room->attributes['status'] ?? ($room->attributes['availability_status'] ?? self::STATUS_AVAILABLE);
            if ($room->isDirty('availability_status') && !$room->isDirty('status')) {
                $st = $room->attributes['availability_status'];
            }
            $room->attributes['status'] = $st;
            $room->attributes['availability_status'] = $st;

            $gallery = $room->attributes['gallery_images'] ?? ($room->attributes['room_images'] ?? ($room->attributes['images'] ?? null));
            if ($room->isDirty('images') && !$room->isDirty('gallery_images')) {
                $gallery = $room->attributes['images'];
            } elseif ($room->isDirty('room_images') && !$room->isDirty('gallery_images')) {
                $gallery = $room->attributes['room_images'];
            }
            if ($gallery !== null) {
                $room->attributes['images'] = $gallery;
                $room->attributes['room_images'] = $gallery;
                $room->attributes['gallery_images'] = $gallery;
            }
        });
    }

    public function getNameAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }
        if (!empty($this->attributes['room_name'])) {
            return $this->attributes['room_name'];
        }
        $typeName = $this->type ? $this->type->name : 'Phòng tiêu chuẩn';
        $code = !empty($this->attributes['room_code']) ? ' (' . $this->attributes['room_code'] . ')' : '';
        return $typeName . $code;
    }

    public function getRoomNameAttribute($value)
    {
        return !empty($value) ? $value : $this->name;
    }

    public function getDisplayNameAttribute()
    {
        return $this->name;
    }

    public function getPriceAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return (int) ($this->attributes['room_price'] ?? 0);
    }

    public function getRoomPriceAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return (int) ($this->attributes['price'] ?? 0);
    }

    public function getFinalPriceAttribute()
    {
        $sale = (int)($this->attributes['sale_price'] ?? 0);
        if ($sale > 0 && $sale < $this->price) {
            return $sale;
        }
        return $this->price;
    }

    public function getDiscountPercentAttribute($value)
    {
        if (!empty($value) && (int)$value > 0) {
            return (int)$value;
        }
        $base = $this->price;
        $final = $this->final_price;
        if ($base > 0 && $final < $base) {
            return (int)round((($base - $final) / $base) * 100);
        }
        return 0;
    }

    public function getQuantityAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return max(1, (int) ($this->attributes['room_number'] ?? 1));
    }

    public function getRoomNumberAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return max(1, (int) ($this->attributes['quantity'] ?? 1));
    }

    public function getMaxCapacityAttribute()
    {
        if (!empty($this->attributes['capacity']) && $this->attributes['capacity'] > 0) {
            return (int) $this->attributes['capacity'];
        }
        if (!empty($this->attributes['number_people']) && $this->attributes['number_people'] > 0) {
            return (int) $this->attributes['number_people'];
        }
        return $this->type ? (int) $this->type->person_number : 2;
    }

    public function getMaxGuestsAttribute()
    {
        return $this->max_capacity + (int) ($this->attributes['max_children'] ?? 1);
    }

    public function getNumberPeopleAttribute($value)
    {
        if (!empty($value) && $value > 0) {
            return (int) $value;
        }
        return $this->max_capacity;
    }

    public function getRoomAreaAttribute()
    {
        if (!empty($this->area) && $this->area > 0) {
            return (int) $this->area;
        }
        return ($this->type && !empty($this->type->area)) ? (int) $this->type->area : 30;
    }

    public function getImageAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }
        if (!empty($this->attributes['thumbnail'])) {
            return $this->attributes['thumbnail'];
        }
        return 'hotel-resto-1.jpg';
    }

    public function getImageListAttribute()
    {
        $images = [];
        if (!empty($this->attributes['image'])) {
            $images[] = $this->attributes['image'];
        }
        if (!empty($this->attributes['thumbnail'])) {
            $images[] = $this->attributes['thumbnail'];
        }
        $rawGallery = $this->attributes['gallery_images'] ?? ($this->attributes['room_images'] ?? ($this->attributes['images'] ?? null));
        if (!empty($rawGallery)) {
            $decoded = json_decode($rawGallery, true);
            if (is_array($decoded)) {
                foreach ($decoded as $img) {
                    if (!empty($img) && !in_array($img, $images)) {
                        $images[] = trim($img);
                    }
                }
            }
        }
        if (empty($images)) {
            $images[] = 'hotel-resto-1.jpg';
        }
        return $images;
    }

    public function getPrimaryImageAttribute()
    {
        $list = $this->image_list;
        return $list[0] ?? 'hotel-resto-1.jpg';
    }

    public function getDecodedImagesAttribute(): array
    {
        return $this->image_list;
    }

    public function getGalleryListAttribute(): array
    {
        return $this->image_list;
    }

    public function getAllFacilityIdsAttribute(): array
    {
        $ids = [];
        foreach ($this->roomFacilities as $rf) {
            if (!empty($rf->facility_id)) {
                $ids[] = (int) $rf->facility_id;
            }
            if (!empty($rf->facilities_json)) {
                $dec = json_decode($rf->facilities_json, true);
                if (is_array($dec)) {
                    $ids = array_merge($ids, array_map('intval', $dec));
                }
            }
            if (!empty($rf->room_facility_id)) {
                $dec = json_decode($rf->room_facility_id, true);
                if (is_array($dec)) {
                    $ids = array_merge($ids, array_map('intval', $dec));
                } elseif (is_numeric($rf->room_facility_id)) {
                    $ids[] = (int) $rf->room_facility_id;
                }
            }
        }
        return array_values(array_unique(array_filter($ids)));
    }

    public function getFacilityObjectsAttribute()
    {
        $ids = $this->all_facility_ids;
        if (empty($ids)) {
            return collect([]);
        }
        return FacilityModel::whereIn('id', $ids)->get();
    }

    public function getFacilitiesCollectionAttribute()
    {
        return $this->facility_objects;
    }

    public function getAvailableQuantity($checkInDate = null, $checkOutDate = null, $excludeBookingId = null)
    {
        $statusVal = $this->attributes['availability_status'] ?? ($this->attributes['status'] ?? 'available');
        if (in_array((string)$statusVal, ['maintenance', 'inactive', '0'], true)) {
            return 0;
        }

        $totalUnits = max(0, (int) $this->quantity);
        if ($totalUnits === 0) {
            return 0;
        }

        if (empty($checkInDate) || empty($checkOutDate)) {
            return $totalUnits;
        }

        try {
            return app(\App\Services\BookingService::class)->getAvailableRoomQuantity(
                (int) $this->id,
                (string) $checkInDate,
                (string) $checkOutDate,
                $excludeBookingId ? (int) $excludeBookingId : null
            );
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'available' => 'Đang trống / Sẵn sàng',
            'occupied' => 'Đang sử dụng',
            'maintenance' => 'Đang bảo trì',
            'inactive' => 'Ngừng kinh doanh',
        ];
        $st = $this->attributes['availability_status'] ?? 'available';
        return $labels[$st] ?? 'Đang trống';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'available' => 'success',
            'occupied' => 'primary',
            'maintenance' => 'warning',
            'inactive' => 'secondary',
        ];
        $st = $this->attributes['availability_status'] ?? ($this->attributes['status'] ?? 'available');
        return $badges[$st] ?? 'success';
    }

    public function getStatusBadgeClassAttribute()
    {
        return $this->status_badge;
    }
}
