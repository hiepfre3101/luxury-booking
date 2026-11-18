<!-- Sidebar (SB Admin 2 Format) -->
<ul class="navbar-nav admin-flat-navy sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-hotel"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Luxury Admin <sup>VN</sup></div>
    </a>

    <!-- Divider -->
    <div class="sidebar-divider my-0"></div>

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard Thống Kê</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.room.detail*') || request()->routeIs('admin.room.calendar*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.room.detail') }}">
            <i class="fas fa-fw fa-calendar-alt"></i>
            <span>Lịch Đặt Phòng</span>
        </a>
    </li>

    <!-- Divider -->
    <div class="sidebar-divider my-2"></div>

    <!-- Heading -->
    <div class="sidebar-heading">
        Nghiệp Vụ Đặt Phòng
    </div>

    <li class="nav-item {{ request()->routeIs('admin.booking*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.booking') }}">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Quản Lý Đặt Phòng</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.status_history*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.status_history') }}">
            <i class="fas fa-fw fa-history"></i>
            <span>Nhật Ký Trạng Thái</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.coupon*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.coupon') }}">
            <i class="fas fa-fw fa-ticket-alt"></i>
            <span>Mã Giảm Giá</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.payment*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.payment') }}">
            <i class="fas fa-fw fa-credit-card"></i>
            <span>Phương Thức Thanh Toán</span>
        </a>
    </li>

    <!-- Divider -->
    <div class="sidebar-divider my-2"></div>

    <!-- Heading -->
    <div class="sidebar-heading">
        Phòng & Chỗ Nghỉ
    </div>

    <li class="nav-item {{ request()->routeIs('admin.room.list*') || request()->routeIs('admin.room.create*') || request()->routeIs('admin.room.edit*') || request()->routeIs('admin.room.show*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.room.list') }}">
            <i class="fas fa-fw fa-bed"></i>
            <span>Quản Lý Phòng</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.room_type*') || request()->routeIs('admin.room.type*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.room_type') }}">
            <i class="fas fa-fw fa-layer-group"></i>
            <span>Loại Phòng</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.facility*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.facility') }}">
            <i class="fas fa-fw fa-concierge-bell"></i>
            <span>Danh Mục Tiện Nghi</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.room.facility*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.room.facility') }}">
            <i class="fas fa-fw fa-cogs"></i>
            <span>Tiện Nghi Từng Phòng</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.hotel*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.hotel') }}">
            <i class="fas fa-fw fa-building"></i>
            <span>Khách Sạn / Chỗ Nghỉ</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.category*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.category') }}">
            <i class="fas fa-fw fa-tags"></i>
            <span>Danh Mục Chỗ Nghỉ</span>
        </a>
    </li>

    <!-- Divider -->
    <div class="sidebar-divider my-2"></div>

    <!-- Heading -->
    <div class="sidebar-heading">
        Địa Điểm & Khách Hàng
    </div>

    <li class="nav-item {{ request()->routeIs('admin.province*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.province') }}">
            <i class="fas fa-fw fa-map-marker-alt"></i>
            <span>Tỉnh / Thành Phố</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.country*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.country') }}">
            <i class="fas fa-fw fa-globe-asia"></i>
            <span>Quốc Gia</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.guest*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.guest') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Quản Lý Khách Hàng</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.star_rating*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.star_rating') }}">
            <i class="fas fa-fw fa-star"></i>
            <span>Đánh Giá Phòng</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.notification*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.notification') }}">
            <i class="fas fa-fw fa-bell"></i>
            <span>Thông Báo Khách Hàng</span>
        </a>
    </li>

    @superadmin
    <li class="nav-item {{ request()->routeIs('admin.staff*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.staff') }}">
            <i class="fas fa-fw fa-user-shield"></i>
            <span>Quản Lý Quản Trị Viên</span>
        </a>
    </li>
    @endsuperadmin

    <!-- Divider -->
    <div class="sidebar-divider d-none d-md-block my-2"></div>

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->
