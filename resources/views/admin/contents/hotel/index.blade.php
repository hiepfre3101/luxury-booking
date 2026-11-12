@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Khách Sạn / Chỗ Nghỉ - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Khách Sạn & Cơ Sở Lưu Trú</h1>
        <p class="mb-0 text-muted small">Quản lý danh sách khách sạn, resort, địa chỉ, thông tin liên hệ và số lượng phòng trực thuộc.</p>
    </div>
    <a href="{{ route('admin.hotel.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Khách Sạn Mới
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.hotel') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-4 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tìm kiếm khách sạn</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Tên khách sạn, địa chỉ, SĐT, email...">
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tỉnh / Thành phố</label>
                <select name="province_id" class="form-control form-control-sm">
                    <option value="">-- Tất cả Tỉnh/Thành --</option>
                    @foreach($provinces ?? [] as $p)
                        <option value="{{ $p->id }}" {{ (string)($provinceId ?? '') === (string)$p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Loại hình chỗ nghỉ</label>
                <select name="category_id" class="form-control form-control-sm">
                    <option value="">-- Tất cả danh mục --</option>
                    @foreach($categories ?? [] as $c)
                        <option value="{{ $c->id }}" {{ (string)($categoryId ?? '') === (string)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Lọc</button>
                <a href="{{ route('admin.hotel') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Danh Sách Khách Sạn ({{ $hotels->total() }} cơ sở)</h6>
        <a href="{{ route('admin.hotel.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="min-width: 220px;">Hình Ảnh &amp; Tên Khách Sạn</th>
                        <th style="min-width: 180px;">Địa Điểm &amp; Phân Loại</th>
                        <th style="min-width: 180px;">Liên Hệ (SĐT / Email)</th>
                        <th class="text-center" style="width: 170px;">Số Phòng &amp; Trạng Thái</th>
                        <th class="text-center" style="width: 140px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Hình Ảnh &amp; Tên Khách Sạn</th>
                        <th>Địa Điểm &amp; Phân Loại</th>
                        <th>Liên Hệ (SĐT / Email)</th>
                        <th class="text-center">Số Phòng &amp; Trạng Thái</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($hotels as $h)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('images/' . ($h->image ?: 'room-1.jpg')) }}" class="thumb-preview mr-2" onerror="this.src='{{ asset('hotelier/img/room-1.jpg') }}'">
                                    <div>
                                        <div class="font-weight-bold text-primary">{{ $h->name }}</div>
                                        <small class="text-muted">ID: #{{ $h->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><i class="fas fa-map-marker-alt text-danger mr-1"></i> <strong>{{ optional($h->province)->name ?? 'Việt Nam' }}</strong></div>
                                <div class="small text-muted">{{ $h->address ?: 'Trung tâm thành phố' }}</div>
                                <span class="badge badge-light border mt-1">{{ optional($h->category)->name ?? 'Khách sạn' }}</span>
                            </td>
                            <td>
                                <div><i class="fas fa-phone-alt fa-xs text-success mr-1"></i> {{ $h->phone ?: '024 3825 9999' }}</div>
                                <div class="small text-muted"><i class="fas fa-envelope fa-xs mr-1"></i> {{ $h->email ?: 'info@luxurybooking.vn' }}</div>
                            </td>
                            <td>
                                <a href="{{ route('admin.hotel.room', $h->id) }}" class="badge badge-info badge-pill-status">
                                    {{ $h->rooms_count ?? $h->rooms()->count() }} hạng phòng
                                </a>
                                <div class="mt-1">
                                    @if($h->is_active)
                                        <span class="badge badge-success">Đang hoạt động</span>
                                    @else
                                        <span class="badge badge-secondary">Ngừng hoạt động</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.hotel.room', $h->id) }}" class="btn btn-info btn-sm" title="Xem danh sách phòng">
                                    <i class="fas fa-bed"></i>
                                </a>
                                <a href="{{ route('admin.hotel.edit', $h->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.hotel.destroy', $h->id) }}"
                                        data-name="khách sạn {{ $h->name }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Không tìm thấy khách sạn nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $hotels->links() }}
        </div>
    </div>
</div>

@endsection
