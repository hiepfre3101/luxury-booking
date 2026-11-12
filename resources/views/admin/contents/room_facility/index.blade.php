@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Tiện Nghi Từng Phòng - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý Tiện Nghi Từng Phòng</h1>
        <p class="mb-0 text-muted small">Gán và cấu hình danh sách tiện nghi đi kèm cho từng phòng cụ thể.</p>
    </div>
    <a href="{{ route('admin.room.facility.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Gán Tiện Nghi Cho Phòng
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.room.facility') }}" method="GET" class="form-row align-items-center">
            <div class="col-md-9 mb-2 mb-md-0">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Tìm theo mã phòng, tên phòng hoặc ghi chú tiện nghi...">
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.room.facility') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Tiện Nghi Phòng ({{ $roomFacilities->total() }} bản ghi)</h6>
        <a href="{{ route('admin.room.facility.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th class="col-id">Mã ID</th>
                        <th style="width: 250px; min-width: 200px;">Phòng &amp; Khách Sạn</th>
                        <th>Danh Sách Tiện Nghi Đã Gán</th>
                        <th style="width: 230px; min-width: 180px;">Ghi Chú Tiện Nghi</th>
                        <th class="text-center" style="width: 130px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th class="col-id">Mã ID</th>
                        <th>Phòng &amp; Khách Sạn</th>
                        <th>Danh Sách Tiện Nghi Đã Gán</th>
                        <th>Ghi Chú Tiện Nghi</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($roomFacilities as $rf)
                        <tr>
                            <td class="col-id font-weight-bold text-muted">#{{ $rf->id }}</td>
                            <td>
                                <div class="font-weight-bold text-gray-800">{{ optional($rf->room)->display_name ?? ('Phòng #' . $rf->room_id) }}</div>
                                <div class="small text-muted">{{ optional(optional($rf->room)->hotel)->name ?? 'Luxury Hotel' }}</div>
                            </td>
                            <td>
                                @php
                                    $ids = $rf->facility_ids_array;
                                @endphp
                                @forelse($ids as $fid)
                                    @if(isset($allFacilities[$fid]))
                                        <span class="badge badge-info mr-1 mb-1">{{ $allFacilities[$fid]->name }}</span>
                                    @endif
                                @empty
                                    <span class="text-muted small">Chưa gán tiện nghi</span>
                                @endforelse
                            </td>
                            <td class="text-muted">{{ $rf->description ?: 'Tiện nghi tiêu chuẩn' }}</td>
                            <td class="text-center action-btn-group">
                                <a href="{{ route('admin.room.facility.edit', $rf->id) }}" class="btn btn-primary btn-sm" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.room.facility.destroy', $rf->id) }}"
                                        data-name="tiện nghi của {{ optional($rf->room)->display_name ?: ('Phòng #' . $rf->room_id) }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có cấu hình tiện nghi phòng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $roomFacilities->links() }}
        </div>
    </div>
</div>

@endsection
