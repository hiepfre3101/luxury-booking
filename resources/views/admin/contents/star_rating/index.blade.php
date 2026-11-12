@extends('admin.layouts.dashboard')
@section('title', 'Quản Lý Đánh Giá Phòng - Luxury Booking Admin')
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Quản Lý & Kiểm Duyệt Đánh Giá Phòng</h1>
        <p class="mb-0 text-muted small">Xem đánh giá từ 1–5 sao của khách hàng sau lưu trú, phản hồi và ẩn/hiển thị đánh giá vi phạm.</p>
    </div>
    <a href="{{ route('admin.star_rating.create') }}" class="btn btn-sm btn-primary ">
        <i class="fas fa-plus fa-sm mr-1"></i> Thêm Đánh Giá
    </a>
</div>

<div class="card mb-4 border-left-primary">
    <div class="card-body py-3">
        <form action="{{ route('admin.star_rating') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-5 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tìm kiếm nội dung / khách hàng</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Nhập nội dung nhận xét, tên khách hàng...">
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Số sao</label>
                <select name="rating" class="form-control form-control-sm">
                    <option value="">-- Mọi mức sao --</option>
                    @for($s = 5; $s >= 1; $s--)
                        <option value="{{ $s }}" {{ (string)($rating ?? '') === (string)$s ? 'selected' : '' }}>{{ $s }} Sao</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Trạng thái duyệt</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="">-- Tất cả --</option>
                    <option value="approved" {{ ($status ?? '') === 'approved' ? 'selected' : '' }}>Đang hiển thị</option>
                    <option value="hidden" {{ ($status ?? '') === 'hidden' ? 'selected' : '' }}>Đã ẩn</option>
                </select>
            </div>
            <div class="col-md-3 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-2"><i class="fas fa-search mr-1"></i> Tìm kiếm</button>
                <a href="{{ route('admin.star_rating') }}" class="btn btn-sm btn-light border"><i class="fas fa-redo"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Bảng 5 cột chuẩn SB Admin 2 tables.html -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Bảng Đánh Giá Phòng ({{ $star_ratings->total() }} bản ghi)</h6>
        <a href="{{ route('admin.star_rating.create') }}" class="btn btn-sm btn-success"><i class="fas fa-plus mr-1"></i> Thêm Mới</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th style="min-width: 180px;">Khách Hàng &amp; Đơn Đặt</th>
                        <th style="min-width: 200px;">Phòng &amp; Khách Sạn</th>
                        <th>Điểm Sao &amp; Nội Dung Nhận Xét</th>
                        <th class="text-center" style="width: 170px;">Trạng Thái Kiểm Duyệt</th>
                        <th class="text-center" style="width: 140px; white-space: nowrap;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Khách Hàng &amp; Đơn Đặt</th>
                        <th>Phòng &amp; Khách Sạn</th>
                        <th>Điểm Sao &amp; Nội Dung Nhận Xét</th>
                        <th class="text-center">Trạng Thái Kiểm Duyệt</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($star_ratings as $rev)
                        <tr>
                            <td>
                                <div class="font-weight-bold text-gray-800">{{ optional($rev->guest)->display_name ?? 'Khách hàng' }}</div>
                                <div class="small text-muted">
                                    Đơn: <a href="{{ $rev->booking_id ? route('admin.booking.show', $rev->booking_id) : '#' }}">#{{ optional($rev->booking)->booking_code ?: $rev->booking_id }}</a>
                                </div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-primary">{{ optional($rev->room)->display_name ?? optional(optional($rev->booking)->room)->display_name ?? 'Phòng khách sạn' }}</div>
                                <div class="small text-muted">{{ optional($rev->hotel)->name ?? optional(optional(optional($rev->booking)->room)->hotel)->name ?? 'Luxury Hotel' }}</div>
                            </td>
                            <td>
                                <div class="text-warning mb-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="{{ $i <= (int)$rev->rating ? 'fas' : 'far' }} fa-star"></i>
                                    @endfor
                                    <strong class="text-dark ml-1">({{ $rev->rating }}/5)</strong>
                                </div>
                                <div class="text-gray-800">{{ $rev->comment }}</div>
                                @if($rev->admin_reply)
                                    <div class="small text-info mt-1"><i class="fas fa-reply mr-1"></i><strong>Phản hồi Admin:</strong> {{ $rev->admin_reply }}</div>
                                @endif
                            </td>
                            <td>
                                @if($rev->status === 'approved')
                                    <span class="badge badge-success badge-pill-status">Đang hiển thị</span>
                                @elseif($rev->status === 'hidden')
                                    <span class="badge badge-secondary badge-pill-status">Đã ẩn</span>
                                @else
                                    <span class="badge badge-warning text-dark badge-pill-status">Chờ duyệt</span>
                                @endif
                            </td>
                            <td class="text-center action-btn-group">
                                <form action="{{ route('admin.star_rating.toggle', $rev->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm" title="{{ $rev->status === 'approved' ? 'Ẩn đánh giá' : 'Hiển thị đánh giá' }}">
                                        <i class="fas {{ $rev->status === 'approved' ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.star_rating.edit', $rev->id) }}" class="btn btn-primary btn-sm" title="Sửa & Phản hồi">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger btn-sm btn-delete-confirm"
                                        data-url="{{ route('admin.star_rating.destroy', $rev->id) }}"
                                        data-name="đánh giá #{{ $rev->id }}"
                                        title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có đánh giá nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            {{ $star_ratings->links() }}
        </div>
    </div>
</div>
@endsection
