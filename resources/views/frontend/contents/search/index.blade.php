@extends('frontend.layouts.app')

@section('title', 'Tìm kiếm & Lọc phòng thông minh — Hotelier Pacific')

@section('content')
<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 p-0" style="background-image: url({{ asset('hotelier/img/carousel-1.jpg') }});">
    <div class="container-fluid page-header-inner py-5">
        <div class="container text-center pb-5">
            <h1 class="text-white mb-3">{!! 'Tìm Kiếm & Lọc Phòng Thông Minh' !!}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('homepage.index') }}">Danh sách phòng</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Danh sách phòng ({{ isset($rooms) && method_exists($rooms, 'total') ? $rooms->total() : (isset($rooms) ? count($rooms) : 0) }} phòng)</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Quick Smart Filter Bar Start -->
<div class="container-fluid booking pb-4">
    <div class="container">
        <div class="bg-white rounded p-4" data-reveal>
            <div class="mb-3">
                <h2 class="mb-1">Khám Phá Phòng Nghỉ Phù Hợp</h2>
                <p class="text-muted mb-0">Lọc theo điểm đến, hạng phòng, khoảng giá, sức chứa và tiện nghi đi kèm.</p>
            </div>
            <nav aria-label="Bộ lọc nhanh hạng phòng" class="d-flex flex-wrap align-items-center gap-2 pt-2">
                <span class="fw-bold text-dark me-2">
                    <i class="fa fa-bolt text-primary me-1"></i>Lọc nhanh (<span class="tabular-nums">{{ date('d/m/Y', strtotime($checkin ?? date('Y-m-d'))) }} – {{ date('d/m/Y', strtotime($checkout ?? date('Y-m-d', strtotime('+1 day')))) }}, {{ $nights ?? 1 }} đêm</span>):
                </span>
                <a href="{{ route('search.index', ['checkin' => $checkin, 'checkout' => $checkout]) }}"
                   class="btn btn-sm {{ empty($onlyAvailable) && empty($maxPrice) && empty($minPrice) && ($personNumber ?? 1) <= 1 ? 'btn-primary' : 'btn-light' }}">
                    Tất cả
                </a>
                <a href="{{ route('search.index', ['checkin' => $checkin, 'checkout' => $checkout, 'only_available' => 1]) }}"
                   class="btn btn-sm {{ !empty($onlyAvailable) ? 'btn-primary' : 'btn-light' }}">
                    Đang còn phòng trống
                </a>
                <a href="{{ route('search.index', ['checkin' => $checkin, 'checkout' => $checkout, 'max_price' => 1500000, 'sort_by' => 'price_asc']) }}"
                   class="btn btn-sm {{ (int)($maxPrice ?? 0) === 1500000 ? 'btn-primary' : 'btn-light' }}">
                    Tiết kiệm (&le; 1.500.000đ)
                </a>
                <a href="{{ route('search.index', ['checkin' => $checkin, 'checkout' => $checkout, 'min_price' => 1500000, 'max_price' => 3000000]) }}"
                   class="btn btn-sm {{ (int)($minPrice ?? 0) === 1500000 && (int)($maxPrice ?? 0) === 3000000 ? 'btn-primary' : 'btn-light' }}">
                    Tầm trung (1.5 - 3 triệu)
                </a>
                <a href="{{ route('search.index', ['checkin' => $checkin, 'checkout' => $checkout, 'min_price' => 3000000, 'sort_by' => 'price_desc']) }}"
                   class="btn btn-sm {{ (int)($minPrice ?? 0) === 3000000 ? 'btn-primary' : 'btn-light' }}">
                    Hạng sang (&ge; 3.000.000đ)
                </a>
                <a href="{{ route('search.index', ['checkin' => $checkin, 'checkout' => $checkout, 'person_number' => 4, 'only_available' => 1]) }}"
                   class="btn btn-sm {{ (int)($personNumber ?? 1) >= 4 ? 'btn-primary' : 'btn-light' }}">
                    Gia đình (&ge; 4 khách)
                </a>
                <a href="{{ route('search.index') }}" class="btn btn-sm btn-dark ms-md-auto">
                    Đặt lại bộ lọc
                </a>
            </nav>
        </div>
    </div>
</div>
<!-- Quick Smart Filter Bar End -->

<!-- Room Listing & Sidebar Start -->
<section class="py-3">
    <div class="container">
        <div class="row g-4">
            {{-- Cột Bộ Lọc Chi Tiết (Trái) --}}
            <div class="col-lg-3" data-reveal>
                <div class="bg-white rounded p-4">
                    <h3 class="h5 mb-3"><i class="fa fa-sliders-h text-primary me-2"></i>Bộ Lọc Chi Tiết</h3>
                    <form action="{{ route('search.index') }}" method="GET">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Từ khóa (Tên/Mã phòng)</label>
                            <input type="text" name="place" class="form-control"
                                   value="{{ $place ?? request('place') }}" placeholder="Nhập tên, mã phòng...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Ngày nhận phòng</label>
                            <input type="date" name="checkin" class="form-control"
                                   value="{{ $checkin ?? date('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Ngày trả phòng</label>
                            <input type="date" name="checkout" class="form-control"
                                   value="{{ $checkout ?? date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tỉnh / Thành phố</label>
                            <select name="province_id" id="searchProvinceSelect" class="form-select">
                                <option value="">Tất cả điểm đến</option>
                                @if(isset($provinces))
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov->id }}" {{ (string)($provinceId ?? request('province_id')) === (string)$prov->id ? 'selected' : '' }}>
                                            {{ $prov->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Khách sạn / Resort</label>
                            <select name="hotel_id" id="searchHotelSelect" class="form-select">
                                <option value="">Tất cả khách sạn</option>
                                @if(isset($allHotels))
                                    @foreach($allHotels as $ht)
                                        <option value="{{ $ht->id }}" data-province-id="{{ $ht->province_id }}" {{ (string)($hotelId ?? request('hotel_id')) === (string)$ht->id ? 'selected' : '' }}>
                                            {{ $ht->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Hạng phòng</label>
                            <select name="room_type_id" class="form-select">
                                <option value="">Tất cả loại phòng</option>
                                @if(isset($roomTypes))
                                    @foreach($roomTypes as $rt)
                                        <option value="{{ $rt->id }}" {{ (string)($roomTypeId ?? request('room_type_id')) === (string)$rt->id ? 'selected' : '' }}>
                                            {{ $rt->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold">Giá từ (VNĐ)</label>
                                <input type="number" name="min_price" class="form-control tabular-nums"
                                       value="{{ $minPrice ?? request('min_price') }}" placeholder="0" min="0" step="50000">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold">Đến (VNĐ)</label>
                                <input type="number" name="max_price" class="form-control tabular-nums"
                                       value="{{ $maxPrice ?? request('max_price') }}" placeholder="10000000" min="0" step="50000">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold" for="searchAdultNumber">Người lớn</label>
                                <input type="number" name="adult_number" id="searchAdultNumber" class="form-control tabular-nums"
                                       value="{{ $adultInput }}" min="1" max="20" step="1" placeholder="VD: 2">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold" for="searchChildrenNumber">Trẻ em</label>
                                <input type="number" name="children_number" id="searchChildrenNumber" class="form-control tabular-nums"
                                       value="{{ $childrenInput }}" min="0" max="10" step="1" placeholder="VD: 0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Sắp xếp theo</label>
                            <select name="sort_by" class="form-select" onchange="this.form.submit()">
                                <option value="recommended" {{ ($sortBy ?? request('sort_by')) === 'recommended' ? 'selected' : '' }}>Đề xuất (Ưu tiên còn trống)</option>
                                <option value="price_asc" {{ ($sortBy ?? request('sort_by')) === 'price_asc' ? 'selected' : '' }}>Giá thấp đến cao</option>
                                <option value="price_desc" {{ ($sortBy ?? request('sort_by')) === 'price_desc' ? 'selected' : '' }}>Giá cao đến thấp</option>
                                <option value="available_desc" {{ ($sortBy ?? request('sort_by')) === 'available_desc' ? 'selected' : '' }}>Nhiều phòng trống nhất</option>
                                <option value="capacity_desc" {{ ($sortBy ?? request('sort_by')) === 'capacity_desc' ? 'selected' : '' }}>Sức chứa lớn nhất</option>
                            </select>
                        </div>

                        @if(isset($facilities) && count($facilities) > 0)
                            <div class="mb-3">
                                <label class="form-label fw-bold d-block">Tiện nghi phòng</label>
                                <div class="p-3 rounded" style="background-color: var(--light); max-height: 185px; overflow-y: auto;">
                                    @php $selectedFacs = (array)($facilityIds ?? request('facilities', [])); @endphp
                                    @foreach($facilities as $fac)
                                        <div class="form-check mb-1">
                                            <input type="checkbox" class="form-check-input" id="fac_{{ $fac->id }}"
                                                   name="facilities[]" value="{{ $fac->id }}"
                                                   {{ in_array($fac->id, $selectedFacs) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="fac_{{ $fac->id }}">{{ $fac->name }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="form-check form-switch mb-3">
                            <input type="checkbox" class="form-check-input" id="onlyAvailableSwitch"
                                   name="only_available" value="1" {{ !empty($onlyAvailable) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-primary" for="onlyAvailableSwitch">
                                Chỉ hiển thị phòng còn trống
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="fa fa-search me-2"></i>Áp Dụng Bộ Lọc
                        </button>
                    </form>
                </div>
            </div>

            {{-- Cột Kết Quả Danh Sách Phòng (Phải) --}}
            <div class="col-lg-9">
                {{-- Thanh Công Cụ Kết Quả: Active Filter Chips + Chuyển Đổi Grid/List + Minh Bạch Thuế Phí --}}
                @php
                    $activeChips = [];
                    $baseQuery = request()->query();
                    if (!empty($place)) {
                        $q = $baseQuery; unset($q['place'], $q['page']);
                        $activeChips[] = ['label' => 'Từ khóa: "' . $place . '"', 'url' => route('search.index', $q)];
                    }
                    if (!empty($provinceId) && isset($provinces)) {
                        $provObj = $provinces->firstWhere('id', $provinceId);
                        if ($provObj) {
                            $q = $baseQuery; unset($q['province_id'], $q['page']);
                            $activeChips[] = ['label' => 'Điểm đến: ' . $provObj->name, 'url' => route('search.index', $q)];
                        }
                    }
                    if (!empty($hotelId) && isset($allHotels)) {
                        $htObj = $allHotels->firstWhere('id', $hotelId);
                        if ($htObj) {
                            $q = $baseQuery; unset($q['hotel_id'], $q['page']);
                            $activeChips[] = ['label' => 'Khách sạn: ' . $htObj->name, 'url' => route('search.index', $q)];
                        }
                    }
                    if (!empty($roomTypeId) && isset($roomTypes)) {
                        $rtObj = $roomTypes->firstWhere('id', $roomTypeId);
                        if ($rtObj) {
                            $q = $baseQuery; unset($q['room_type_id'], $q['page']);
                            $activeChips[] = ['label' => 'Hạng phòng: ' . $rtObj->name, 'url' => route('search.index', $q)];
                        }
                    }
                    if (!empty($minPrice) || !empty($maxPrice)) {
                        $q = $baseQuery; unset($q['min_price'], $q['max_price'], $q['page']);
                        $priceLabel = 'Giá: ' . number_format($minPrice ?: 0, 0, ',', '.') . 'đ - ' . ($maxPrice ? number_format($maxPrice, 0, ',', '.') . 'đ' : 'trở lên');
                        $activeChips[] = ['label' => $priceLabel, 'url' => route('search.index', $q)];
                    }
                    if (!empty($adultInput) || !empty($childrenInput)) {
                        $q = $baseQuery; unset($q['person_number'], $q['adult_number'], $q['children_number'], $q['page']);
                        $guestLabel = 'Khách: ' . (int)$adultInput . ' người lớn' . (!empty($childrenInput) ? ', ' . (int)$childrenInput . ' trẻ em' : '');
                        $activeChips[] = ['label' => $guestLabel, 'url' => route('search.index', $q)];
                    }
                    if (!empty($onlyAvailable)) {
                        $q = $baseQuery; unset($q['only_available'], $q['page']);
                        $activeChips[] = ['label' => 'Chỉ phòng còn trống', 'url' => route('search.index', $q)];
                    }
                    if (!empty($categoryId) && isset($categories)) {
                        $catObj = $categories->firstWhere('id', $categoryId);
                        if ($catObj) {
                            $q = $baseQuery; unset($q['category_id'], $q['page']);
                            $activeChips[] = ['label' => 'Loại hình: ' . $catObj->name, 'url' => route('search.index', $q)];
                        }
                    }
                    if (!empty($selectedFacilities) && is_array($selectedFacilities) && isset($facilities)) {
                        foreach ($selectedFacilities as $sfId) {
                            $facObj = $facilities->firstWhere('id', (int)$sfId);
                            if ($facObj) {
                                $q = $baseQuery;
                                $q['facilities'] = array_values(array_diff(array_map('intval', $selectedFacilities), [(int)$sfId]));
                                unset($q['page']);
                                $activeChips[] = ['label' => 'Tiện nghi: ' . $facObj->name, 'url' => route('search.index', $q)];
                            }
                        }
                    }
                @endphp

                <div class="bg-white rounded p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="fw-bold text-dark">
                            Tìm thấy <span class="text-primary tabular-nums">{{ isset($rooms) && method_exists($rooms, 'total') ? $rooms->total() : (isset($rooms) ? count($rooms) : 0) }}</span> hạng phòng
                        </span>
                        <small class="text-muted"><i class="fa fa-check-circle text-success me-1"></i>Đã bao gồm thuế VAT &amp; phí dịch vụ</small>
                    </div>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Chế độ hiển thị">
                        <button type="button" class="btn btn-primary" id="btnViewGrid" title="Xem dạng lưới 2 cột">
                            <i class="fa fa-th-large me-1"></i>Lưới
                        </button>
                        <button type="button" class="btn btn-light" id="btnViewList" title="Xem dạng danh sách ngang">
                            <i class="fa fa-list me-1"></i>Danh sách
                        </button>
                    </div>
                </div>

                @if(count($activeChips) > 0)
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <small class="text-muted fw-bold">Đang lọc theo:</small>
                        @foreach($activeChips as $chip)
                            <a href="{{ $chip['url'] }}" class="badge text-dark py-2 px-3 text-decoration-none" style="background-color: var(--surface);">
                                {{ $chip['label'] }} <i class="fa fa-times text-danger ms-1"></i>
                            </a>
                        @endforeach
                        <a href="{{ route('search.index', ['checkin' => $checkin, 'checkout' => $checkout]) }}" class="small text-danger fw-bold ms-1 text-decoration-none">
                            Xóa hết bộ lọc
                        </a>
                    </div>
                @endif

                @php
                    // Khoảng ngày khách đã chọn — số phòng trống bên dưới được tính theo đúng khoảng [checkin, checkout) này
                    $rangeLabel = date('d/m', strtotime($checkin)) . ' – ' . date('d/m', strtotime($checkout));
                    $stayQuery = array_filter([
                        'checkin' => $checkin,
                        'checkout' => $checkout,
                        'adult_number' => $adultInput,
                        'children_number' => $childrenInput,
                    ], function ($v) { return $v !== null && $v !== ''; });
                @endphp
                @if(isset($rooms) && count($rooms) > 0)
                    <div class="row g-4" id="searchRoomsGridContainer">
                        @foreach($rooms as $idx => $room)
                            @php
                                $fallbackRoomImgs = ['hotelier/img/room-1.jpg', 'hotelier/img/room-2.jpg', 'hotelier/img/room-3.jpg'];
                                $roomImg = !empty($room->image) ? asset('images/' . $room->image) : asset($fallbackRoomImgs[$idx % 3]);
                                $availQty = isset($room->available_quantity) ? (int)$room->available_quantity : (int)$room->quantity;
                                $isBookable = !empty($room->is_bookable) && $availQty > 0;
                            @endphp
                            <div class="col-md-6 js-room-card-col" data-reveal style="--delay: {{ ($idx % 2) * 80 }}ms">
                                <div class="room-item rounded overflow-hidden h-100 d-flex flex-column justify-content-between bg-white">
                                    <div>
                                        <div class="position-relative" style="height: 235px; overflow: hidden;">
                                            <a href="{{ route('room.detail', array_merge(['id' => $room->id], $stayQuery)) }}">
                                                <img class="w-100 h-100" src="{{ $roomImg }}" alt="{{ $room->name }}" style="object-fit: cover;">
                                            </a>
                                            <span class="room-badge-price tabular-nums">
                                                @if(($room->discount_percent ?? 0) > 0 && $room->price > $room->final_price)
                                                    <span class="text-decoration-line-through me-1 opacity-75">{{ number_format($room->price, 0, ',', '.') }}đ</span>
                                                @endif
                                                {{ number_format($room->final_price ?? $room->price, 0, ',', '.') }} VNĐ / đêm
                                            </span>
                                            @if($isBookable)
                                                <span class="room-badge-avail badge-avail-ok tabular-nums" title="{{ $room->availability_message }}">
                                                    Còn {{ $availQty }}/{{ $room->quantity }} phòng trống ({{ $rangeLabel }})
                                                </span>
                                            @else
                                                <span class="room-badge-avail badge-avail-out tabular-nums" title="{{ $room->availability_message }}">
                                                    Hết phòng ({{ $rangeLabel }})
                                                </span>
                                            @endif
                                        </div>

                                        <div class="p-4 pb-0">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge bg-primary py-1 px-2">{{ optional($room->roomType)->name ?? 'Tiêu chuẩn' }}</span>
                                                <span class="text-muted tabular-nums">Mã: {{ $room->room_code ?: ('RM-' . $room->id) }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <h3 class="h5 mb-0">
                                                    <a href="{{ route('room.detail', array_merge(['id' => $room->id], $stayQuery)) }}" class="text-dark">
                                                        {{ $room->name }}
                                                    </a>
                                                </h3>
                                                <span class="badge bg-primary ms-2 tabular-nums"><i class="fa fa-star me-1"></i>{{ number_format($room->average_rating ?? 4.9, 1) }}</span>
                                            </div>

                                            <div class="d-flex flex-wrap mb-3">
                                                <span class="me-3 text-muted"><i class="fa fa-ruler-combined text-primary me-1"></i>{{ $room->area ?? 30 }} m²</span>
                                                <span class="me-3 text-muted"><i class="fa fa-user text-primary me-1"></i>{{ $room->number_people }} NL + {{ $room->max_children ?? 1 }} TE</span>
                                                @if(optional($room->hotel)->name)
                                                    <span class="text-muted"><i class="fa fa-hotel text-primary me-1"></i>{{ $room->hotel->name }}</span>
                                                @endif
                                            </div>

                                            @php
                                                $roomFacList = ($room->facilities && count($room->facilities) > 0) ? $room->facilities : ($room->facility_objects ?? collect());
                                            @endphp
                                            @if($roomFacList && count($roomFacList) > 0)
                                                <div class="mb-3">
                                                    @foreach($roomFacList->take(3) as $fc)
                                                        <span class="facility-pill">{{ $fc->name }}</span>
                                                    @endforeach
                                                    @if(count($roomFacList) > 3)
                                                        <span class="facility-pill tabular-nums">+{{ count($roomFacList) - 3 }} tiện nghi</span>
                                                    @endif
                                                </div>
                                            @endif

                                            <p class="text-body mb-3">{{ \Illuminate\Support\Str::limit($room->description ?: 'Phòng nghỉ đầy đủ tiện nghi cao cấp, dịch vụ hỗ trợ 24/7.', 100) }}</p>
                                        </div>
                                    </div>

                                    <div class="p-4 pt-2">
                                        <div class="d-flex justify-content-between align-items-center mb-3 pt-2" style="background-color: var(--light); padding: 10px 14px; border-radius: 3px;">
                                            <span class="text-muted small">Tạm tính {{ $nights ?? 1 }} đêm:</span>
                                            <strong class="text-primary tabular-nums">{{ number_format(($room->final_price ?? $room->price) * ($nights ?? 1), 0, ',', '.') }} VNĐ</strong>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button"
                                                    class="btn btn-sm btn-light py-2 px-3 js-compare-room-btn"
                                                    title="Thêm vào bảng so sánh phòng"
                                                    data-id="{{ $room->id }}"
                                                    data-name="{{ $room->name }}"
                                                    data-type="{{ optional($room->roomType)->name ?? 'Tiêu chuẩn' }}"
                                                    data-hotel="{{ optional($room->hotel)->name ?? 'Hotelier Resort' }}"
                                                    data-price="{{ number_format($room->final_price ?? $room->price, 0, ',', '.') }} VNĐ"
                                                    data-total="{{ number_format(($room->final_price ?? $room->price) * ($nights ?? 1), 0, ',', '.') }} VNĐ"
                                                    data-area="{{ $room->area ?? 30 }} m²"
                                                    data-capacity="{{ $room->number_people }} NL + {{ $room->max_children ?? 1 }} TE"
                                                    data-avail="{{ $isBookable ? ('Còn ' . $availQty . ' phòng trống (' . $rangeLabel . ')') : ('Hết phòng (' . $rangeLabel . ')') }}"
                                                    data-url="{{ route('room.booking', array_merge(['id' => $room->id], $stayQuery)) }}">
                                                <i class="fa fa-balance-scale"></i> So sánh
                                            </button>
                                            <a class="btn btn-sm btn-primary py-2 px-3 flex-grow-1"
                                               href="{{ route('room.detail', array_merge(['id' => $room->id], $stayQuery)) }}">
                                                Xem Chi Tiết
                                            </a>
                                            @if($isBookable)
                                                <a class="btn btn-sm btn-dark py-2 px-3 flex-grow-1"
                                                   href="{{ route('room.booking', array_merge(['id' => $room->id], $stayQuery)) }}">
                                                    Đặt Ngay
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if(method_exists($rooms, 'links'))
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $rooms->links() }}
                        </div>
                    @endif
                @else
                    <div class="bg-white rounded p-5 text-center mb-4">
                        <i class="fa fa-bed fa-3x text-primary mb-3"></i>
                        <h3 class="h4">Không tìm thấy phòng khớp chính xác bộ lọc</h3>
                        <p class="text-muted mb-4">Không có phòng nào thỏa mãn đồng thời tất cả tiêu chí lọc hiện tại. Dưới đây là các phòng gần đúng nhất đang còn trống cho kỳ nghỉ của bạn:</p>
                        <a href="{{ route('search.index') }}" class="btn btn-primary py-2 px-4">Xem Tất Cả Phòng Hiện Có</a>
                    </div>

                    @if(isset($suggestedRooms) && count($suggestedRooms) > 0)
                        <h3 class="h5 mb-3"><i class="fa fa-magic text-primary me-2"></i>Gợi Ý Các Phòng Tương Tự Đang Còn Trống</h3>
                        <div class="row g-4">
                            @foreach($suggestedRooms as $sIdx => $sRoom)
                                @php
                                    $sFallbackImgs = ['hotelier/img/room-1.jpg', 'hotelier/img/room-2.jpg', 'hotelier/img/room-3.jpg'];
                                    $sImg = !empty($sRoom->image) ? asset('images/' . $sRoom->image) : asset($sFallbackImgs[$sIdx % 3]);
                                    $sAvail = isset($sRoom->available_quantity) ? (int)$sRoom->available_quantity : (int)$sRoom->quantity;
                                @endphp
                                <div class="col-md-4">
                                    <div class="room-item rounded overflow-hidden h-100 d-flex flex-column justify-content-between bg-white">
                                        <div>
                                            <div class="position-relative" style="height: 190px; overflow: hidden;">
                                                <img class="w-100 h-100" src="{{ $sImg }}" alt="{{ $sRoom->name }}" style="object-fit: cover;">
                                                <span class="room-badge-price tabular-nums">{{ number_format($sRoom->final_price ?? $sRoom->price, 0, ',', '.') }}đ/đêm</span>
                                            </div>
                                            <div class="p-3">
                                                <h4 class="h6 mb-1">{{ $sRoom->name }}</h4>
                                                <p class="small text-muted mb-2"><i class="fa fa-hotel text-primary me-1"></i>{{ optional($sRoom->hotel)->name ?? 'Hotelier Resort' }}</p>
                                                @if($sAvail > 0)
                                                    <span class="badge bg-success text-white tabular-nums">Còn {{ $sAvail }} phòng trống ({{ $rangeLabel }})</span>
                                                @else
                                                    <span class="badge bg-secondary text-white tabular-nums">Hết phòng ({{ $rangeLabel }})</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="p-3 pt-0 d-flex justify-content-between">
                                            <a href="{{ route('room.detail', array_merge(['id' => $sRoom->id], $stayQuery)) }}" class="btn btn-sm btn-primary">Chi Tiết</a>
                                            <a href="{{ route('room.booking', array_merge(['id' => $sRoom->id], $stayQuery)) }}" class="btn btn-sm btn-dark">Đặt Ngay</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Thanh So Sánh Hạng Phòng Nổi (Room Comparison Bar & Modal) --}}
<div id="roomCompareBar" class="position-fixed bottom-0 start-0 end-0 bg-dark text-white py-3 px-4 d-none no-print" style="z-index: 1050;">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <strong class="text-primary me-2"><i class="fa fa-balance-scale me-1"></i>So sánh hạng phòng (<span id="compareCountText">0</span>/3):</strong>
            <div id="comparePillsContainer" class="d-flex flex-wrap gap-2"></div>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-primary py-2 px-3" id="openCompareModalBtn">
                So Sánh Chi Tiết Ngay
            </button>
            <button type="button" class="btn btn-sm btn-light py-2 px-3" id="clearCompareBtn">
                Xóa tất cả
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="roomCompareModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h3 class="h5 modal-title text-white mb-0"><i class="fa fa-balance-scale text-primary me-2"></i>Bảng So Sánh Các Hạng Phòng</h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle text-center mb-0" id="compareModalTable">
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Room Listing & Sidebar End -->
@endsection

@section('scripts')
<script>
    (function () {
        // 1. Bộ lọc liên kết Tỉnh/Thành phố -> Khách sạn (Cascading Filter)
        var provSelect = document.getElementById('searchProvinceSelect');
        var hotelSelect = document.getElementById('searchHotelSelect');
        if (provSelect && hotelSelect) {
            function syncHotelOptions() {
                var selectedProv = provSelect.value;
                Array.from(hotelSelect.options).forEach(function (opt) {
                    if (!opt.value) return;
                    var optProv = opt.getAttribute('data-province-id');
                    var match = !selectedProv || String(optProv) === String(selectedProv);
                    opt.hidden = !match;
                    if (!match && opt.selected) {
                        hotelSelect.value = '';
                    }
                });
            }
            provSelect.addEventListener('change', syncHotelOptions);
            syncHotelOptions();
        }

        // 2. Chuyển đổi chế độ hiển thị Lưới (Grid) / Danh sách ngang (List)
        var btnGrid = document.getElementById('btnViewGrid');
        var btnList = document.getElementById('btnViewList');
        var gridContainer = document.getElementById('searchRoomsGridContainer');
        var roomCols = document.querySelectorAll('.js-room-card-col');
        function applyViewMode(mode) {
            if (!roomCols.length) return;
            if (gridContainer) {
                if (mode === 'list') {
                    gridContainer.classList.add('room-list-mode');
                } else {
                    gridContainer.classList.remove('room-list-mode');
                }
            }
            roomCols.forEach(function (col) {
                if (mode === 'list') {
                    col.classList.remove('col-md-6');
                    col.classList.add('col-12');
                } else {
                    col.classList.remove('col-12');
                    col.classList.add('col-md-6');
                }
            });
            if (btnGrid && btnList) {
                btnGrid.className = mode === 'list' ? 'btn btn-light' : 'btn btn-primary';
                btnList.className = mode === 'list' ? 'btn btn-primary' : 'btn btn-light';
            }
            try { sessionStorage.setItem('hotelier_search_view_mode', mode); } catch (e) {}
        }
        if (btnGrid && btnList) {
            btnGrid.addEventListener('click', function () { applyViewMode('grid'); });
            btnList.addEventListener('click', function () { applyViewMode('list'); });
            try {
                var savedView = sessionStorage.getItem('hotelier_search_view_mode');
                if (savedView === 'list') applyViewMode('list');
            } catch (e) {}
        }

        // 3. Công cụ So sánh hạng phòng thông minh (tối đa 3 phòng, lưu xuyên suốt qua sessionStorage)
        var compareList = [];
        try {
            var savedComp = sessionStorage.getItem('hotelier_compare_rooms');
            if (savedComp) compareList = JSON.parse(savedComp) || [];
        } catch (e) {}
        var compareBar = document.getElementById('roomCompareBar');
        var compareCountText = document.getElementById('compareCountText');
        var comparePills = document.getElementById('comparePillsContainer');
        var clearBtn = document.getElementById('clearCompareBtn');
        var openModalBtn = document.getElementById('openCompareModalBtn');
        var compareTableBody = document.querySelector('#compareModalTable tbody');

        function renderCompareBar() {
            try {
                sessionStorage.setItem('hotelier_compare_rooms', JSON.stringify(compareList));
            } catch (e) {}
            if (!compareBar) return;
            if (compareList.length === 0) {
                compareBar.classList.add('d-none');
            } else {
                compareBar.classList.remove('d-none');
            }
            if (compareCountText) compareCountText.textContent = String(compareList.length);
            if (comparePills) {
                comparePills.innerHTML = compareList.map(function (item) {
                    return '<span class="badge bg-primary text-dark py-2 px-3">' + item.name + ' (' + item.price + ')</span>';
                }).join('');
            }
            document.querySelectorAll('.js-compare-room-btn').forEach(function (btn) {
                var id = btn.getAttribute('data-id');
                var active = compareList.some(function (x) { return x.id === id; });
                btn.innerHTML = active
                    ? '<i class="fa fa-check text-primary"></i> Đã chọn'
                    : '<i class="fa fa-balance-scale"></i> So sánh';
            });
        }
        renderCompareBar();

        document.querySelectorAll('.js-compare-room-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = this.getAttribute('data-id');
                var existingIdx = compareList.findIndex(function (x) { return x.id === id; });
                if (existingIdx !== -1) {
                    compareList.splice(existingIdx, 1);
                } else {
                    if (compareList.length >= 3) {
                        if (window.showHallmarkToast) {
                            window.showHallmarkToast('Bạn chỉ có thể so sánh tối đa 3 phòng cùng lúc.');
                        }
                        return;
                    }
                    compareList.push({
                        id: id,
                        name: this.getAttribute('data-name'),
                        type: this.getAttribute('data-type'),
                        hotel: this.getAttribute('data-hotel'),
                        price: this.getAttribute('data-price'),
                        total: this.getAttribute('data-total'),
                        area: this.getAttribute('data-area'),
                        capacity: this.getAttribute('data-capacity'),
                        avail: this.getAttribute('data-avail'),
                        url: this.getAttribute('data-url')
                    });
                }
                renderCompareBar();
            });
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                compareList = [];
                renderCompareBar();
            });
        }

        if (openModalBtn && compareTableBody) {
            openModalBtn.addEventListener('click', function () {
                if (compareList.length === 0) return;
                var rows = [
                    { label: 'Tên phòng', key: 'name', bold: true },
                    { label: 'Khách sạn', key: 'hotel' },
                    { label: 'Hạng phòng', key: 'type' },
                    { label: 'Đơn giá / đêm', key: 'price', highlight: true },
                    { label: 'Tạm tính kỳ nghỉ', key: 'total', highlight: true },
                    { label: 'Diện tích', key: 'area' },
                    { label: 'Sức chứa tiêu chuẩn', key: 'capacity' },
                    { label: 'Tình trạng tồn kho', key: 'avail' }
                ];
                var html = rows.map(function (r) {
                    var cols = compareList.map(function (item) {
                        var cls = r.bold ? 'fw-bold text-dark' : (r.highlight ? 'fw-bold text-primary tabular-nums' : '');
                        return '<td class="' + cls + '">' + (item[r.key] || '') + '</td>';
                    }).join('');
                    return '<tr><th class="text-start bg-light" style="width: 190px;">' + r.label + '</th>' + cols + '</tr>';
                }).join('');

                var actionCols = compareList.map(function (item) {
                    return '<td><a href="' + item.url + '" class="btn btn-sm btn-primary py-2 px-3">Đặt Phòng Này</a></td>';
                }).join('');
                html += '<tr><th class="text-start bg-light">Thao tác</th>' + actionCols + '</tr>';

                compareTableBody.innerHTML = html;
                var modalEl = document.getElementById('roomCompareModal');
                if (modalEl && window.bootstrap && window.bootstrap.Modal) {
                    var m = new window.bootstrap.Modal(modalEl);
                    m.show();
                }
            });
        }
    })();
</script>
@endsection
