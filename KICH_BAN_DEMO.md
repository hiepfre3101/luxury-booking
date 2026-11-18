# KỊCH BẢN DEMO — HỆ THỐNG ĐẶT PHÒNG KHÁCH SẠN (LUXURY BOOKING)

> Dùng cho buổi bảo vệ khóa luận. Tổng thời lượng gợi ý: **15–20 phút** demo + 5 phút dự phòng.
> Mỗi kịch bản có: **mục tiêu → các bước → kết quả mong đợi → điểm cần nhấn mạnh khi thuyết trình**.

---

## 0. Chuẩn bị trước buổi demo (làm trước 30 phút)

| Việc | Lệnh / thao tác |
| :--- | :--- |
| Bật MySQL | `sudo /opt/lampp/lampp start` |
| Nạp lại dữ liệu sạch | `php artisan migrate:fresh --seed` |
| Chạy web | `php artisan serve --host=127.0.0.1 --port=8080` |
| Mở sẵn 2 trình duyệt | **Chrome** = khách hàng (`localhost:8080`), **Chrome ẩn danh / Firefox** = quản trị (`localhost:8080/admin`) |
| Mở sẵn terminal | Để chạy lệnh tự động (ghi nhận vắng mặt, hủy đơn quá hạn) và `phpunit` |
| Bật mail server Mailpit | `docker start mailpit` (lần đầu: `docker run -d --name mailpit -p 1025:1025 -p 8025:8025 axllent/mailpit:v1.21`) |
| Chạy worker gửi mail | Terminal riêng: `php7.4 artisan queue:work --tries=3`. Email được gửi qua hàng đợi, **không có worker thì email nằm chờ trong bảng `jobs`** (`.env` cần `QUEUE_CONNECTION=database`) |
| Mở hộp thư Mailpit | Tab thứ 3: `http://localhost:8025`, để hội đồng xem email hệ thống gửi |

**Tài khoản dùng trong demo**

| Vai trò | Email | Mật khẩu |
| :--- | :--- | :--- |
| Khách hàng | `khachhang@gmail.com` | `12345678` |
| Khách hàng 2 | `thuthuy@gmail.com` | `12345678` |
| Super Admin | `admin@gmail.com` | `12345678` |
| Lễ tân / Nhân viên | `staff@gmail.com` | `12345678` |
| Quản lý | `quanly@gmail.com` | `12345678` |

**Mã giảm giá:** `WELCOME10` (−10%, đơn ≥ 1tr, tối đa 500k) · `LUXURY20` (−20%, đơn ≥ 2tr, tối đa 1tr) · `SUMMER500` (−500k, đơn ≥ 3tr).

> **Mẹo:** Ghi sẵn ra giấy các ngày sẽ dùng, tính theo ngày bảo vệ (gọi là **N**): N+3 → N+5 cho đơn chính, N−1 → N+1 cho đơn vắng mặt.

---

## Tổng quan các kịch bản

| # | Kịch bản | Vai trò | Thời lượng | Mức ưu tiên |
| :-: | :--- | :--- | :-: | :-: |
| 1 | Hành trình đặt phòng trọn vẹn: tìm → đặt → thanh toán → nhận/trả phòng → đánh giá | Khách + Lễ tân | 6' | ★★★ Bắt buộc |
| 2 | Chống đặt trùng lịch (Anti-Overbooking) | 2 khách | 2' | ★★★ Bắt buộc |
| 3 | Mã giảm giá & đặt nhiều phòng (đơn đoàn) | Khách | 2' | ★★ |
| 4 | Hủy phòng theo chính sách 24h & hoàn tiền | Khách + Admin | 2' | ★★ |
| 5 | Check-in muộn & tự động ghi nhận vắng mặt (Night Audit) | Khách + Lễ tân | 3' | ★★★ Điểm nhấn |
| 6 | Đổi phòng khi phòng gặp sự cố | Lễ tân | 1' | ★ |
| 7 | Khách vãng lai tra cứu đơn không cần đăng nhập | Khách | 1' | ★ |
| 8 | Dashboard, lịch phòng & xuất báo cáo | Quản lý | 2' | ★★ |
| 9 | Kiểm thử tự động | Kỹ thuật | 1' | ★★ |

Nếu bị giới hạn thời gian, chỉ chạy **1 → 2 → 5 → 8**.

---

## Kịch bản 1 — Hành trình đặt phòng trọn vẹn

**Mục tiêu:** Cho hội đồng thấy toàn bộ vòng đời một đơn đặt phòng, từ góc nhìn khách hàng lẫn lễ tân.

### Phần A — Khách hàng (trình duyệt 1)

1. Mở `http://localhost:8080`. Giới thiệu nhanh trang chủ: điểm đến, loại hình lưu trú, khách sạn nổi bật.
2. Ở ô tìm kiếm trang chủ chọn: điểm đến **Hà Nội**, ngày **N+3 → N+5**, **2 người lớn, 1 trẻ em** → *Tìm kiếm*.
3. Trên trang `/search`: lọc theo hạng sao / khoảng giá. Chỉ cho hội đồng thấy **số phòng còn trống theo đúng khoảng ngày đã chọn**.
4. Chọn **Pacific Grand Hotel Hà Nội** → vào chi tiết một phòng: ảnh, tiện nghi, đánh giá, **lịch phòng trống**.
5. Bấm *Đặt phòng*, đăng nhập `khachhang@gmail.com`. Thông tin cá nhân được điền sẵn.
6. Nhập mã `WELCOME10` → giá cập nhật ngay, hiển thị **tạm tính / giảm giá / tổng tiền** (gọi AJAX `booking/preview-pricing`).
7. Chọn thanh toán **trực tuyến (VNPay Sandbox)** → *Xác nhận*.
8. Trên trang sandbox bấm **Thanh toán thành công** → quay về trang kết quả, có **mã giao dịch**.
9. Vào *Tài khoản → Đơn đặt phòng*: đơn mới ở trạng thái **Chờ xác nhận**, thanh toán **Đã thanh toán**. Chỉ vào chuông **thông báo**.

### Phần B — Lễ tân (trình duyệt 2)

10. Đăng nhập `/admin/login` bằng `staff@gmail.com`.
11. Vào *Quản lý đặt phòng* → tìm đơn vừa tạo → *Xem chi tiết*.
12. Chuyển trạng thái **Chờ xác nhận → Đã xác nhận** (ghi chú: "Đã gọi xác nhận với khách").
13. Quay lại trình duyệt khách → F5: trạng thái đổi, có **thông báo mới**. Chuyển sang tab Mailpit (`localhost:8025`) → mở **email cập nhật trạng thái** gửi tới khách.
14. Lễ tân chuyển **Check-in** → mở *Quản lý phòng*: phòng chuyển sang **Đang có khách** (nếu đã hết quỹ phòng).
15. Chuyển **Check-out** → phòng về **Còn trống**.
16. Mở *Lịch sử trạng thái* (`/admin/status-history`): toàn bộ chuỗi chuyển trạng thái, ai làm, lúc nào.

### Phần C — Đánh giá

17. Khách vào đơn đã trả phòng → gửi đánh giá **5 sao** kèm bình luận.
18. Admin vào *Đánh giá sao* → **duyệt/ẩn** đánh giá; đánh giá đã duyệt hiện ở trang chi tiết khách sạn.

**Kết quả mong đợi:** Đơn đi đúng chuỗi `pending → confirmed → checked_in → checked_out`, mỗi bước đều có lịch sử, thông báo và email.

**Điểm nhấn khi thuyết trình:**
- Máy trạng thái chặt chẽ: chỉ cho phép các bước chuyển hợp lệ (ví dụ không thể từ *Đã trả phòng* quay về *Đã xác nhận*).
- Thanh toán sandbox có **kiểm tra chữ ký HMAC-SHA256**, chống sửa tham số số tiền trên URL.
- Không thể Check-in đơn có ngày nhận phòng cách hôm nay quá 7 ngày.

---

## Kịch bản 2 — Chống đặt trùng lịch (Anti-Overbooking)

**Mục tiêu:** Chứng minh hệ thống không bán quá số phòng thực có, kể cả khi hai khách đặt cùng lúc.

1. Admin vào *Quản lý phòng*, chọn một loại phòng có **số lượng = 1** (hoặc sửa tạm `quantity` về 1).
2. **Trình duyệt 1** (`khachhang`) và **trình duyệt 2** (đăng nhập khách `thuthuy@gmail.com`, *không phải* tab admin) cùng mở trang đặt phòng đó với cùng ngày **N+10 → N+12**.
3. Khách 1 bấm *Xác nhận* → thành công.
4. Khách 2 bấm *Xác nhận* → hệ thống **từ chối**, báo phòng đã hết trong khoảng ngày này.
5. Khách 2 đổi sang ngày **N+12 → N+14** (trả phòng ngày N+12 của khách 1 trùng ngày nhận của khách 2) → **đặt được**.

**Điểm nhấn:**
- Dùng `DB::transaction` + `lockForUpdate()` khóa bản ghi phòng → các yêu cầu đặt cùng phòng được xử lý tuần tự.
- Kiểm tra **công suất theo từng đêm** (per-night peak occupancy), không chỉ so khoảng ngày thô.
- Ngày trả phòng của đơn này = ngày nhận phòng của đơn kia **không bị coi là trùng**.
- Khi admin *xác nhận* hay *check-in*, hệ thống kiểm tra lại quỹ phòng một lần nữa.

---

## Kịch bản 3 — Mã giảm giá & đặt nhiều phòng

**Mục tiêu:** Thể hiện các quy tắc khuyến mãi và đặt phòng theo đoàn.

1. Chọn phòng giá ~800k/đêm, đặt 1 đêm, nhập `LUXURY20` → **báo lỗi** vì đơn chưa đạt tối thiểu 2.000.000đ.
2. Tăng lên 3 đêm → áp dụng thành công, **giảm tối đa 1.000.000đ** dù 20% có thể lớn hơn.
3. Nhập mã không tồn tại `ABC123` → "Mã giảm giá không tồn tại".
4. **Đặt nhiều phòng trong một đơn:** chọn 2 loại phòng khác nhau cùng khách sạn, nhập `SUMMER500` → mã được tính trên **tổng giá trị cả đoàn** rồi phân bổ theo tỷ lệ cho từng phòng.
5. Trong *Đơn đặt phòng*, đơn đoàn có mã giao dịch dạng `GRP-…`, xem chi tiết thấy các phòng cùng nhóm.

**Điểm nhấn:** Nếu khách hủy bớt một phòng trong đơn đoàn khiến phần còn lại **không còn đủ điều kiện mã**, hệ thống tự **thu hồi chiết khấu**, không cho lợi dụng (có thể demo nhanh ở kịch bản 4).

---

## Kịch bản 4 — Hủy phòng theo chính sách & hoàn tiền

**Mục tiêu:** Thể hiện chính sách hủy miễn phí trước 24h và đối soát thanh toán.

1. Khách vào đơn ngày **N+3** (đơn của kịch bản 1, hoặc tạo mới) → nút **Hủy đơn** hiển thị, kèm hạn hủy miễn phí (*14:00 ngày nhận phòng − 24 giờ*).
2. Bấm hủy, nhập lý do → trạng thái **Đã hủy**. Vì đơn đã thanh toán, trạng thái thanh toán tự chuyển sang **Đã hoàn tiền**. Lượt dùng mã giảm giá được trả lại.
3. **Trường hợp bị chặn:** Admin tạo một đơn cho khách với ngày nhận phòng **= ngày mai (N+1)** → đăng nhập khách, thử hủy → **không cho hủy online**, hiển thị hướng dẫn gọi hotline.
4. Admin vẫn hủy được đơn đó từ trang quản trị (lễ tân xử lý theo ngoại lệ).

**Điểm nhấn:** Chính sách nằm trong lớp nghiệp vụ (`BookingService`), không chỉ ẩn nút trên giao diện → gọi thẳng API cũng bị chặn.

---

## Kịch bản 5 — Check-in muộn & tự động ghi nhận vắng mặt ⭐

**Mục tiêu:** Tính năng nghiệp vụ khách sạn thực tế nhất của đề tài.

### Phần A — Khách xin check-in muộn

1. Khách có đơn **Đã xác nhận** ngày **N+3 → N+6** (3 đêm).
2. Trong chi tiết đơn → *Yêu cầu đặc biệt* → tích **Check-in muộn**, chọn ngày dự kiến đến **N+4**, ghi chú "Chuyến bay bị hoãn".
3. Đơn hiển thị nhãn **Đang chờ xác nhận check-in muộn**.
4. Lễ tân mở đơn → khung *Check-in muộn* → **Xác nhận**. Hệ thống ghi rõ: *giữ phòng 1 đêm, X VNĐ, đã nằm trong tổng tiền*.
5. Khách nhận **thông báo** đã được xác nhận giữ phòng đến ngày N+4.

> Cũng demo được **Từ chối** (kèm lý do) → khách nhận thông báo phải đến đúng ngày.

### Phần B — Ghi nhận vắng mặt (Night Audit)

Trạng thái *Vắng mặt* (thuật ngữ ngành khách sạn: *no-show*) chỉ ghi nhận được **sau khi qua hết ngày khách phải có mặt**, nên cần **2 đơn**, tạo sẵn trước buổi demo:

| Đơn | Tạo ở *Admin → Tạo đơn đặt phòng* | Dùng để |
| :-- | :-- | :-- |
| **A** | Ngày nhận **N (hôm nay)** → N+2, trạng thái ban đầu **Đã xác nhận** | Cho thấy **chưa được phép** ghi nhận vắng mặt |
| **B** | Ngày nhận **N−1 (hôm qua)** → N+1, trạng thái ban đầu **Đã xác nhận**, thanh toán **tiền mặt khi nhận phòng** | Ghi nhận vắng mặt |

> Ô *Ngày nhận phòng* mặc định là ngày mai: phải **đổi tay** sang hôm nay (đơn A) hoặc hôm qua (đơn B). Admin được nhập ngày quá khứ.

6. Mở chi tiết **đơn A** → ô *Chuyển sang trạng thái tiếp theo*: lựa chọn **Vắng mặt bị khóa (mờ)**, ghi *"ghi nhận được từ 00:00 ngày N+1"*, kèm dòng nhắc *"Khách vẫn có thể đến nhận phòng đến hết ngày N. Hệ thống tự ghi nhận vắng mặt lúc 00:30 ngày N+1 nếu khách không đến."*
7. Mở chi tiết **đơn B** → lựa chọn **Vắng mặt đã mở**. Trong *Quản lý đặt phòng*, đơn B cũng có nút tắt 👤 *Báo khách vắng mặt*. **Không bấm**: để job tự động xử lý ở bước 8.
8. Chạy job kiểm toán đêm (Night Audit) ở terminal:
   ```bash
   php7.4 artisan bookings:mark-no-show
   ```
   Kết quả: đơn B được ghi nhận vắng mặt; đơn A **không bị đụng tới** vì còn trong ngày.
9. F5 chi tiết đơn B → **Vắng mặt**. Ghi chú admin hiển thị **phí vắng mặt = 1 đêm** và hướng dẫn đối soát *"Khách chưa thanh toán: cần thu phí vắng mặt … qua tiền cọc hoặc thẻ bảo lãnh"*. Quỹ phòng được giải phóng.
10. Mở Dashboard (tài khoản Quản lý) → **phí vắng mặt được cộng vào doanh thu**.

> Muốn demo thao tác tay thay cho job: ở bước 7 chọn *Vắng mặt* trong ô trạng thái của đơn B rồi bấm Lưu; kết quả giống bước 9.

**Điểm nhấn:**
- Job chạy tự động **00:30 hằng đêm** (`app/Console/Kernel.php`), mô phỏng nghiệp vụ *Night Audit* của khách sạn thật.
- Đơn có yêu cầu check-in muộn **đang chờ duyệt** sẽ được bỏ qua để lễ tân xử lý tay, tránh ghi nhận vắng mặt nhầm.
- Nếu khách đã trả trước, hệ thống tính sẵn **số tiền phải hoàn = tổng tiền − phí vắng mặt**.
- Job thứ hai `bookings:cleanup-expired` (5 phút/lần) **tự hủy đơn online quá 30 phút chưa thanh toán**, trả lại phòng đang bị giữ chỗ ảo.

---

## Kịch bản 6 — Đổi phòng khi phòng gặp sự cố

1. Lễ tân mở một đơn **Đang nhận phòng** → *Đổi phòng*.
2. Chọn phòng khác, lý do "Điều hòa hỏng" → thành công; ghi chú và lịch sử ghi `Đổi phòng: từ "…" sang "…"`.
3. Thử đổi sang phòng **đã kín lịch** → bị chặn: "không đủ quỹ phòng trống".

**Điểm nhấn:** Đổi phòng vẫn đi qua cùng hàm kiểm tra quỹ phòng → không phá vỡ cơ chế chống trùng lịch.

---

## Kịch bản 7 — Khách vãng lai tra cứu đơn

1. Đăng xuất. Đặt phòng **không đăng nhập** (nhập họ tên, email, SĐT), chọn **tiền mặt khi nhận phòng**. Ghi lại **mã đơn**.
2. Vào `/booking/lookup`, chỉ nhập mã đơn → hệ thống **yêu cầu thêm email hoặc SĐT** để xác thực.
3. Nhập mã + email → xem được đơn, có thể **hủy** nếu còn trong hạn.
4. Nhập mã đúng + email sai → báo không tìm thấy (không lộ thông tin đơn của người khác).

---

## Kịch bản 8 — Dashboard, lịch phòng & báo cáo (vai trò Quản lý)

1. Đăng nhập `quanly@gmail.com` → Dashboard: tổng doanh thu, số đơn, tỷ lệ lấp đầy, phòng trống / đang có khách / bảo trì, **biểu đồ Chart.js**.
2. Đổi bộ lọc **theo ngày / tháng / năm** → số liệu và biểu đồ thay đổi theo.
3. Bấm **Xuất báo cáo** → tải file CSV/Excel, mở ra trình bày.
4. Vào *Lịch đặt phòng trực quan* (`/admin/room/detail`) → chọn khách sạn, xem theo **ngày / tuần / tháng**; các đơn vừa tạo ở kịch bản 1, 2 xuất hiện trên lịch.
5. (Tùy chọn) *Quản lý phòng* → **Import Excel** danh sách phòng / **Export**.
6. **Phân quyền:** đăng xuất, đăng nhập `staff@gmail.com` → Dashboard **không còn thẻ doanh thu, ADR/RevPAR, biểu đồ doanh thu, nút xuất báo cáo**; thay bằng số lượt nhận/trả phòng hôm nay. Menu không có *Quản Lý Quản Trị Viên*, danh sách đơn không có nút Xóa. Gõ thẳng `localhost:8080/admin/reports/export?type=revenue` → bị chặn kèm thông báo "chỉ dành cho Quản lý".
7. (Tùy chọn) Đặt một phòng sang **Bảo trì** → ra trang khách tìm lại → phòng đó **không đặt được**.

---

## Kịch bản 9 — Kiểm thử tự động

```bash
php vendor/bin/phpunit
```

Kết quả mong đợi: `OK (14 tests, 355 assertions)`.

**Nói gì:** 7 test đơn vị (`tests/Unit/BookingServiceUnitTest.php`) cho chống trùng lịch, tính tiền, mã giảm giá, chuyển trạng thái; 7 test chức năng (`tests/Feature/HotelBookingFeatureTest.php`) cho phân quyền và 16 phân hệ quản trị.

---

## Phương án dự phòng

| Sự cố | Cách xử lý |
| :--- | :--- |
| Dữ liệu bị rối sau khi tập dượt | `php artisan migrate:fresh --seed` (mất ~10 giây) |
| Quên mật khẩu / bị khóa tài khoản | Dùng tài khoản khác trong bảng ở mục 0 |
| Mailpit không nhận email | `docker start mailpit`; kiểm tra `.env` có `MAIL_DRIVER=smtp`, `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025`, chạy `php7.4 artisan config:clear` rồi **khởi động lại `artisan serve`** (Laravel 6 không nhận thay đổi `.env` khi server đang chạy). Đặt phòng vẫn chạy bình thường khi mail lỗi, vì lỗi gửi mail được bỏ qua |
| Trang sandbox thanh toán lỗi | Chuyển sang phương thức **tiền mặt khi nhận phòng**, kịch bản vẫn chạy tiếp |
| Không có Internet (ảnh / CDN) | Ảnh khách sạn đã lưu ở `public/Frontend/images`; chỉ có thể thiếu font |
| Hết giờ | Bỏ kịch bản 6, 7; nói miệng phần điểm nhấn |
| Lỗi ngoài ý muốn | Có sẵn **video quay màn hình** của kịch bản 1 và 5 |

---

## Câu hỏi hội đồng có thể hỏi (chuẩn bị trước)

1. **Hai người đặt cùng lúc phòng cuối cùng thì sao?** → Transaction + `lockForUpdate`, demo ở kịch bản 2.
2. **Tại sao không ghi nhận vắng mặt ngay trong ngày nhận phòng?** → Khách vẫn có quyền đến đến hết ngày; chốt qua nửa đêm (Night Audit).
3. **Hủy đơn đoàn một phần, có lợi dụng được mã giảm giá không?** → Không, hệ thống tính lại hoặc thu hồi chiết khấu.
4. **Thanh toán có an toàn không?** → Kiểm tra chữ ký `vnp_SecureHash` và chữ ký sandbox HMAC; trạng thái thanh toán chỉ đổi phía server.
5. **Phân quyền?** → Tách guard `auth` (khách) và `auth:admin` (quản trị). Tài khoản quản trị có 3 vai trò `staff` / `manager` / `super_admin`, kiểm tra bằng middleware `role:` ngay tại route (gõ URL trực tiếp cũng bị chặn, không chỉ ẩn nút). Staff chỉ làm nghiệp vụ lễ tân; doanh thu, báo cáo, xóa dữ liệu, sửa danh mục cần Manager; quản lý tài khoản quản trị chỉ Super Admin.
6. **Upload ảnh có an toàn không?** → Mọi form upload đều kiểm tra là ảnh thật (`image|mimes|max:5MB`). Đuôi file lấy theo nội dung file chứ không theo tên người dùng gửi (`app/Support/ImageUpload.php`), nên file `shell.php` hay file PHP đổi tên thành `.jpg` đều bị từ chối, không thể chạy mã trên server. Tên file có chuỗi ngẫu nhiên để không ghi đè nhau.
7. **Gửi email có làm chậm thao tác không?** → Không. Email được đẩy vào hàng đợi (`ShouldQueue`, bảng `jobs`), request trả về sau khoảng 10 ms; worker `queue:work` gửi ở nền và tự thử lại 3 lần nếu máy chủ mail lỗi. Trước khi dùng hàng đợi, mỗi email làm request chậm khoảng 5 giây, và tới 30 giây nếu máy chủ mail không phản hồi.
8. **Mở rộng sau này?** → Tích hợp VNPay thật, thông báo realtime, đa ngôn ngữ, ứng dụng di động gọi API.
