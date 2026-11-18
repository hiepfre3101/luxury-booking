@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Đặt Phòng - Luxury Booking Admin')
@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Đơn Đặt Phòng</h1>
        <p class="mb-0 text-muted small">Tra cứu theo mã đặt phòng, khách hàng, ngày nhận/trả phòng và xử lý quy trình Xác nhận &rarr; Check-in &rarr; Check-out.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center mt-2 mt-sm-0" style="gap: 0.5rem;">
        <a href="{{ route('admin.report.export', ['type' => 'bookings', 'date_from' => $dateFrom, 'date_to' => $dateTo, 'status' => $status]) }}" class="btn btn-sm btn-info shadow-sm">
            <i class="fas fa-file-csv fa-sm mr-1"></i> Xuất CSV
        </a>
        <a href="{{ route('admin.booking.create') }}" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm mr-1"></i> Thêm Đơn Đặt Phòng
        </a>
    </div>
</div>

<!-- Quick Status Tabs & Operational Filters -->
@php $todayStr = \Carbon\Carbon::today()->format('Y-m-d'); @endphp
<div class="row mb-3">
    <div class="col-12 d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex flex-wrap mb-2 mb-md-0" role="group">
            <a href="{{ route('admin.booking') }}" class="btn btn-sm mr-2 mb-1 {{ empty($status) && empty($dateFrom) ? 'btn-primary' : 'btn-light border' }}">
                Tất cả ({{ $statusSummary['all'] ?? 0 }})
            </a>
            <a href="{{ route('admin.booking', ['status' => 'pending']) }}" class="btn btn-sm mr-2 mb-1 {{ $status === 'pending' ? 'btn-warning text-dark font-weight-bold' : 'btn-light border' }}">
                Chờ xác nhận ({{ $statusSummary['pending'] ?? 0 }})
            </a>
            <a href="{{ route('admin.booking', ['status' => 'confirmed']) }}" class="btn btn-sm mr-2 mb-1 {{ $status === 'confirmed' ? 'btn-primary' : 'btn-light border' }}">
                Đã xác nhận ({{ $statusSummary['confirmed'] ?? 0 }})
            </a>
            <a href="{{ route('admin.booking', ['status' => 'checked_in']) }}" class="btn btn-sm mr-2 mb-1 {{ $status === 'checked_in' ? 'btn-success' : 'btn-light border' }}">
                Đã nhận phòng ({{ $statusSummary['checked_in'] ?? 0 }})
            </a>
            <a href="{{ route('admin.booking', ['status' => 'checked_out']) }}" class="btn btn-sm mr-2 mb-1 {{ $status === 'checked_out' ? 'btn-secondary' : 'btn-light border' }}">
                Đã trả phòng ({{ $statusSummary['checked_out'] ?? 0 }})
            </a>
            <a href="{{ route('admin.booking', ['status' => 'cancelled']) }}" class="btn btn-sm mr-2 mb-1 {{ $status === 'cancelled' ? 'btn-danger' : 'btn-light border' }}">
                Đã hủy ({{ $statusSummary['cancelled'] ?? 0 }})
            </a>
        </div>
        <div class="d-flex flex-wrap" role="group">
            <a href="{{ route('admin.booking', ['date_from' => $todayStr, 'status' => 'confirmed']) }}" class="btn btn-sm btn-outline-success mr-2 mb-2 mb-md-0">
                <i class="fas fa-sign-in-alt mr-1"></i>Khách đến từ hôm nay
            </a>
            <a href="{{ route('admin.booking', ['date_to' => $todayStr, 'status' => 'checked_in']) }}" class="btn btn-sm btn-outline-dark mb-2 mb-md-0">
                <i class="fas fa-sign-out-alt mr-1"></i>Đang lưu trú / Sắp trả phòng
            </a>
        </div>
    </div>
</div>

<!-- Search & Filter Card -->
<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.booking') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tìm mã đơn / Khách hàng</label>
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Mã BK-..., tên, email, SĐT...">
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Khách sạn</label>
                <select name="hotel_id" class="form-control form-control-sm">
                    <option value="">-- Tất cả --</option>
                    @foreach($hotels as $h)
                        <option value="{{ $h->id }}" {{ (string)$hotelId === (string)$h->id ? 'selected' : '' }}>{{ $h->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Trạng thái đơn</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="">-- Tất cả --</option>
                    @foreach(\App\Models\Frontend\BookingModel::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" {{ (string)$status === (string)$key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Nhận từ ngày</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-3 d-flex">
                <div class="mr-2 flex-grow-1">
                    <label class="small font-weight-bold text-gray-700 mb-1">Trả đến ngày</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
                </div>
                <div class="d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-primary mr-2">
                        <i class="fas fa-search"></i> Tìm
                    </button>
                    <a href="{{ route('admin.booking') }}" class="btn btn-sm btn-light border" title="Xóa lọc">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Main DataTable Card (Chuẩn 5 cột SB Admin 2 tables.html) -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Dữ Liệu Đơn Đặt Phòng ({{ $bookings->total() }} bản ghi)</h6>
        <a href="{{ route('admin.booking.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus mr-1"></i> Thêm Mới
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th>Mã Đơn & Khách Hàng</th>
                        <th>Phòng & Khách Sạn</th>
                        <th>Lịch Nhận - Trả Phòng</th>
                        <th>Tổng Tiền & Trạng Thái</th>
                        <th class="text-center" style="width: 140px; min-width: 120px;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Mã Đơn & Khách Hàng</th>
                        <th>Phòng & Khách Sạn</th>
                        <th>Lịch Nhận - Trả Phòng</th>
                        <th>Tổng Tiền & Trạng Thái</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($bookings as $item)
                        <tr>
                            <td>
                                <a href="{{ route('admin.booking.show', $item->id) }}" class="font-weight-bold text-primary">
                                    #{{ $item->booking_code ?: ('BK-' . $item->id) }}
                                </a>
                                <div class="font-weight-bold text-gray-800">{{ $item->name }}</div>
                                <div class="small text-muted">
                                    <i class="fas fa-phone-alt fa-xs mr-1"></i>{{ $item->phone ?: 'Chưa có SĐT' }} | {{ $item->email }}
                                </div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-gray-800">{{ optional($item->room)->display_name ?? 'Phòng tiêu chuẩn' }}</div>
                                <div class="small text-muted">{{ optional($item->hotel)->name ?? 'Luxury Hotel' }}</div>
                                <span class="badge badge-light border mt-1">{{ $item->room_number }} phòng &bull; {{ $item->adult_number }} người lớn</span>
                            </td>
                            <td>
                                @php
                                    $ciStr = \Carbon\Carbon::parse($item->check_in_date)->format('Y-m-d');
                                    $coStr = \Carbon\Carbon::parse($item->check_out_date)->format('Y-m-d');
                                @endphp
                                <div><span class="text-success font-weight-bold">Nhận:</span> {{ \Carbon\Carbon::parse($item->check_in_date)->format('d/m/Y') }}</div>
                                <div><span class="text-danger font-weight-bold">Trả:</span> {{ \Carbon\Carbon::parse($item->check_out_date)->format('d/m/Y') }}</div>
                                <small class="text-muted">({{ $item->nights }} đêm lưu trú)</small>
                                @if(in_array($item->status, ['pending', 'confirmed'], true) && $ciStr <= $todayStr)
                                    <div class="mt-1">
                                        <span class="badge badge-danger"><i class="fas fa-exclamation-triangle mr-1"></i>{{ $ciStr < $todayStr ? 'Quá hạn Check-in' : 'Khách đến hôm nay' }}</span>
                                    </div>
                                @endif
                                @if(in_array($item->status, ['pending', 'confirmed'], true) && !empty($item->late_arrival_status))
                                    <div class="mt-1">
                                        <span class="badge badge-{{ $item->late_arrival_status === 'confirmed' ? 'info' : ($item->late_arrival_status === 'rejected' ? 'secondary' : 'warning text-dark') }}">
                                            <i class="fas fa-user-clock mr-1"></i>Check-in muộn {{ \Carbon\Carbon::parse($item->expected_arrival_date)->format('d/m') }}: {{ $item->late_arrival_label }}
                                        </span>
                                    </div>
                                @endif
                                @if($item->status === 'checked_in' && $coStr <= $todayStr)
                                    <div class="mt-1">
                                        <span class="badge badge-warning text-dark"><i class="fas fa-bell mr-1"></i>{{ $coStr < $todayStr ? 'Quá hạn Check-out' : 'Trả phòng hôm nay' }}</span>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="font-weight-bold text-danger">{{ number_format($item->total_price) }} VNĐ</div>
                                <div class="mt-1">
                                    <span class="badge badge-{{ $item->status_badge_class }} badge-pill-status">{{ $item->status_label }}</span>
                                    <span class="badge badge-{{ $item->payment_badge_class }} badge-pill-status">{{ $item->payment_status_label }}</span>
                                </div>
                            </td>
                            <td class="text-center action-btn-group">
                                @if($item->status === 'pending')
                                    <form action="{{ route('admin.booking.status', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="confirmed">
                                        <input type="hidden" name="payment_status" value="{{ $item->payment_status }}">
                                        <input type="hidden" name="admin_note" value="Duyệt nhanh từ danh sách đặt phòng">
                                        <button type="submit" class="btn btn-success btn-sm" title="Duyệt đơn 1 chạm">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @elseif($item->status === 'confirmed')
                                    <form action="{{ route('admin.booking.status', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="checked_in">
                                        <input type="hidden" name="payment_status" value="{{ $item->payment_status }}">
                                        <input type="hidden" name="admin_note" value="Khách làm thủ tục Check-in tại quầy">
                                        <button type="submit" class="btn btn-success btn-sm" title="Làm thủ tục Check-in 1 chạm">
                                            <i class="fas fa-door-open"></i>
                                        </button>
                                    </form>
                                    @if($item->canBeMarkedNoShow())
                                        <form action="{{ route('admin.booking.status', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="no_show">
                                            <input type="hidden" name="admin_note" value="Khách vắng mặt, không đến nhận phòng">
                                            <button type="submit" class="btn btn-outline-dark btn-sm" title="Báo khách vắng mặt" onclick="return confirm('Xác nhận khách vắng mặt để giải phóng phòng?');">
                                                <i class="fas fa-user-slash"></i>
                                            </button>
                                        </form>
                                    @endif
                                @elseif($item->status === 'checked_in')
                                    <form action="{{ route('admin.booking.status', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="checked_out">
                                        <input type="hidden" name="payment_status" value="paid">
                                        <input type="hidden" name="admin_note" value="Khách hoàn tất trả phòng & thanh toán">
                                        <button type="submit" class="btn btn-dark btn-sm" title="Làm thủ tục Check-out 1 chạm">
                                            <i class="fas fa-check-double"></i>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.booking.show', $item->id) }}" class="btn btn-info btn-sm" title="Xem chi tiết & Xử lý trạng thái">
                                    <i class="fas fa-tasks"></i>
                                </a>
                                <a href="{{ route('admin.booking.edit', $item->id) }}" class="btn btn-primary btn-sm" title="Sửa thông tin đơn">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @manager
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.booking.destroy', $item->id) }}"
                                        data-name="đơn đặt phòng #{{ $item->booking_code ?: $item->id }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endmanager
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Không tìm thấy đơn đặt phòng nào phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $bookings->links() }}
        </div>
    </div>
</div>

@endsection
