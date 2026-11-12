@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Phòng Nâng Cao - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Danh Sách Phòng</h1>
        <p class="mb-0 text-muted small">Quản lý giá phòng, diện tích, sức chứa, tiện nghi, hình ảnh và kiểm soát trạng thái phòng (Trống, Đang sử dụng, Bảo trì).</p>
    </div>
    <a href="{{ route('admin.room.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Phòng Mới
    </a>
</div>

<!-- Search & Filter Bar -->
<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.room.list') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Từ khóa tìm kiếm</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Mã phòng, tên phòng, khách sạn...">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Khách sạn / Chỗ nghỉ</label>
                <select name="hotel_id" class="form-control form-control-sm">
                    <option value="">-- Tất cả khách sạn --</option>
                    @foreach($hotels as $h)
                        <option value="{{ $h->id }}" {{ (string)($hotelId ?? '') === (string)$h->id ? 'selected' : '' }}>{{ $h->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Hạng phòng / Loại phòng</label>
                <select name="room_type_id" class="form-control form-control-sm">
                    <option value="">-- Tất cả hạng phòng --</option>
                    @foreach($types as $t)
                        <option value="{{ $t->id }}" {{ (string)($roomTypeId ?? '') === (string)$t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex">
                <div class="mr-2 flex-grow-1">
                    <label class="small font-weight-bold text-gray-700 mb-1">Trạng thái phòng</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="">-- Tất cả --</option>
                        @foreach(\App\Models\Admin\RoomModel::STATUS_LABELS as $sKey => $sLabel)
                            <option value="{{ $sKey }}" {{ (string)($status ?? '') === (string)$sKey ? 'selected' : '' }}>{{ $sLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-primary mr-2">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="{{ route('admin.room.list') }}" class="btn btn-sm btn-light border">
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
        <h6 class="m-0 font-weight-bold text-primary">Bảng Dữ Liệu Phòng ({{ $rooms->total() }} phòng)</h6>
        <a href="{{ route('admin.room.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus mr-1"></i> Thêm Phòng
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="min-width: 180px;">Ảnh &amp; Mã Phòng</th>
                        <th style="min-width: 220px;">Tên Phòng &amp; Khách Sạn</th>
                        <th style="min-width: 170px;">Thông Số &amp; Sức Chứa</th>
                        <th class="text-center" style="width: 180px;">Giá / Đêm &amp; Trạng Thái</th>
                        <th class="text-center" style="width: 140px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Ảnh &amp; Mã Phòng</th>
                        <th>Tên Phòng &amp; Khách Sạn</th>
                        <th>Thông Số &amp; Sức Chứa</th>
                        <th class="text-center">Giá / Đêm &amp; Trạng Thái</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($rooms as $r)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $r->main_image_url ?: asset('images/' . $r->primary_image) }}" alt="{{ $r->display_name }}" class="thumb-preview mr-2" onerror="this.src='{{ asset('hotelier/img/room-1.jpg') }}'">
                                    <div>
                                        <span class="badge badge-dark">{{ $r->room_code ?: ('RM-' . $r->id) }}</span>
                                        <div class="small text-muted mt-1">Quỹ: <strong>{{ $r->quantity }}</strong> phòng</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.room.show', $r->id) }}" class="font-weight-bold text-primary">{{ $r->display_name }}</a>
                                <div class="small text-gray-700"><i class="fas fa-building fa-xs mr-1"></i>{{ optional($r->hotel)->name ?? 'Chưa gán KS' }}</div>
                                <div class="small text-muted">Loại: {{ optional($r->roomType)->name ?? 'Tiêu chuẩn' }}</div>
                            </td>
                            <td>
                                <div><i class="fas fa-ruler-combined text-info mr-1"></i> Diện tích: <strong>{{ $r->area ?: 28 }} m²</strong></div>
                                <div><i class="fas fa-user-friends text-primary mr-1"></i> Sức chứa: <strong>{{ $r->max_guests }} khách</strong></div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-danger">{{ number_format($r->final_price) }} VNĐ</div>
                                @if($r->sale_price && $r->sale_price < $r->price)
                                    <small class="text-muted"><del>{{ number_format($r->price) }} VNĐ</del></small>
                                @endif
                                <div class="mt-1">
                                    <span class="badge badge-{{ $r->status_badge_class }} badge-pill-status">{{ $r->status_label }}</span>
                                </div>
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.room.show', $r->id) }}" class="btn btn-info btn-sm" title="Chi tiết">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.room.edit', $r->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.room.destroy', $r->id) }}"
                                        data-name="phòng {{ $r->display_name }} ({{ $r->room_code ?: ('RM-' . $r->id) }})"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Không tìm thấy phòng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $rooms->links() }}
        </div>
    </div>
</div>

@endsection
