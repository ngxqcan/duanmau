# TeaHouse – Website đặt đồ uống trực tuyến

Dự án mẫu – website bán trà sữa, cà phê, trà trái cây theo đúng đặc tả trong báo cáo:
PHP thuần theo mô hình **MVC**, cơ sở dữ liệu **MySQL**, giao diện **Bootstrap 5**, chạy trên **Laragon**.

- Khách hàng: xem thực đơn, tìm kiếm / lọc, tùy chỉnh ly (size, đường, đá, topping), giỏ hàng, mã giảm giá,
  đặt hàng (COD hoặc chuyển khoản mô phỏng), theo dõi / hủy đơn, đặt lại, đánh giá, tích điểm.
- Nhân viên: xem và xử lý đơn hàng (xác nhận → pha chế → giao → hoàn thành, hủy đơn có lý do).
- Quản trị viên: toàn bộ chức năng của nhân viên, cộng thêm quản lý đồ uống, danh mục, size & topping, voucher,
  người dùng (phân quyền, khóa tài khoản), đánh giá, thống kê doanh thu.

## 1. Yêu cầu

| Thành phần | Phiên bản đã kiểm thử |
|---|---|
| Laragon | 8.x (bản Full: Apache + PHP + MySQL + HeidiSQL) |
| PHP | 8.3 (tối thiểu 8.1), bật `pdo_mysql`, `mbstring`, `fileinfo` |
| MySQL | 8.4 |
| Trình duyệt | Chrome / Edge / Firefox bản mới |

Máy cần có **Internet** khi mở web vì Bootstrap, Bootstrap Icons và font *Be Vietnam Pro* được tải từ CDN.

## 2. Cài đặt và chạy bằng Laragon

1. **Đặt mã nguồn vào thư mục web của Laragon**: chép cả thư mục `teahouse` vào `C:\laragon\www\`
   (kết quả: `C:\laragon\www\teahouse\index.php`).
   Trên máy phát triển, thư mục này là một *junction* trỏ tới thư mục dự án, nên sửa code ở đâu cũng thấy ngay.
2. Mở **Laragon** → bấm **Start All** (Apache và MySQL chuyển sang màu xanh).
3. **Tạo cơ sở dữ liệu** `teahouse_db` bằng một trong hai cách:
   - Laragon → nút **Database** (mở HeidiSQL) → kết nối `root` (mật khẩu để trống) →
     *File → Run SQL file…* → chọn `database/teahouse_db.sql`.
   - Hoặc Laragon → **Terminal**, gõ:
     ```
     cd C:\laragon\www\teahouse
     mysql -u root < database\teahouse_db.sql
     ```
   File SQL tự tạo CSDL (utf8mb4), 10 bảng và dữ liệu mẫu. **Chạy lại file này sẽ xóa toàn bộ dữ liệu hiện có**
   và đưa về dữ liệu mẫu ban đầu.
4. Mở trình duyệt:
   - Trang khách hàng: <http://localhost/teahouse/>
   - Trang quản trị: <http://localhost/teahouse/admin/>

Thông tin kết nối CSDL nằm trong `config/config.php` (mặc định: `127.0.0.1:3306`, user `root`, không mật khẩu –
đúng cấu hình mặc định của Laragon). Khi đưa lên máy chủ thật, đổi `APP_DEBUG` thành `false`.

## 3. Tài khoản dùng thử (có sẵn trong dữ liệu mẫu)

| Vai trò | Email | Mật khẩu | Sau khi đăng nhập |
|---|---|---|---|
| Quản trị viên | `admin@teahouse.vn` | `Admin@123` | Vào Dashboard quản trị |
| Nhân viên | `nhanvien@teahouse.vn` | `Staff@123` | Vào trang Quản lý đơn hàng |
| Khách hàng | `khachhang@teahouse.vn` | `Khach@123` | Về trang chủ, mua hàng bình thường |

Các khách hàng mẫu khác (`mai.tran@example.com`, `nam.le@example.com`, …) dùng chung mật khẩu `Khach@123`.
Tài khoản `hoa.dinh@example.com` **đã bị khóa** – dùng để thử thông báo "tài khoản đã bị khóa" khi đăng nhập.

## 4. Mã giảm giá mẫu

| Mã | Ưu đãi | Đơn tối thiểu | Ghi chú |
|---|---|---|---|
| `TEAHOUSE20` | Giảm 20% | 50.000đ | Đang áp dụng |
| `GIAM10K` | Giảm 10.000đ | 60.000đ | Đang áp dụng |
| `GIAM15K` | Giảm 15.000đ | 100.000đ | Đang áp dụng |
| `MUAHE2026` | Giảm 15% | 40.000đ | **Đã hết hạn** (thử kịch bản 8) |
| `VIPKHOA` | Giảm 30% | 0đ | **Đã bị khóa** |
| `TET2027` | Giảm 20.000đ | 80.000đ | **Chưa đến ngày áp dụng** (05/01/2027) |

Phí giao hàng 15.000đ, **miễn phí** cho đơn từ 99.000đ. Mỗi 10.000đ của đơn hoàn thành = 1 điểm tích lũy.

## 5. Cấu trúc thư mục

```
teahouse/
├── index.php              # Front controller trang khách hàng (?r=route)
├── admin/index.php        # Front controller trang quản trị
├── config/config.php      # Cấu hình CSDL, phí giao hàng, điểm thưởng
├── app/
│   ├── bootstrap.php      # Khởi tạo: session, autoload, BASE_URL
│   ├── core/              # App (router), Controller, Model, Database (PDO), Cart, Upload, helpers
│   ├── models/            # User, Category, Product, Size, Topping, Voucher, Order, Review
│   ├── controllers/
│   │   ├── client/        # Home, Product, Auth, Cart, Checkout, Order, Account, Page
│   │   └── admin/         # Dashboard, Order, Product, Category, Option, Voucher, User, Review, Stats, Account
│   └── views/             # Giao diện (client/, admin/, errors/)
├── assets/                # CSS, JS, ảnh đồ uống / danh mục (JPG, nguồn Pexels)
├── uploads/               # Ảnh đồ uống / danh mục do quản trị viên tải lên
└── database/teahouse_db.sql
```

Thư mục `app/`, `config/`, `database/` bị chặn truy cập trực tiếp bằng `.htaccess`;
`uploads/` không cho chạy file PHP.

## 6. Kết quả kiểm thử theo kịch bản trong báo cáo

Đã chạy lại ngày 17/12/2026 (sau khi làm lại giao diện) trên Laragon (PHP 8.3, MySQL 8.4) bằng script tự động gửi request thật tới website
và đối chiếu dữ liệu trong CSDL, kết hợp thao tác trực tiếp trên trình duyệt.

| STT | Chức năng | Trường hợp kiểm thử | Kết quả mong đợi | Kết quả |
|---|---|---|---|---|
| 1 | Đăng ký | Nhập đầy đủ thông tin hợp lệ | Tạo tài khoản, chuyển sang trang đăng nhập | Đạt |
| 2 | Đăng ký | Email đã tồn tại | Thông báo "Email đã được sử dụng" | Đạt |
| 3 | Đăng nhập | Email và mật khẩu đúng | Chuyển hướng theo vai trò (khách / nhân viên / admin) | Đạt |
| 4 | Đăng nhập | Sai mật khẩu | Thông báo sai thông tin đăng nhập | Đạt |
| 5 | Tùy chỉnh đồ uống | Size L + 2 topping | Giá = giá gốc + phụ thu L + giá 2 topping (35.000 + 10.000 + 5.000 + 7.000 = 57.000đ) | Đạt |
| 6 | Giỏ hàng | Thêm 2 lần cùng tùy chọn | Cộng dồn số lượng trên cùng một dòng | Đạt |
| 7 | Giỏ hàng | Cùng đồ uống, khác mức đường | Tạo hai dòng riêng | Đạt |
| 8 | Voucher | Mã hết hạn (`MUAHE2026`) | Báo mã không hợp lệ, không trừ tiền | Đạt |
| 9 | Voucher | Đơn nhỏ hơn giá trị tối thiểu | Báo chưa đủ điều kiện áp dụng | Đạt |
| 10 | Đặt hàng | Bỏ trống số điện thoại | Báo lỗi tại trường số điện thoại, không tạo đơn | Đạt |
| 11 | Đặt hàng | Nhập đầy đủ, chọn COD | Đơn "Chờ xác nhận", giỏ hàng trống | Đạt |
| 12 | Hủy đơn | Hủy đơn đang pha chế | Không có nút hủy, hệ thống từ chối nếu cố gửi yêu cầu | Đạt |
| 13 | Quản lý đơn | Cập nhật đơn sang "Hoàn thành" | Trạng thái cập nhật, khách được cộng điểm | Đạt |
| 14 | Quản lý đồ uống | Thêm đồ uống thiếu tên | Báo "Vui lòng nhập tên đồ uống", không lưu | Đạt |
| 15 | Phân quyền | Khách hàng truy cập `/admin` | Về trang chủ, báo không có quyền | Đạt |

Ngoài 15 kịch bản trên còn kiểm tra thêm: chặn tải "ảnh" giả (file PHP đổi đuôi .png), xóa đồ uống đã có đơn thì
chuyển sang ngừng bán, voucher sai ngày, không xóa size / danh mục đang dùng, khóa tài khoản nhân viên,
nhân viên hủy đơn bắt buộc có lý do và hoàn lại lượt dùng voucher, chặn yêu cầu thiếu CSRF token,
nhân viên không vào được trang quản lý đồ uống.

## 7. Ghi chú

- Mật khẩu lưu bằng `password_hash` (bcrypt); truy vấn dùng PDO prepared statements; mọi form POST có CSRF token;
  dữ liệu hiển thị được escape bằng `htmlspecialchars`.
- Giá luôn được tính lại từ CSDL ở máy chủ (không tin giá gửi từ trình duyệt); voucher được khóa dòng
  (`SELECT … FOR UPDATE`) khi đặt hàng để không dùng quá số lượt.
- "Chuyển khoản / Ví điện tử" là **cổng thanh toán mô phỏng** phục vụ demo, không kết nối ngân hàng thật.
- Ảnh đồ uống, danh mục và ảnh ở trang chủ / giới thiệu / đăng nhập là ảnh chụp tải từ **Pexels** (giấy phép Pexels:
  dùng miễn phí, được phép chỉnh sửa, không bắt buộc ghi nguồn). Ảnh đã được cắt về 800×1000 (đồ uống) và 600×600 (danh mục).
  Link gốc và tên tác giả từng ảnh: `assets/images/CREDITS.md`.
- Giao diện dùng nền màu giấy (#FAF7F2), xanh trà (#1F4D3A) và caramel (#9A5B2C); chữ Be Vietnam Pro cho nội dung,
  Lora cho tiêu đề. Màu và kiểu chữ khai báo ở đầu `assets/css/style.css` (trang khách) và `assets/css/admin.css` (quản trị).
