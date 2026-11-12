@extends('admin.layouts.dashboard')
@section('title', 'Hồ Sơ & Lịch Sử Đặt Phòng Khách Hàng - ' . $guest->display_name)
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">
            Khách Hàng: {{ $guest->display_name }}
            <span class="badge badge-{{ $guest->is_active ? 'success' : 'danger' }} ml-2">{{ $guest->is_active ? 'Đang hoạt động' : 'Đã khóa' }}</span>
        </h1>
        <p class="mb-0 text-muted small">Email: {{ $guest->email }} | SĐT: {{ $guest->phone ?: 'Chưa cập nhật' }} | Địa chỉ: {{ $guest->address ?: 'Chưa cập nhật' }}</p>
    </div>
    <div>
        <a href="{{ route('admin.guest.edit', $guest->id) }}" class="btn btn-sm btn-primary mr-2"><i class="fas fa-edit mr-1"></i> Sửa Thông Tin</a>
        <a href="{{ route('admin.guest') }}" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Quay Lại</a>
    </div>
</div>

<!-- Lịch sử đặt phòng của khách hàng (Chuẩn 5 cột SB Admin 2) -->
<div class="card mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Lịch Sử Đặt Phòng Của Khách Hàng ({{ $guest->bookings->count() }} đơn)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th>Mã Đặt Phòng</th>
                        <th>Khách Sạn & Phòng</th>
                        <th>Ngày Nhận - Trả Phòng</th>
                        <th>Tổng Tiền & Trạng Thái</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($guest->bookings as $b)
                        <tr>
                            <td class="font-weight-bold text-primary">#{{ $b->booking_code ?: ('BK-' . $b->id) }}</td>
                            <td>
                                <div class="font-weight-bold">{{ optional($b->room)->display_name ?? 'Phòng' }}</div>
                                <div class="small text-muted">{{ optional($b->hotel)->name ?? 'Luxury Hotel' }}</div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($b->check_in_date)->format('d/m/Y') }} &rarr; {{ \Carbon\Carbon::parse($b->check_out_date)->format('d/m/Y') }}</td>
                            <td>
                                <div class="font-weight-bold text-danger">{{ number_format($b->total_price) }} VNĐ</div>
                                <span class="badge badge-{{ $b->status_badge_class }}">{{ $b->status_label }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.booking.show', $b->id) }}" class="btn btn-info btn-sm"><i class="fas fa-eye mr-1"></i>Xem đơn</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Khách hàng chưa có đơn đặt phòng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
