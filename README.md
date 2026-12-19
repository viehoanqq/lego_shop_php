# LEGO World Store

Website bán đồ chơi LEGO viết bằng PHP thuần theo mô hình MVC, sử dụng MySQL/MariaDB.

## Chức năng

- Khách hàng: xem/tìm kiếm sản phẩm, lọc sản phẩm, yêu thích, giỏ hàng, đặt hàng, voucher, thanh toán COD/VietQR, theo dõi đơn, đánh giá và yêu cầu trả hàng/hoàn tiền.
- Quản trị: sản phẩm, danh mục, giá, nhà cung cấp, nhập hàng, tồn kho, đơn hàng, khách hàng, voucher, thanh toán, hoàn tiền, báo cáo và cài đặt cửa hàng.

## 1. Yêu cầu

- XAMPP có PHP 8.1 trở lên, Apache và MySQL/MariaDB.
- PHP extensions: `mysqli`, `fileinfo`, `mbstring`.
- Apache `mod_rewrite` được bật và thư mục ứng dụng cho phép `.htaccess` (`AllowOverride All`).
- Trình duyệt hiện đại.

Không cần Composer hoặc Node.js.

## 2. Cài đặt và chạy trên máy local

**Địa chỉ XAMPP chuẩn của dự án là `http://localhost/lego_shop_php/`.** Không dùng `http://lego.local/`, không cần sửa file `hosts` hoặc tạo VirtualHost. Apache chỉ cần chạy theo cấu hình mặc định của XAMPP.

### Bước 1: Đặt mã nguồn

Đặt mã nguồn trong `C:\xampp\htdocs\lego_shop_php`. Cách đơn giản nhất là clone trực tiếp vào `htdocs`:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/viehoanqq/lego_shop_php.git
```

Nếu mã nguồn đã nằm ở thư mục khác, hãy đặt thư mục dự án hoặc một junction trỏ tới dự án tại `C:\xampp\htdocs\lego_shop_php`. Không cần thay đổi cấu hình Apache.

### Bước 2: Bật Apache và MySQL

Mở XAMPP Control Panel và Start **Apache** cùng **MySQL**. Nếu Apache chưa bật `mod_rewrite`, mở `C:\xampp\apache\conf\httpd.conf` và bỏ dấu `#` ở dòng:

```apache
LoadModule rewrite_module modules/mod_rewrite.so
```

Đảm bảo cấu hình `<Directory ...>` cho thư mục `htdocs` có `AllowOverride All`, rồi restart Apache. Không cần sửa file `hosts` hoặc cấu hình VirtualHost.

### Bước 3: Tạo database và nạp dữ liệu

1. Khởi động **MySQL** trong XAMPP.
2. Mở `http://localhost/phpmyadmin`.
3. Tạo database tên `lego_shop`, collation `utf8mb4_general_ci`.
4. Chọn database vừa tạo → **Import** → chọn file `lego_shop.sql` ở thư mục gốc dự án → **Import**.

Chỉ cần một file **`lego_shop.sql`**: file này chứa schema hiện tại và dữ liệu seed (tài khoản mẫu, sản phẩm, voucher, cấu hình shop). Import file này vào database rỗng để cài mới. Script có lệnh tạo lại bảng; không import lên database đang có dữ liệu cần giữ.

### Bước 4: Cấu hình `.env`

Tại thư mục gốc dự án, tạo file `.env` từ file mẫu:

```powershell
Copy-Item .env.example .env
```

Mở `.env` và kiểm tra:

- XAMPP mặc định thường dùng `DB_HOST=localhost`, `DB_PORT=3306`, `DB_NAME=lego_shop`, `DB_USER=root`, `DB_PASS=`. Nếu MySQL có mật khẩu hoặc cổng khác, cập nhật cho đúng.
- `APP_ENV=local` và `APP_DEBUG=true` phù hợp khi phát triển local. Không bật debug trên server thật.
- `PAYMENT_WEBHOOK_KEY` có thể để trống khi chỉ chạy luồng giả lập thanh toán. Tạo key riêng nếu cần thử webhook.

Không đưa `.env` hoặc thông tin đăng nhập thật lên Git.

### Bước 5: Mở ứng dụng

- Trang khách hàng: <http://localhost/lego_shop_php/>
- Đăng nhập quản trị: <http://localhost/lego_shop_php/admin/login>
- phpMyAdmin: <http://localhost/phpmyadmin>

Thông tin đăng nhập quản trị mặc định sau khi import dữ liệu mẫu:

- Tên đăng nhập: `admin`
- Mật khẩu: `123456`

Đổi mật khẩu này trước khi triển khai thật. Khách hàng có thể tự đăng ký tại `/account/register`.

> Đường dẫn `http://localhost/` trỏ tới thư mục gốc `C:\xampp\htdocs`; dự án này nằm trong thư mục `lego_shop_php`, nên hãy mở `http://localhost/lego_shop_php/`.

## 3. Một số đường dẫn

| Chức năng | URL |
|---|---|
| Trang chủ | `/home` |
| Danh sách sản phẩm | `/product` |
| Chi tiết sản phẩm | `/product/detail/<id>` |
| Giỏ hàng / thanh toán | `/cart`, `/checkout` |
| Hồ sơ và đơn hàng | `/profile/index`, `/profile/orders` |
| Đăng nhập quản trị | `/admin/login` |
| Khu vực quản trị | `/admin/dashboard`, `/admin/product`, `/admin/order`, `/admin/setting` |
| Webhook VietQR | `/payment/webhook` |

Webhook nhận POST từ SePay/Casso. Trên máy local, ngân hàng không thể gọi trực tiếp vào máy; có thể bật chế độ giả lập ở **Admin → Cài đặt hệ thống** để thử luồng thanh toán. Muốn thử webhook thật cần đưa endpoint ra Internet qua HTTPS tunnel và dùng URL `/payment/webhook`.

## 4. Chạy kiểm thử

```powershell
C:\xampp\php\php.exe tests\run_tests.php
```

Tuỳ chọn `--keep` giữ lại database kiểm thử để xem dữ liệu:

```powershell
C:\xampp\php\php.exe tests\run_tests.php --keep
```

Test cần MySQL đang chạy và tạo lại database riêng `lego_shop_test` từ `lego_shop.sql`; **database cùng tên sẽ bị xóa và tạo lại**. Không dùng tên database thật cho biến `TEST_DB` trong test. Nhóm HTTP smoke test cần Apache và mặc định gọi `http://localhost/lego_shop_php`; nếu thư mục hoặc host khác, đặt `TEST_HTTP_BASE_URL` trước khi chạy.

## 5. Cấu trúc chính

```text
app/
  core/                 MVC, định tuyến, cấu hình môi trường và database
  controllers/          Xử lý request
  models/               Truy vấn và xử lý dữ liệu
  views/                Giao diện khách hàng, quản trị và components
database/migrations/    Lịch sử các thay đổi database
public/assets/          CSS, JavaScript, hình ảnh và thư viện giao diện
tests/run_tests.php     Bộ kiểm thử
index.php               Điểm vào ứng dụng
.htaccess               Rewrite URL và chặn truy cập file nhạy cảm
.env.example            Mẫu cấu hình local
lego_shop.sql           Schema và dữ liệu mẫu
```

## 6. Xử lý sự cố

| Hiện tượng | Cách kiểm tra |
|---|---|
| `/product` hoặc trang khác báo 404 | Kiểm tra URL có tiền tố `/lego_shop_php/`, `mod_rewrite` được bật và `AllowOverride All` được cấu hình; khởi động lại Apache. |
| Link hoặc CSS/ảnh bị trỏ sai | Đảm bảo ứng dụng truy cập qua thư mục dự án dưới `htdocs`, và `index.php` cùng `.htaccess` nằm ở thư mục đó. |
| Lỗi kết nối database | Khởi động MySQL; kiểm tra `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` trong `.env`; xác nhận đã import schema vào `lego_shop`. |
| Không mở được website | Kiểm tra Apache đang chạy và thư mục dự án nằm dưới `htdocs`. |
| Không hiện icon | Kiểm tra truy cập được `http://localhost/lego_shop_php/public/assets/vendor/fontawesome/css/all.min.css`, rồi tải lại trang bằng Ctrl+F5. |
| Webhook trả 401 | Kiểm tra API key cấu hình ở phía gửi webhook khớp `PAYMENT_WEBHOOK_KEY`. |

## 7. Triển khai server thật

- Phần này chỉ dành cho máy chủ triển khai; không cần làm theo để chạy local bằng XAMPP.
- Ứng dụng hỗ trợ cả document root và thư mục con; khi triển khai, giữ nguyên `.htaccess` và kiểm tra URL base sau proxy/reverse proxy.
- Dùng HTTPS, `APP_ENV=production`, `APP_DEBUG=false` và tài khoản database riêng; không dùng `root`.
- Tạo webhook key mới, cấu hình đúng key ở SePay/Casso và giữ bí mật file `.env`.
- Đổi mật khẩu admin, kiểm tra tài khoản nhận tiền và tắt chế độ giả lập thanh toán.
- Nginx không đọc `.htaccess`; cần cấu hình rewrite và PHP-FPM tương đương.

Các thông tin môi trường được cấu hình trong `.env`; cài đặt cửa hàng và chế độ giả lập thanh toán được quản lý trong trang quản trị.
