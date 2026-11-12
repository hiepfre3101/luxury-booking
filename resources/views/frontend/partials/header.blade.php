<!-- Header Start -->
<header class="bg-dark">
    {{-- Tầng 1: Thanh tiện ích trên cùng (Desktop) --}}
    <div class="header-utility-bar d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-4">
                <span class="small text-dark">
                    <i class="fa fa-envelope text-primary me-2"></i>booking@pacifichotel.vn
                </span>
                <span class="small text-dark tabular-nums">
                    <i class="fa fa-phone-alt text-primary me-2"></i>+84 1900 6868
                </span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('booking.lookup') }}" class="header-utility-link small {{ request()->routeIs('booking.lookup') ? 'active' : '' }}">
                    <i class="fa fa-search text-primary me-1"></i>Tra cứu đơn
                </a>

                {{-- Dropdown Phòng vừa xem gần đây --}}
                <div class="dropdown">
                    <a href="#" class="header-utility-link small dropdown-toggle" data-bs-toggle="dropdown" title="Phòng vừa xem gần đây">
                        <i class="fa fa-history me-1 text-primary"></i>Vừa xem
                        <span class="badge bg-primary text-dark ms-1 d-none tabular-nums" id="headerRecentViewedCount">0</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end rounded-0 m-0 p-2" style="min-width: 290px;" id="headerRecentViewedMenu">
                        <div class="px-2 py-1 d-flex justify-content-between align-items-center">
                            <small class="fw-bold text-muted">Phòng đã xem gần đây</small>
                            <button type="button" class="btn btn-link btn-sm p-0 text-danger text-decoration-none" onclick="window.clearRecentlyViewedRooms && window.clearRecentlyViewedRooms();">Xóa</button>
                        </div>
                        <div id="headerRecentViewedList" class="py-1">
                            <div class="px-2 py-2 text-muted small">Chưa có phòng nào được xem gần đây.</div>
                        </div>
                    </div>
                </div>

                @if(!empty($currentGuest))
                    {{-- Chuông thông báo --}}
                    <div class="dropdown">
                        <a href="#" class="header-utility-link small dropdown-toggle position-relative" data-bs-toggle="dropdown" title="Thông báo của bạn">
                            <i class="fa fa-bell {{ ($unreadNotifCount ?? 0) > 0 ? 'text-primary' : '' }}"></i>
                            @if(($unreadNotifCount ?? 0) > 0)
                                <span class="badge bg-danger rounded-pill ms-1 tabular-nums">{{ $unreadNotifCount }}</span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end rounded-0 m-0 p-0" style="min-width: 320px; max-width: 360px;">
                            <div class="px-3 py-2 bg-dark text-white d-flex justify-content-between align-items-center">
                                <span class="small fw-bold"><i class="fa fa-bell text-primary me-1"></i>Thông báo đặt phòng</span>
                                @if(($unreadNotifCount ?? 0) > 0)
                                    <span class="badge bg-primary text-dark tabular-nums">{{ $unreadNotifCount }} mới</span>
                                @endif
                            </div>
                            @if(isset($recentNotifications) && count($recentNotifications) > 0)
                                @foreach($recentNotifications as $notif)
                                    <a href="{{ $notif->booking_id ? route('user.booking.detail', $notif->booking_id) : route('user', $currentGuest->id) }}"
                                       class="dropdown-item py-2 px-3 text-wrap {{ !$notif->is_read ? 'bg-light' : '' }}">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="small text-dark">{{ $notif->title }}</strong>
                                            @if(!$notif->is_read)
                                                <span class="badge bg-danger">Mới</span>
                                            @endif
                                        </div>
                                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($notif->message, 85) }}</div>
                                    </a>
                                @endforeach
                            @else
                                <div class="p-3 text-center text-muted small">Bạn chưa có thông báo mới nào.</div>
                            @endif
                            <a href="{{ route('user', $currentGuest->id) }}" class="dropdown-item text-center small fw-bold text-primary py-2">
                                Xem tất cả thông báo <i class="fa fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <div class="dropdown">
                        <a href="#" class="header-utility-link small dropdown-toggle {{ request()->routeIs('user*') ? 'active' : '' }}" data-bs-toggle="dropdown">
                            <i class="fa fa-user-circle text-primary me-1"></i>{{ \Illuminate\Support\Str::limit($currentGuest->name, 18) }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end rounded-0 m-0">
                            <a href="{{ route('user', $currentGuest->id) }}" class="dropdown-item">
                                Hồ sơ &amp; Thông báo
                                @if(($unreadNotifCount ?? 0) > 0)
                                    <span class="badge bg-danger ms-1">{{ $unreadNotifCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('user.booking', $currentGuest->id) }}" class="dropdown-item">Lịch sử đặt phòng</a>
                            <a href="{{ route('booking.lookup') }}" class="dropdown-item">Tra cứu mã đặt phòng</a>
                            <a href="{{ route('user.edit', $currentGuest->id) }}" class="dropdown-item">Cập nhật tài khoản</a>
                            <a href="{{ route('user.change.password') }}" class="dropdown-item">Đổi mật khẩu</a>
                            <a href="{{ route('user.logout') }}" class="dropdown-item text-danger"
                               onclick="event.preventDefault(); document.getElementById('frontend-logout-form').submit();">
                                Đăng xuất
                            </a>
                            <form id="frontend-logout-form" action="{{ route('user.logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                @else
                    <div class="dropdown">
                        <a href="#" class="header-utility-link small dropdown-toggle {{ request()->routeIs('user.login') || request()->routeIs('user.register') ? 'active' : '' }}" data-bs-toggle="dropdown">
                            <i class="fa fa-user text-primary me-1"></i>Tài khoản
                        </a>
                        <div class="dropdown-menu dropdown-menu-end rounded-0 m-0">
                            <a href="{{ route('user.login') }}" class="dropdown-item">Đăng nhập</a>
                            <a href="{{ route('user.register') }}" class="dropdown-item">Đăng ký thành viên</a>
                            <a href="{{ route('booking.lookup') }}" class="dropdown-item">Tra cứu đơn đặt phòng</a>
                            <a href="{{ route('admin.homepage') }}" class="dropdown-item">Cổng Quản trị Admin</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Tầng 2: Thanh điều hướng chính (Rộng rãi, căn theo lưới .container) --}}
    <div class="container">
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 py-lg-0 px-0">
            <a href="{{ route('homepage.index') }}" class="navbar-brand m-0 p-0 d-flex align-items-center">
                <span class="h2 m-0 text-primary text-uppercase fw-bold">Hotelier</span>
            </a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between align-items-center" id="navbarCollapse">
                <div class="navbar-nav mx-lg-auto py-0">
                    <a href="{{ route('homepage.index') }}" class="nav-item nav-link {{ request()->routeIs('homepage.index') ? 'active' : '' }}">Danh sách phòng</a>
                    <a href="{{ route('search.index') }}" class="nav-item nav-link {{ request()->routeIs('search.*') || request()->routeIs('room.*') || request()->routeIs('hotel.*') ? 'active' : '' }}">Khám phá phòng</a>
                    <a href="{{ route('homepage.index') }}#services-section" class="nav-item nav-link">Dịch vụ</a>
                    <a href="{{ route('homepage.index') }}#about-section" class="nav-item nav-link">Giới thiệu</a>
                    <a href="{{ route('booking.lookup') }}" class="nav-item nav-link d-lg-none {{ request()->routeIs('booking.lookup') ? 'active' : '' }}">Tra cứu đơn</a>
                    @if(empty($currentGuest))
                        <a href="{{ route('user.login') }}" class="nav-item nav-link d-lg-none">Đăng nhập</a>
                    @else
                        <a href="{{ route('user', $currentGuest->id) }}" class="nav-item nav-link d-lg-none">Tài khoản ({{ \Illuminate\Support\Str::limit($currentGuest->name, 16) }})</a>
                    @endif
                </div>
                <a href="{{ route('search.index') }}" class="btn btn-primary header-cta-btn d-none d-lg-inline-flex">Đặt phòng ngay<i class="fa fa-arrow-right ms-2"></i></a>
            </div>
        </nav>
    </div>
</header>
<!-- Header End -->

<!-- Hero Start (Direction: View with two cards in the corner) -->
<div class="container-fluid p-0 mb-5">
    <section class="editorial-hero" aria-label="Giới thiệu hệ thống khách sạn Hotelier Pacific">
        <video class="editorial-hero-media" autoplay muted loop playsinline preload="metadata"
               poster="{{ asset('hotelier/video/halong-bay-poster.jpg') }}" width="854" height="480" aria-hidden="true">
            <source src="{{ asset('hotelier/video/halong-bay.webm') }}" type="video/webm">
        </video>
        <div class="editorial-hero-content">
            <div class="container">
                <div class="row align-items-end g-4">
                    <div class="col-lg-7">
                        <h1 class="text-white mb-3 lines">
                            <span class="line"><span data-line style="--i:0">Đặt Phòng Khách Sạn</span></span>
                            <span class="line"><span data-line style="--i:1">&amp; Resort Pacific</span></span>
                        </h1>
                        <p class="text-white mb-4" style="max-width: 54ch;" data-load style="--d: 180ms">
                            Trải nghiệm không gian lưu trú sang trọng, kiểm tra phòng trống theo thời gian thực, xác nhận giữ phòng tức thì và tận hưởng đặc quyền ưu đãi tại 6 điểm đến hàng đầu Việt Nam.
                        </p>
                        <div class="d-flex flex-wrap gap-2" data-load style="--d: 260ms">
                            <a href="{{ route('search.index') }}" class="btn btn-primary py-3 px-4">Đặt Phòng Ngay<i class="fa fa-arrow-right ms-2"></i></a>
                            <a href="#featured-rooms" class="btn btn-light py-3 px-4">Xem Hạng Phòng</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <a href="{{ route('search.index', ['keyword' => 'Hạ Long']) }}" class="hero-corner-card" data-load style="--d: 300ms">
                                    <img src="{{ asset('hotelier/img/carousel-1.jpg') }}" alt="Không gian sảnh chính và phòng hướng vịnh tại Hạ Long">
                                    <div class="hero-corner-card-bar">
                                        <span class="small fw-bold text-white text-nowrap">Vịnh Hạ Long</span>
                                        <span class="small text-primary fw-bold tabular-nums text-nowrap">Từ 1.200.000đ</span>
                                    </div>
                                </a>
                            </div>
                            <div class="col-sm-6">
                                <a href="{{ route('search.index', ['keyword' => 'Phú Quốc']) }}" class="hero-corner-card" data-load style="--d: 360ms">
                                    <img src="{{ asset('hotelier/img/carousel-2.jpg') }}" alt="Khu nghỉ dưỡng và hồ bơi vô cực tại Phú Quốc">
                                    <div class="hero-corner-card-bar">
                                        <span class="small fw-bold text-white text-nowrap">Đảo Phú Quốc</span>
                                        <span class="small text-primary fw-bold tabular-nums text-nowrap">Từ 1.800.000đ</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- Hero End -->
