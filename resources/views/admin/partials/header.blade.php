<!-- Topbar (SB Admin 2 Format) -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top ">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Search (Tìm kiếm nhanh đơn đặt phòng theo mã/khách hàng) -->
    <form action="{{ route('admin.booking') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-light border-0 small" placeholder="Tra cứu nhanh mã đặt phòng BK-..., tên hoặc SĐT khách..." aria-label="Search">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <!-- Nav Item - Quick Link to Customer Website -->
        <li class="nav-item mx-1 d-flex align-items-center">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-primary ">
                <i class="fas fa-external-link-alt fa-sm mr-1"></i> Xem Website Khách Hàng
            </a>
        </li>

        @php
            $pendingCountTopbar = \App\Models\Frontend\BookingModel::where(function ($q) {
                $q->where('booking_status', 'pending')->orWhere('status', 'pending');
            })->count();
            $latestPendingTopbar = \App\Models\Frontend\BookingModel::where(function ($q) {
                $q->where('booking_status', 'pending')->orWhere('status', 'pending');
            })->orderByDesc('id')->limit(4)->get();
            $currentAdmin = Auth::guard('admin')->user();
        @endphp

        <!-- Nav Item - Alerts (Đơn chờ xác nhận) -->
        <li class="nav-item dropdown no-arrow mx-1">
            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-bell fa-fw"></i>
                @if($pendingCountTopbar > 0)
                    <span class="badge badge-danger badge-counter">{{ $pendingCountTopbar }}</span>
                @endif
            </a>
            <div class="dropdown-list dropdown-menu dropdown-menu-right animated--grow-in" aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header">
                    Đơn Đặt Phòng Chờ Xác Nhận ({{ $pendingCountTopbar }})
                </h6>
                @forelse($latestPendingTopbar as $item)
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.booking.show', $item->id) }}">
                        <div class="mr-3">
                            <div class="icon-circle bg-warning">
                                <i class="fas fa-calendar-plus text-white"></i>
                            </div>
                        </div>
                        <div>
                            <div class="small text-gray-500">{{ \Carbon\Carbon::parse($item->booking_date ?: $item->created_at)->format('d/m/Y H:i') }}</div>
                            <span class="font-weight-bold">#{{ $item->booking_code }} - {{ $item->name }} ({{ number_format($item->total_price) }}đ)</span>
                        </div>
                    </a>
                @empty
                    <div class="dropdown-item text-center small text-gray-500 py-3">Không có đơn chờ xác nhận mới</div>
                @endforelse
                <a class="dropdown-item text-center small text-gray-500" href="{{ route('admin.booking', ['status' => 'pending']) }}">Xem tất cả đơn đặt phòng</a>
            </div>
        </li>

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small font-weight-bold">
                    {{ optional($currentAdmin)->full_name ?? optional($currentAdmin)->user_name ?? 'Quản trị viên' }}
                    @if($currentAdmin)
                        <span class="badge badge-primary ml-1">Quản trị viên</span>
                    @endif
                </span>
                <img class="img-profile rounded-circle" src="{{ asset('sb-admin-2/img/undraw_profile.svg') }}">
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right animated--grow-in" aria-labelledby="userDropdown">
                @if($currentAdmin)
                    <div class="dropdown-header text-primary font-weight-bold">
                        <i class="fas fa-id-badge mr-1"></i> {{ $currentAdmin->role_label }}
                    </div>
                @endif
                <a class="dropdown-item" href="{{ route('admin.profile') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Hồ sơ cá nhân
                </a>
                <a class="dropdown-item" href="{{ route('admin.change_password') }}">
                    <i class="fas fa-key fa-sm fa-fw mr-2 text-gray-400"></i>
                    Đổi mật khẩu
                </a>
                @if(!$currentAdmin || $currentAdmin->isSuperAdmin())
                    <a class="dropdown-item" href="{{ route('admin.staff') }}">
                        <i class="fas fa-users-cog fa-sm fa-fw mr-2 text-gray-400"></i>
                        Quản lý quản trị viên
                    </a>
                @endif
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Đăng xuất
                </a>
            </div>
        </li>

    </ul>

</nav>
<!-- End of Topbar -->
