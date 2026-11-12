@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Quốc Gia - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Danh Sách Quốc Gia</h1>
        <p class="mb-0 text-muted small">Quản lý quốc gia và số lượng tỉnh/thành phố trực thuộc trên hệ thống.</p>
    </div>
    <a href="{{ route('admin.country.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Quốc Gia
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.country') }}" method="GET" class="form-row align-items-center">
            <div class="col-md-9 mb-2 mb-md-0">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Nhập tên hoặc mã quốc gia...">
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.country') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Quốc Gia ({{ $countries->total() }} bản ghi)</h6>
        <a href="{{ route('admin.country.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 160px;">Mã ID &amp; Hình Ảnh</th>
                        <th style="min-width: 180px;">Tên Quốc Gia</th>
                        <th class="text-center" style="width: 140px; white-space: nowrap;">Mã Quốc Gia</th>
                        <th style="width: 200px;">Số Tỉnh / Thành Phố</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Mã ID &amp; Hình Ảnh</th>
                        <th>Tên Quốc Gia</th>
                        <th class="text-center">Mã Quốc Gia</th>
                        <th>Số Tỉnh / Thành Phố</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($countries as $c)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('images/' . ($c->image ?: 'room-1.jpg')) }}" class="thumb-preview mr-2" onerror="this.src='{{ asset('hotelier/img/room-1.jpg') }}'">
                                    <span class="font-weight-bold text-muted">#{{ $c->id }}</span>
                                </div>
                            </td>
                            <td class="font-weight-bold text-gray-800">{{ $c->name }}</td>
                            <td><span class="badge badge-dark">{{ $c->code ?: 'VN' }}</span></td>
                            <td>
                                <span class="badge badge-info badge-pill-status">{{ $c->provinces_count ?? $c->provinces()->count() }} tỉnh/thành</span>
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.country.edit', $c->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.country.destroy', $c->id) }}"
                                        data-name="quốc gia {{ $c->name }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có quốc gia nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $countries->links() }}
        </div>
    </div>
</div>
@endsection
