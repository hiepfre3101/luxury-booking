@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Danh Mục Chỗ Nghỉ - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Danh Mục Chỗ Nghỉ</h1>
        <p class="mb-0 text-muted small">Phân loại hình thức lưu trú: Khách sạn, Resort nghỉ dưỡng, Biệt thự (Villa), Căn hộ dịch vụ, Homestay.</p>
    </div>
    <a href="{{ route('admin.category.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Danh Mục
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.category') }}" method="GET" class="form-row align-items-center">
            <div class="col-md-9 mb-2 mb-md-0">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Nhập tên danh mục chỗ nghỉ để tìm kiếm...">
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.category') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Danh Mục Chỗ Nghỉ ({{ $categories->total() }} bản ghi)</h6>
        <a href="{{ route('admin.category.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th class="col-id">Mã ID</th>
                        <th style="width: 130px; text-align: center;">Hình Ảnh</th>
                        <th style="min-width: 200px;">Tên Danh Mục Chỗ Nghỉ</th>
                        <th style="width: 220px;">Số Khách Sạn Thuộc Danh Mục</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th class="col-id">Mã ID</th>
                        <th style="text-align: center;">Hình Ảnh</th>
                        <th>Tên Danh Mục Chỗ Nghỉ</th>
                        <th>Số Khách Sạn Thuộc Danh Mục</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($categories as $cat)
                        <tr>
                            <td class="col-id font-weight-bold text-muted">#{{ $cat->id }}</td>
                            <td class="text-center">
                                <img src="{{ asset('images/' . ($cat->image ?: 'room-1.jpg')) }}" class="thumb-preview" onerror="this.src='{{ asset('hotelier/img/room-1.jpg') }}'">
                            </td>
                            <td class="font-weight-bold text-gray-800">{{ $cat->name }}</td>
                            <td>
                                <span class="badge badge-primary badge-pill-status">{{ $cat->hotels_count ?? $cat->hotels()->count() }} cơ sở</span>
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.category.edit', $cat->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.category.destroy', $cat->id) }}"
                                        data-name="danh mục {{ $cat->name }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có danh mục chỗ nghỉ nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
