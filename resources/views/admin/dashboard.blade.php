@extends('admin.layouts.dashboard')
@section('title', 'Dashboard Thống Kê - Quản Trị Khách Sạn')
@section('content')

<!-- Page Heading & Report Export Actions -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Dashboard Thống Kê Hoạt Động</h1>
        <p class="mb-0 text-muted small">
            @if($canViewRevenue)
                Tổng quan công suất phòng, tình trạng đơn đặt phòng và doanh thu thực tế từ cơ sở dữ liệu.
            @else
                Tổng quan vận hành: công suất phòng và tình trạng đơn đặt phòng. Số liệu doanh thu chỉ dành cho Quản lý.
            @endif
        </p>
    </div>
    @if($canViewRevenue)
    <div class="d-flex align-items-center mt-3 mt-sm-0">
        <a href="{{ route('admin.report.export', ['type' => 'bookings', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-sm btn-primary shadow-sm mr-2 text-nowrap">
            <i class="fas fa-file-csv fa-sm text-white-50 mr-1"></i> DS Đặt Phòng (CSV)
        </a>
        <a href="{{ route('admin.report.export', ['type' => 'revenue', 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-sm btn-success shadow-sm mr-2 text-nowrap">
            <i class="fas fa-coins fa-sm text-white-50 mr-1"></i> Doanh Thu (CSV)
        </a>
        <a href="{{ route('admin.report.export', ['type' => 'occupancy']) }}" class="btn btn-sm btn-info shadow-sm text-nowrap">
            <i class="fas fa-bed fa-sm text-white-50 mr-1"></i> Công Suất Phòng (CSV)
        </a>
    </div>
    @endif
</div>

<!-- Filter Bar (Bộ lọc Ngày, Tháng, Năm) -->
<div class="card mb-4 border-bottom-primary">
    <div class="card-body py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <span class="small font-weight-bold text-primary">
                <i class="fas fa-concierge-bell mr-1"></i> TÌNH TRẠNG LƯU TRÚ HÔM NAY ({{ date('d/m/Y') }}):
            </span>
            <div class="d-flex flex-wrap">
                <a href="{{ route('admin.booking', ['date_from' => $today ?? date('Y-m-d'), 'date_to' => $today ?? date('Y-m-d')]) }}" class="badge badge-info py-2 px-3 mr-2 mb-1">
                    <i class="fas fa-plane-arrival mr-1"></i> Khách nhận phòng hôm nay: {{ $arrivalsTodayCount ?? 0 }} đoàn
                </a>
                <a href="{{ route('admin.booking', ['status' => 'checked_in']) }}" class="badge badge-success py-2 px-3 mr-2 mb-1">
                    <i class="fas fa-plane-departure mr-1"></i> Khách trả phòng hôm nay: {{ $departuresTodayCount ?? 0 }} đoàn
                </a>
                <a href="{{ route('admin.booking', ['status' => 'pending']) }}" class="badge badge-warning text-dark py-2 px-3 mb-1">
                    <i class="fas fa-bell mr-1"></i> Đơn chờ duyệt gấp: {{ $urgentPendingCount ?? 0 }} đơn
                </a>
            </div>
        </div>
        <form action="{{ route('admin.dashboard') }}" method="GET" class="form-row align-items-end">
            <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tiêu chí ngày</label>
                <select name="date_type" class="form-control form-control-sm">
                    <option value="booking_date" {{ ($dateType ?? 'booking_date') === 'booking_date' ? 'selected' : '' }}>Ngày tạo đơn</option>
                    <option value="check_in_date" {{ ($dateType ?? 'booking_date') === 'check_in_date' ? 'selected' : '' }}>Ngày nhận phòng</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Năm thống kê</label>
                <select name="year" class="form-control form-control-sm">
                    @for($y = date('Y') + 1; $y >= 2021; $y--)
                        <option value="{{ $y }}" {{ (int)$year === $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Tháng</label>
                <select name="month" class="form-control form-control-sm">
                    <option value="">-- Tất cả 12 tháng --</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ (string)$month === (string)$m ? 'selected' : '' }}>Tháng {{ $m }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Từ ngày</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 col-sm-6 mb-2 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Đến ngày</label>
                <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 col-sm-12 d-flex">
                <button type="submit" class="btn btn-sm btn-primary btn-block mr-1">
                    <i class="fas fa-filter mr-1"></i> Lọc dữ liệu
                </button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-light border" title="Đặt lại">
                    <i class="fas fa-sync-alt"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Row 1: KPI Cards (Phòng & Doanh Thu) -->
<div class="row">
    <!-- Tổng số phòng -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Tổng Số Phòng Hệ Thống</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalRooms) }} phòng</div>
                        <div class="stat-subtext mt-1">Thuộc {{ number_format($totalHotels) }} khách sạn / cơ sở</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-door-open fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Số phòng đang trống vs Đang sử dụng -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Phòng Đang Trống / Sử Dụng</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($availableRooms) }} trống / {{ number_format($occupiedRooms) }} đang ở</div>
                        <div class="stat-subtext mt-1">Bảo trì / Ngừng KD: {{ number_format($maintenanceRooms) }} phòng</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bed fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!$canViewRevenue)
    <!-- Nhân viên: lượt nhận / trả phòng hôm nay thay cho thẻ doanh thu -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Nhận / Trả Phòng Hôm Nay</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($arrivalsTodayCount) }} nhận / {{ number_format($departuresTodayCount) }} trả</div>
                        <div class="stat-subtext mt-1">Đơn chờ duyệt: {{ number_format($urgentPendingCount) }} đơn</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-concierge-bell fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Doanh thu ghi nhận -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Doanh Thu Đủ Điều Kiện</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($recognizedRevenue) }} VNĐ</div>
                        <div class="stat-subtext mt-1">
                            <span class="text-success font-weight-bold"><i class="fas fa-check-circle"></i> Thực thu: {{ number_format($actualPaidRevenue ?? 0) }}đ</span>
                            <span class="mx-1">·</span>
                            <span class="text-warning font-weight-bold"><i class="fas fa-clock"></i> Chờ thu: {{ number_format($pendingCollectionRevenue ?? 0) }}đ</span>
                        </div>
                        @if(($noShowRevenue ?? 0) > 0)
                            <div class="stat-subtext mt-1 text-muted">
                                <i class="fas fa-user-slash"></i> Gồm phí vắng mặt: {{ number_format($noShowRevenue) }}đ
                            </div>
                        @endif
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Tổng số khách hàng -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Tổng Khách Hàng Đăng Ký</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalGuests) }} tài khoản</div>
                        <div class="stat-subtext mt-1">Hoạt động trên hệ thống</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row Chuyên Ngành Khách Sạn: Bộ 3 Chỉ Số Sống Còn (Hospitality KPIs) -->
<div class="row">
    <!-- 1. Tỷ lệ lấp đầy phòng (OCC %) -->
    <div class="{{ $canViewRevenue ? 'col-xl-4 col-md-4' : 'col-12' }} mb-4">
        <div class="card border-bottom-primary shadow-sm h-100 py-2" style="border-left: 4px solid #4e73df;">
            <div class="card-body py-2">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            <i class="fas fa-chart-pie mr-1"></i>Công Suất Phòng (Occupancy - OCC)
                        </div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $kpiOccupancyRate }}%</div>
                        <div class="stat-subtext mt-1 text-muted">
                            Đang sử dụng: <strong>{{ number_format($occupiedRooms) }}</strong> / {{ number_format($totalRooms) }} phòng toàn hệ thống
                        </div>
                    </div>
                    <div class="col-auto">
                        <span class="badge badge-{{ $kpiOccupancyRate >= 70 ? 'success' : ($kpiOccupancyRate >= 40 ? 'primary' : 'warning') }} p-2">
                            {{ $kpiOccupancyRate >= 70 ? 'Lý tưởng' : ($kpiOccupancyRate >= 40 ? 'Trung bình' : 'Cần kích cầu') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($canViewRevenue)
    <!-- 2. Giá phòng bình quân mỗi lượt (ADR) -->
    <div class="col-xl-4 col-md-4 mb-4">
        <div class="card border-bottom-success shadow-sm h-100 py-2" style="border-left: 4px solid #1cc88a;">
            <div class="card-body py-2">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            <i class="fas fa-tag mr-1"></i>Giá Phòng Bình Quân (ADR)
                        </div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($kpiAdr) }} đ</div>
                        <div class="stat-subtext mt-1 text-muted">
                            Doanh thu thực tính trên mỗi đơn đặt phòng thành công
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Doanh thu trên mỗi phòng sẵn có (RevPAR) -->
    <div class="col-xl-4 col-md-4 mb-4">
        <div class="card border-bottom-info shadow-sm h-100 py-2" style="border-left: 4px solid #36b9cc;">
            <div class="card-body py-2">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            <i class="fas fa-calculator mr-1"></i>Doanh Thu / Phòng Sẵn Có (RevPAR)
                        </div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">{{ number_format($kpiRevPar) }} đ</div>
                        <div class="stat-subtext mt-1 text-muted">
                            Hiệu suất khai thác tài sản phòng thực tế
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-balance-scale fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Row 2: KPI Cards (Chi tiết trạng thái đặt phòng) -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-dark h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">Tổng Lượt Đặt Phòng</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalBookings) }} đơn</div>
                        <div class="stat-subtext mt-1">Đã trả phòng: {{ number_format($checkedOutBookings) }} đơn</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Đơn Đang Chờ Xác Nhận</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($pendingBookings) }} đơn</div>
                        <div class="stat-subtext mt-1">
                            <a href="{{ route('admin.booking', ['status' => 'pending']) }}" class="text-warning font-weight-bold">Xử lý ngay &rarr;</a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-hourglass-half fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Đã Xác Nhận & Đang Ở</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($confirmedBookings + $checkedInBookings) }} đơn</div>
                        <div class="stat-subtext mt-1">Xác nhận: {{ $confirmedBookings }} | Check-in: {{ $checkedInBookings }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-double fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Lượt Đặt Phòng Đã Hủy</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($cancelledBookings) }} đơn</div>
                        <div class="stat-subtext mt-1">Đã giải phóng quỹ phòng trống</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-ban fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Charts (Doanh thu theo tháng & Tỷ lệ sử dụng phòng) -->
<div class="row">
    @if($canViewRevenue)
    <!-- Biểu đồ 1: Doanh thu theo tháng -->
    <div class="col-xl-8 col-lg-7">
        <div class="card mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Biểu Đồ Doanh Thu Theo Tháng (VNĐ)</h6>
                <span class="badge badge-primary">Năm {{ $year }}</span>
            </div>
            <div class="card-body">
                <div class="chart-area" style="height: 300px;">
                    <canvas id="monthlyRevenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Biểu đồ 3: Tỷ lệ sử dụng phòng -->
    <div class="{{ $canViewRevenue ? 'col-xl-4 col-lg-5' : 'col-12' }}">
        <div class="card mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Tỷ Lệ Sử Dụng Phòng Hiện Tại</h6>
            </div>
            <div class="card-body">
                <div class="chart-pie pt-2 pb-2" style="height: 245px;">
                    <canvas id="roomOccupancyChart"></canvas>
                </div>
                <div class="mt-3 text-center small">
                    <span class="mr-2"><i class="fas fa-circle text-success"></i> Đang trống ({{ $availableRooms }})</span>
                    <span class="mr-2"><i class="fas fa-circle text-primary"></i> Đang sử dụng ({{ $occupiedRooms }})</span>
                    <span class="mr-2"><i class="fas fa-circle text-warning"></i> Bảo trì ({{ $maintenanceRooms }})</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 4: Charts (Số lượng đặt phòng theo thời gian & Các loại phòng được đặt nhiều) -->
<div class="row">
    <!-- Biểu đồ 2: Số lượng đặt phòng theo tháng -->
    <div class="col-xl-6 col-lg-6">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Số Lượng Đơn Đặt Phòng Theo Tháng</h6>
            </div>
            <div class="card-body">
                <div class="chart-bar" style="height: 280px;">
                    <canvas id="monthlyBookingsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ 4: Các loại phòng được đặt nhiều -->
    <div class="col-xl-6 col-lg-6">
        <div class="card mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Các Hạng Phòng Được Đặt Nhiều Nhất</h6>
            </div>
            <div class="card-body">
                <div class="chart-bar" style="height: 280px;">
                    <canvas id="popularRoomTypesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 5: Bảng Đơn Đặt Phòng Gần Đây (Chuẩn 5 cột SB Admin 2 tables.html) -->
<div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Danh Sách Đơn Đặt Phòng Mới Nhất</h6>
        <div>
            <a href="{{ route('admin.booking.create') }}" class="btn btn-sm btn-success mr-1">
                <i class="fas fa-plus fa-sm mr-1"></i> Tạo Đơn Đặt Phòng
            </a>
            <a href="{{ route('admin.booking') }}" class="btn btn-sm btn-primary ">
                Xem Tất Cả Đơn &rarr;
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th>Mã Đơn & Khách Hàng</th>
                        <th>Phòng & Khách Sạn</th>
                        <th>Lịch Lưu Trú</th>
                        <th>Tổng Tiền & Trạng Thái</th>
                        <th class="text-center" style="width: 200px; min-width: 190px;">Chức năng</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Mã Đơn & Khách Hàng</th>
                        <th>Phòng & Khách Sạn</th>
                        <th>Lịch Lưu Trú</th>
                        <th>Tổng Tiền & Trạng Thái</th>
                        <th class="text-center">Chức năng</th>
                    </tr>
                </tfoot>
                <tbody>
                    @forelse($recentBookings as $item)
                        <tr>
                            <td>
                                <div class="font-weight-bold text-primary">#{{ $item->booking_code ?: ('BK-' . $item->id) }}</div>
                                <div class="font-weight-bold text-gray-800">{{ $item->name }}</div>
                                <div class="small text-muted">{{ $item->phone ?: $item->email }}</div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-gray-800">{{ optional($item->room)->display_name ?? 'Phòng tiêu chuẩn' }}</div>
                                <div class="small text-muted">{{ optional($item->hotel)->name ?? 'Luxury Hotel' }} (x{{ $item->room_number }} phòng)</div>
                            </td>
                            <td>
                                <div><span class="badge badge-light border">Nhận: {{ \Carbon\Carbon::parse($item->check_in_date)->format('d/m/Y') }}</span></div>
                                <div class="mt-1"><span class="badge badge-light border">Trả: {{ \Carbon\Carbon::parse($item->check_out_date)->format('d/m/Y') }}</span></div>
                            </td>
                            <td>
                                <div class="font-weight-bold text-danger">{{ number_format($item->total_price) }} VNĐ</div>
                                <span class="badge badge-{{ $item->status_badge_class }} badge-pill-status mt-1">{{ $item->status_label }}</span>
                            </td>
                            <td class="text-center action-btn-group">
                                @if($item->status === 'pending')
                                    <form action="{{ route('admin.booking.status', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="confirmed">
                                        <input type="hidden" name="admin_note" value="Duyệt nhanh từ Dashboard">
                                        <button type="submit" class="btn btn-success btn-sm" title="Xác nhận đơn ngay">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @elseif($item->status === 'confirmed')
                                    <form action="{{ route('admin.booking.status', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="checked_in">
                                        <input type="hidden" name="admin_note" value="Check-in nhanh từ Dashboard">
                                        <button type="submit" class="btn btn-primary btn-sm" title="Check-in nhận phòng">
                                            <i class="fas fa-key"></i>
                                        </button>
                                    </form>
                                @elseif($item->status === 'checked_in')
                                    <form action="{{ route('admin.booking.status', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="checked_out">
                                        <input type="hidden" name="admin_note" value="Check-out trả phòng từ Dashboard">
                                        <button type="submit" class="btn btn-secondary btn-sm" title="Check-out trả phòng">
                                            <i class="fas fa-sign-out-alt"></i>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.booking.show', $item->id) }}" class="btn btn-info btn-sm" title="Chi tiết & Xử lý">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.booking.edit', $item->id) }}" class="btn btn-primary btn-sm" title="Sửa">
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
                            <td colspan="5" class="text-center text-muted py-4">Chưa có đơn đặt phòng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
    var monthLabels = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
    var bookingsCountData = @json(array_values($monthlyBookings));
    var occupancyData = @json(array_values($occupancyChartData));
    var popularLabels = @json($popularRoomTypes->pluck('type_name'));
    var popularCounts = @json($popularRoomTypes->pluck('total_bookings'));

    @if($canViewRevenue)
    // 1. Biểu đồ doanh thu theo tháng (chỉ Quản lý trở lên)
    var revenueData = @json(array_values($monthlyRevenue));
    var ctxRev = document.getElementById('monthlyRevenueChart');
    if (ctxRev) {
        new Chart(ctxRev, {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: revenueData,
                    backgroundColor: 'rgba(78, 115, 223, 0.08)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    pointRadius: 3,
                    pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                    pointBorderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 2,
                    fill: true
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            callback: function(value) {
                                return value.toLocaleString('vi-VN') + ' đ';
                            }
                        }
                    }]
                }
            }
        });
    }
    @endif

    // 2. Biểu đồ tỷ lệ sử dụng phòng
    var ctxOcc = document.getElementById('roomOccupancyChart');
    if (ctxOcc) {
        new Chart(ctxOcc, {
            type: 'doughnut',
            data: {
                labels: ['Đang trống', 'Đang sử dụng', 'Bảo trì'],
                datasets: [{
                    data: occupancyData,
                    backgroundColor: ['#1cc88a', '#4e73df', '#f6c23e'],
                    hoverBackgroundColor: ['#17a673', '#2e59d9', '#dda20a'],
                    hoverBorderColor: 'rgba(234, 236, 244, 1)'
                }]
            },
            options: {
                maintainAspectRatio: false,
                cutoutPercentage: 68,
                legend: { display: false }
            }
        });
    }

    // 3. Biểu đồ số lượng đặt phòng theo tháng
    var ctxBook = document.getElementById('monthlyBookingsChart');
    if (ctxBook) {
        new Chart(ctxBook, {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Số đơn đặt phòng',
                    data: bookingsCountData,
                    backgroundColor: '#36b9cc',
                    hoverBackgroundColor: '#2c9faf'
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }]
                }
            }
        });
    }

    // 4. Biểu đồ các loại phòng được đặt nhiều
    var ctxPop = document.getElementById('popularRoomTypesChart');
    if (ctxPop) {
        new Chart(ctxPop, {
            type: 'horizontalBar',
            data: {
                labels: popularLabels,
                datasets: [{
                    label: 'Số lượt đặt',
                    data: popularCounts,
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796']
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    xAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }]
                }
            }
        });
    }
</script>
@endsection
