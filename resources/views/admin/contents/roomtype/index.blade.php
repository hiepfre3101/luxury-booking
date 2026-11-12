@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Loại Phòng - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Hạng Phòng / Loại Phòng</h1>
        <p class="mb-0 text-muted small">Phân loại hạng phòng, sức chứa tiêu chuẩn và loại giường ngủ.</p>
    </div>
    <a href="{{ route('admin.room_type.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Loại Phòng
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.room_type') }}" method="GET" class="form-row align-items-center">
            <div class="col-md-9 mb-2 mb-md-0">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Tìm theo tên loại phòng hoặc mô tả...">
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.room_type') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Danh Sách Loại Phòng ({{ $types->total() }} bản ghi)</h6>
        <a href="{{ route('admin.room_type.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 150px; min-width: 130px;">ID &amp; Hình Ảnh</th>
                        <th style="min-width: 180px;">Tên Loại Phòng</th>
                        <th style="min-width: 180px;">Sức Chứa &amp; Loại Giường</th>
                        <th class="text-center" style="width: 160px;">Số Phòng Trực Thuộc</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>ID &amp; Hình Ảnh</th>
                        <th>Tên Loại Phòng</th>
                        <th>Sức Chứa &amp; Loại Giường</th>
                        <th class="text-center">Số Phòng Trực Thuộc</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($types as $t)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('images/' . ($t->image ?: 'room-1.jpg')) }}" class="thumb-preview mr-2" onerror="this.src='{{ asset('hotelier/img/room-1.jpg') }}'">
                                    <span class="font-weight-bold text-muted">#{{ $t->id }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-gray-800">{{ $t->name }}</div>
                                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($t->description ?: 'Hạng phòng tiêu chuẩn khách sạn', 70) }}</div>
                            </td>
                            <td>
                                <div><i class="fas fa-users text-primary mr-1"></i> Tiêu chuẩn: <strong>{{ $t->person_number }} người</strong></div>
                                <div class="small text-muted"><i class="fas fa-bed mr-1"></i> {{ $t->bed_type ?: '1 Giường Đôi Lớn' }}</div>
                            </td>
                            <td>
                                <span class="badge badge-info badge-pill-status">{{ $t->rooms_count ?? $t->rooms()->count() }} phòng</span>
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.room_type.edit', $t->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.room_type.destroy', $t->id) }}"
                                        data-name="loại phòng {{ $t->name }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có loại phòng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $types->links() }}
        </div>
    </div>
</div>

@endsection
