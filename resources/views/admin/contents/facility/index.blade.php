@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Danh Mục Tiện Nghi - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Danh Mục Tiện Nghi</h1>
        <p class="mb-0 text-muted small">Quản lý các tiện nghi phòng và dịch vụ khách sạn (Wifi, Điều hòa, Bồn tắm, Hồ bơi...).</p>
    </div>
    <a href="{{ route('admin.facility.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Tiện Nghi Mới
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.facility') }}" method="GET" class="form-row align-items-center">
            <div class="col-md-9 mb-2 mb-md-0">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Tìm kiếm tên tiện nghi hoặc mô tả...">
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.facility') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Danh Sách Tiện Nghi ({{ $facilities->total() }} bản ghi)</h6>
        <a href="{{ route('admin.facility.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th class="col-id">Mã ID</th>
                        <th style="width: 180px; min-width: 140px;">Biểu Tượng</th>
                        <th style="min-width: 200px;">Tên Tiện Nghi</th>
                        <th>Mô Tả Chi Tiết</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th class="col-id">Mã ID</th>
                        <th>Biểu Tượng</th>
                        <th>Tên Tiện Nghi</th>
                        <th>Mô Tả Chi Tiết</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($facilities as $f)
                        <tr>
                            <td class="col-id font-weight-bold text-muted">#{{ $f->id }}</td>
                            <td>
                                <span class="btn btn-sm btn-light border">
                                    <i class="{{ $f->icon ?: 'fas fa-check-circle' }} text-primary mr-1"></i>
                                    <code>{{ $f->icon ?: 'fas fa-check-circle' }}</code>
                                </span>
                            </td>
                            <td class="font-weight-bold text-gray-800">{{ $f->name }}</td>
                            <td class="text-muted">{{ $f->description ?: 'Tiện nghi tiêu chuẩn phục vụ khách lưu trú' }}</td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.facility.edit', $f->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.facility.destroy', $f->id) }}"
                                        data-name="tiện nghi {{ $f->name }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có tiện nghi nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $facilities->links() }}
        </div>
    </div>
</div>

@endsection
