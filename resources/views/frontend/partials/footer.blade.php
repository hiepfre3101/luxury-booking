<!-- Newsletter Start -->
<div class="container newsletter mt-5 no-print" data-reveal>
    <div class="p-4 p-md-5 rounded" style="background-color: var(--surface);">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2 class="h4 mb-2">Đăng ký nhận ưu đãi đặc quyền từ Hotelier</h2>
                <p class="mb-0" style="color: var(--muted); max-width: 52ch;">
                    Nhập email để nhận ngay mã giảm giá <strong>WELCOME10 (Giảm 10%)</strong> hoặc gõ tên điểm đến để khám phá phòng trống.
                </p>
            </div>
            <div class="col-lg-6">
                <form id="hotelierNewsletterForm" action="{{ route('search.index') }}" method="GET" class="d-flex flex-wrap flex-sm-nowrap gap-2">
                    <input id="newsletterEmailOrKeyword" class="form-control py-2 px-3 flex-grow-1" type="text" name="keyword" placeholder="Nhập email nhận mã hoặc tên điểm đến...">
                    <button type="submit" class="btn btn-primary py-2 px-4 text-nowrap">Nhận Ưu Đãi</button>
                </form>
                <div id="newsletterRewardNotice" class="mt-3 p-3 rounded d-none bg-white">
                    <span class="small fw-bold d-block mb-1" style="color: #065f46;">
                        <i class="fa fa-gift me-1"></i>Chúc mừng! Đã kích hoạt ưu đãi thành viên mới:
                    </span>
                    <button type="button" class="btn btn-sm btn-primary py-1 px-3 mt-1" onclick="window.copyHotelierCoupon('WELCOME10', this)">
                        <i class="fa fa-copy me-1"></i>Sao chép mã WELCOME10 (-10%)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Newsletter End -->

<!-- Footer Start -->
<div class="container-fluid bg-dark text-light footer">
    <div class="container pb-5">
        <div class="row g-5">
            <div class="col-md-6 col-lg-4">
                <div class="bg-primary rounded p-4">
                    <a href="{{ route('homepage.index') }}">
                        <h3 class="text-uppercase mb-3 fw-bold">Hotelier</h3>
                    </a>
                    <p class="mb-0">
                        Hệ thống Đặt phòng Khách sạn &amp; Khu nghỉ dưỡng trực tuyến tại 6 điểm đến hàng đầu Việt Nam — cam kết giá tốt nhất, xác nhận giữ phòng tức thì và hỗ trợ khách hàng 24/7.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <h3 class="h5 text-start text-primary text-uppercase mb-4">Liên Hệ</h3>
                <p class="mb-2 text-white"><i class="fa fa-map-marker-alt me-3 text-primary"></i>Số 1 Đại Cồ Việt, Hai Bà Trưng, Hà Nội</p>
                <p class="mb-2 text-white tabular-nums"><i class="fa fa-phone-alt me-3 text-primary"></i>+84 1900 6868 — (024) 3869 4242</p>
                <p class="mb-2 text-white"><i class="fa fa-envelope me-3 text-primary"></i>booking@pacifichotel.vn</p>
                <div class="d-flex pt-2">
                    <a class="btn btn-social" href="{{ route('homepage.index') }}" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-social" href="{{ route('homepage.index') }}" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-social" href="{{ route('homepage.index') }}" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-social" href="{{ route('homepage.index') }}" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-5 col-md-12">
                <div class="row gy-5 g-4">
                    <div class="col-md-6">
                        <h3 class="h5 text-start text-primary text-uppercase mb-4">Hệ Thống</h3>
                        <a class="btn btn-link" href="{{ route('homepage.index') }}#about-section">Về Chúng Tôi</a>
                        <a class="btn btn-link" href="{{ route('search.index') }}">Tìm Kiếm Phòng Trống</a>
                        <a class="btn btn-link" href="{{ route('homepage.index') }}#coupons-section">Mã Giảm Giá &amp; Ưu Đãi</a>
                        <a class="btn btn-link" href="{{ route('user.login') }}">Tài Khoản Khách Hàng</a>
                        <a class="btn btn-link" href="{{ route('admin.homepage') }}">Cổng Quản Trị Admin</a>
                    </div>
                    <div class="col-md-6">
                        <h3 class="h5 text-start text-primary text-uppercase mb-4">Dịch Vụ</h3>
                        <a class="btn btn-link" href="{{ route('homepage.index') }}#services-section">Phòng Nghỉ &amp; Căn Hộ</a>
                        <a class="btn btn-link" href="{{ route('homepage.index') }}#services-section">Ẩm Thực &amp; Nhà Hàng</a>
                        <a class="btn btn-link" href="{{ route('homepage.index') }}#services-section">Spa &amp; Chăm Sóc Sức Khỏe</a>
                        <a class="btn btn-link" href="{{ route('homepage.index') }}#services-section">Thể Thao &amp; Giải Trí</a>
                        <a class="btn btn-link" href="{{ route('homepage.index') }}#services-section">Sự Kiện &amp; Hội Nghị</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0 text-white">
                    &copy; <a class="text-primary fw-bold" href="{{ route('homepage.index') }}">Hotelier Pacific</a>, Bản quyền {{ date('Y') }} Hệ thống Đặt phòng Khách sạn bằng Laravel.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-menu">
                        <a href="{{ route('homepage.index') }}">Danh sách phòng</a>
                        <a href="{{ route('search.index') }}">Tra cứu phòng</a>
                        <a href="{{ route('user.login') }}">Khách hàng</a>
                        <a href="{{ route('admin.homepage') }}">Quản trị</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->
