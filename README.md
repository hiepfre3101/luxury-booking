# HỆ THỐNG ĐẶT PHÒNG KHÁCH SẠN TRỰC TUYẾN BẰNG LARAVEL (LUXURY BOOKING)

> **Đề tài khóa luận tốt nghiệp:** Xây dựng hệ thống đặt phòng khách sạn bằng Laravel  
> **Nền tảng công nghệ:** PHP 7.4+ / Laravel 6.x, MySQL / MariaDB, Blade Template, Bootstrap 4 (Pacific Travel & SB Admin 2), Chart.js, jQuery  
> **Địa chỉ chạy thực tế:** `http://localhost:8080` (Khách hàng) | `http://localhost:8080/admin` (Quản trị viên)

---



---

## 2. Tài khoản Demo & Mã giảm giá

### 2.1. Tài khoản Quản trị viên (`http://localhost:8080/admin/login`)

| Vai trò | Họ và tên | Email đăng nhập | Mật khẩu | Vai trò (`role`) |
| :--- | :--- | :--- | :--- | :--- |
| **Super Admin** | Nguyễn Văn Hiệp | `admin@gmail.com` | `12345678` | `super_admin`: toàn quyền hệ thống |
| **Lễ tân / Nhân viên** | Nguyễn Thanh Hảo | `staff@gmail.com` | `12345678` | `staff`: quản lý đặt phòng, Check-in/out |
| **Quản lý (Manager)** | Nguyễn Bá Hiến | `quanly@gmail.com` | `12345678` | `manager`: quản lý doanh thu, báo cáo, phòng |

### 2.2. Tài khoản Khách hàng (`http://localhost:8080/login`)

| Họ và tên | Tên tài khoản | Email đăng nhập | Mật khẩu | Số điện thoại |
| :--- | :--- | :--- | :--- | :--- |
| **Phạm Hoàng Hiệp** | `phamhoanghiep` | `khachhang@gmail.com` | `12345678` | `0966888999` |
| **Nguyễn Thu Thủy** | `nguyenthuthuy` | `thuthuy@gmail.com` | `12345678` | `0944555777` |
| **Đặng Quốc Khánh** | `dangquockhanh` | `quockhanh@gmail.com` | `12345678` | `0933222111` |
| **Vũ Minh Anh** | `vuminhanh` | `minhanh@gmail.com` | `12345678` | `0909123456` |

### 2.3. Mã giảm giá (Coupon) dùng thử khi đặt phòng

| Mã ưu đãi | Tên chương trình | Loại giảm | Giá trị giảm | Đơn tối thiểu | Giảm tối đa |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `WELCOME10` | Ưu đãi chào mừng khách mới | Phần trăm (`percent`) | Giảm **10%** | `1.000.000đ` | `500.000đ` |
| `LUXURY20` | Ưu đãi kỳ nghỉ hạng sang | Phần trăm (`percent`) | Giảm **20%** | `2.000.000đ` | `1.000.000đ` |
| `SUMMER500` | Khuyến mãi mùa du lịch | Số tiền cố định (`fixed`) | Giảm **500.000đ** | `3.000.000đ` | `500.000đ` |
| `WEEKEND15` | Ưu đãi cuối tuần | Phần trăm (`percent`) | Giảm **15%** | `1.500.000đ` | `600.000đ` |

---

## 3. Danh sách toàn bộ 16 bảng CSDL & Đường dẫn Quản trị Admin

Tất cả các trang danh sách quản trị dưới đây đều sử dụng giao diện **SB Admin 2 (`tables.html`)**, hỗ trợ **Tìm kiếm + Thêm + Sửa + Xóa** và hiển thị **5 cột (bao gồm 1 cột chức năng)**:

| STT | Tên bảng MySQL | Chức năng quản trị | Đường dẫn trực tiếp |
| :---: | :--- | :--- | :--- |
| 1 | `booking` | Quản lý Đặt phòng (Xác nhận, Check-in, Check-out, Hủy) | `http://localhost:8080/admin/booking` |
| 2 | `room` | Quản lý Phòng khách sạn & Trạng thái phòng | `http://localhost:8080/admin/room/list` |
| 3 | `room_types` | Quản lý Loại phòng / Hạng phòng | `http://localhost:8080/admin/room-type` |
| 4 | `facility` | Quản lý Danh mục Tiện nghi | `http://localhost:8080/admin/facility` |
| 5 | `room_facilities` | Quản lý Gán Tiện nghi cho từng Phòng | `http://localhost:8080/admin/room/facility` |
| 6 | `hotels` | Quản lý Khách sạn & Khu nghỉ dưỡng | `http://localhost:8080/admin/hotel` |
| 7 | `categories` | Quản lý Danh mục loại hình lưu trú | `http://localhost:8080/admin/category` |
| 8 | `provinces` | Quản lý Tỉnh / Thành phố điểm đến | `http://localhost:8080/admin/province` |
| 9 | `countries` | Quản lý Quốc gia | `http://localhost:8080/admin/country` |
| 10 | `guests` | Quản lý Tài khoản Khách hàng & Lịch sử lưu trú | `http://localhost:8080/admin/guest` |
| 11 | `admins` | Quản lý Nhân sự & Phân quyền Quản trị viên | `http://localhost:8080/admin/staff` |
| 12 | `star_rating` | Quản lý & Kiểm duyệt Đánh giá sao | `http://localhost:8080/admin/star-rating` |
| 13 | `coupons` | Quản lý Mã giảm giá / Khuyến mãi | `http://localhost:8080/admin/coupon` |
| 14 | `payment` | Quản lý Phương thức thanh toán | `http://localhost:8080/admin/payment-method` |
| 15 | `booking_status_histories` | Nhật ký chuyển trạng thái đơn đặt phòng | `http://localhost:8080/admin/status-history` |
| 16 | `user_notifications` | Quản lý Thông báo gửi tới Khách hàng | `http://localhost:8080/admin/notification` |
| — | *Dashboard* | Thống kê tổng quan, Biểu đồ & Xuất báo cáo CSV/Excel | `http://localhost:8080/admin` |
| — | *Lịch trực quan* | Lịch đặt phòng trực quan theo Ngày / Tuần / Tháng | `http://localhost:8080/admin/room/detail` |

---

## 4. Hướng dẫn cài đặt và chạy dự án

### Bước 1: Yêu cầu môi trường
- **XAMPP / Laragon / WAMP** với **PHP >= 7.3 (khuyến nghị PHP 7.4)** và **MySQL 5.7+ / MariaDB 10.4+**.
- **Composer** để quản lý thư viện PHP.

### Bước 2: Cấu hình biến môi trường (`.env`)
Sao chép file `.env.example` thành `.env` (đã được cấu hình sẵn trong dự án):
```bash
cp .env.example .env
php artisan key:generate
```
Thông số kết nối MySQL mặc định trong `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_management_db
DB_USERNAME=root
DB_PASSWORD=
MAIL_DRIVER=log
```

### Bước 3: Khởi tạo Cơ sở dữ liệu và Nạp dữ liệu mẫu (Migration & Seeder)
Chạy lệnh dưới đây để tạo đầy đủ 16 bảng và nạp dữ liệu mẫu tiếng Việt (khách sạn, hạng phòng, phòng, tiện nghi, mã giảm giá, tài khoản Admin/Khách hàng, đơn đặt phòng và đánh giá mẫu):
```bash
C:\xampp\php\php.exe artisan migrate:fresh --seed
```

### Bước 4: Khởi chạy Web Server
```bash
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8080
```
Sau đó mở trình duyệt tại:
- **Trang chủ Khách hàng:** `http://localhost:8080`
- **Trang Tìm kiếm & Lọc phòng:** `http://localhost:8080/search`
- **Trang Quản trị Admin:** `http://localhost:8080/admin`

> **Lưu ý:** Mỗi lần sửa `.env` phải tắt (`Ctrl+C`) và chạy lại `artisan serve`, vì Laravel 6 không nhận thay đổi `.env` khi server đang chạy.

### Bước 4.1: Gửi email qua hàng đợi (Mailpit + Queue Worker)
Email (đặt phòng, đổi trạng thái đơn, quên mật khẩu) được đẩy vào hàng đợi `jobs` để request trả về ngay, không phải chờ máy chủ mail.
```bash
# 1. Mail server giả lập để xem email (giao diện: http://localhost:8025)
docker run -d --name mailpit -p 1025:1025 -p 8025:8025 axllent/mailpit:v1.21   # lần sau: docker start mailpit

# 2. Worker gửi email ở nền (để chạy trong một terminal riêng)
php artisan queue:work --tries=3
```
Cấu hình `.env` tương ứng: `QUEUE_CONNECTION=database`, `MAIL_DRIVER=smtp`, `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025`, `MAIL_ENCRYPTION=null`. Nếu muốn gửi đồng bộ, không cần worker, đặt `QUEUE_CONNECTION=sync`.

### Bước 5: Chạy bộ kiểm thử tự động (Unit Test & Feature Test)
Hệ thống đi kèm bộ kiểm thử tự động (7 phương thức kiểm thử đơn vị tại `tests/Unit/BookingServiceUnitTest.php` và 7 phương thức kiểm thử chức năng tại `tests/Feature/HotelBookingFeatureTest.php`) kiểm tra toàn diện cơ chế chống đặt phòng trùng lịch, tính tổng tiền/mã giảm giá, chuyển đổi trạng thái đơn, phân quyền bảo mật và toàn bộ 16 phân hệ Admin:
```bash
C:\xampp\php\php.exe vendor\bin\phpunit
```
Kết quả đạt chuẩn: **`OK (14 tests, 355 assertions)`**.

# LINUX
Start XAMPP 
```bash 
sudo /opt/lampp/lampp start

sudo /opt/lampp/lampp status

sudo /opt/lampp/lampp stop

sudo /opt/lampp/lampp restart
```
