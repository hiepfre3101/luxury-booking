@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Tỉnh / Thành Phố - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Tỉnh / Thành Phố Du Lịch</h1>
        <p class="mb-0 text-muted small">Quản lý các điểm đến tỉnh/thành phố và danh sách khách sạn trực thuộc.</p>
    </div>
    <a href="{{ route('admin.province.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Tỉnh / Thành Phố
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.province') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-5 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tên Tỉnh / Thành phố</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Nhập tên tỉnh/thành phố...">
            </div>
            <div class="col-md-4 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Quốc gia</label>
                <select name="country_id" class="form-control form-control-sm">
                    <option value="">-- Tất cả quốc gia --</option>
                    @foreach($countries ?? [] as $c)
                        <option value="{{ $c->id }}" {{ (string)($countryId ?? '') === (string)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.province') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Tỉnh / Thành Phố ({{ $provinces->total() }} bản ghi)</h6>
        <a href="{{ route('admin.province.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 160px;">Hình Ảnh &amp; ID</th>
                        <th style="min-width: 180px;">Tên Tỉnh / Thành Phố</th>
                        <th style="min-width: 140px;">Thuộc Quốc Gia</th>
                        <th style="width: 220px;">Số Khách Sạn Trực Thuộc</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Hình Ảnh &amp; ID</th>
                        <th>Tên Tỉnh / Thành Phố</th>
                        <th>Thuộc Quốc Gia</th>
                        <th>Số Khách Sạn Trực Thuộc</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($provinces as $p)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('images/' . ($p->image ?: 'room-1.jpg')) }}" class="thumb-preview mr-2" onerror="this.src='{{ asset('hotelier/img/room-1.jpg') }}'">
                                    <span class="font-weight-bold text-muted">#{{ $p->id }}</span>
                                </div>
                            </td>
                            <td class="font-weight-bold text-gray-800">{{ $p->name }}</td>
                            <td>
                                <span class="badge badge-light border"><i class="fas fa-globe-asia text-primary mr-1"></i>{{ optional($p->country)->name ?? 'Việt Nam' }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.province.hotel', $p->id) }}" class="badge badge-info badge-pill-status">
                                    {{ $p->hotels_count ?? $p->hotels()->count() }} khách sạn
                                </a>
                            </td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.province.hotel', $p->id) }}" class="btn btn-info btn-sm" title="Xem khách sạn">
                                    <i class="fas fa-building"></i>
                                </a>
                                <a href="{{ route('admin.province.edit', $p->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.province.destroy', $p->id) }}"
                                        data-name="tỉnh/thành phố {{ $p->name }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Không tìm thấy tỉnh/thành phố nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $provinces->links() }}
        </div>
    </div>
</div>
@endsection
