@extends('admin.layouts.dashboard')
@section('title', 'Chi Tiết Phòng - ' . $room->display_name)
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">
            {{ $room->display_name }} ({{ $room->room_code ?: ('RM-' . $room->id) }})
            <span class="badge badge-{{ $room->status_badge_class }} ml-2">{{ $room->status_label }}</span>
        </h1>
        <p class="mb-0 text-muted small">Thuộc khách sạn: {{ optional($room->hotel)->name }} | Loại phòng: {{ optional($room->roomType)->name }}</p>
    </div>
    <div>
        <a href="{{ route('room.detail', $room->id) }}" target="_blank" class="btn btn-sm btn-info mr-2">
            <i class="fas fa-external-link-alt fa-sm mr-1"></i> Xem Trên Trang Khách Hàng
        </a>
        <a href="{{ route('admin.room.edit', $room->id) }}" class="btn btn-sm btn-primary mr-2">
            <i class="fas fa-edit fa-sm mr-1"></i> Sửa Phòng
        </a>
        <a href="{{ route('admin.room.list') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left fa-sm mr-1"></i> Quay Lại
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Thông Số & Bộ Sưu Tập Hình Ảnh</h6>
            </div>
            <div class="card-body">
                <img src="{{ $room->main_image_url ?: asset('images/' . $room->primary_image) }}" class="img-fluid rounded mb-3 w-100" style="max-height: 240px; object-fit: cover;" onerror="this.src='{{ asset('hotelier/img/room-1.jpg') }}'">
                <div class="d-flex flex-wrap mb-3">
                    @foreach($room->decoded_images as $img)
                        <img src="{{ asset('images/' . $img) }}" class="thumb-preview mr-2 mb-2" onerror="this.src='{{ asset('hotelier/img/room-1.jpg') }}'">
                    @endforeach
                </div>
                <table class="table table-sm table-bordered mb-0">
                    <tr>
                        <th class="bg-light">Giá niêm yết / đêm:</th>
                        <td class="font-weight-bold text-danger">{{ number_format($room->price) }} VNĐ</td>
                    </tr>
                    @if($room->sale_price)
                    <tr>
                        <th class="bg-light">Giá khuyến mãi:</th>
                        <td class="font-weight-bold text-success">{{ number_format($room->sale_price) }} VNĐ</td>
                    </tr>
                    @endif
                    <tr>
                        <th class="bg-light">Số lượng phòng:</th>
                        <td>{{ $room->quantity }} phòng</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Diện tích & Sức chứa:</th>
                        <td>{{ $room->area ?: 28 }} m² &bull; Tối đa {{ $room->max_guests }} khách</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tiện nghi:</th>
                        <td>
                            @forelse($room->facilities_collection as $fac)
                                <span class="badge badge-light border mr-1 mb-1">{{ $fac->name }}</span>
                            @empty
                                <span class="text-muted small">Tiêu chuẩn</span>
                            @endforelse
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Lịch Sử Đặt Phòng Của Phòng Này</h6>
                <a href="{{ route('admin.room.detail', ['room_id' => $room->id]) }}" class="btn btn-sm btn-outline-primary">Xem Trên Lịch Đặt Phòng</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th>Mã Đơn</th>
                                <th>Khách Hàng</th>
                                <th>Nhận - Trả Phòng</th>
                                <th>Trạng Thái</th>
                                <th class="text-center">Chức năng</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($room->bookings as $b)
                                <tr>
                                    <td class="font-weight-bold text-primary">#{{ $b->booking_code ?: $b->id }}</td>
                                    <td>{{ $b->name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($b->check_in_date)->format('d/m/Y') }} &rarr; {{ \Carbon\Carbon::parse($b->check_out_date)->format('d/m/Y') }}</td>
                                    <td><span class="badge badge-{{ $b->status_badge_class }}">{{ $b->status_label }}</span></td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.booking.show', $b->id) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Chưa có đơn đặt phòng nào cho phòng này.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
