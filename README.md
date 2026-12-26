# ĐỒ ÁN CƠ SỞ NGÀNH CÔNG NGHỆ THÔNG TIN

## Tìm hiểu và ứng dụng JavaScript trong xây dựng ứng dụng quản lý chi tiêu cá nhân

### Thông tin thực hiện

- **Sinh viên:** Lê Thị Tuyết Trinh
- **Mã số sinh viên:** 110124260
- **Lớp:** DA24TTD
- **Trường:** Đại học Trà Vinh
- **Giảng viên hướng dẫn:** Nguyễn Hoàng Duy Thiện

## Giới thiệu đề tài

MoneyFlow là website hỗ trợ quản lý thu nhập và chi tiêu cá nhân. Hệ thống giúp người dùng ghi nhận các khoản thu, khoản chi, phân loại giao dịch, theo dõi số dư và xem báo cáo tài chính trực quan.

Website phù hợp với sinh viên, nhân viên văn phòng và những cá nhân có nhu cầu theo dõi tài chính hằng ngày. Mỗi tài khoản có dữ liệu riêng, người dùng có thể quản lý danh mục, tìm kiếm giao dịch và xuất dữ liệu khi cần.

## Chức năng chính

- Đăng ký, đăng nhập và đăng xuất tài khoản.
- Quản lý danh mục thu nhập và chi tiêu.
- Thêm, sửa, xóa các khoản thu nhập và chi tiêu.
- Hiển thị trang tổng quan gồm tổng thu, tổng chi, số dư và giao dịch gần đây.
- Tìm kiếm và lọc giao dịch theo danh mục.
- Xuất danh sách thu nhập và chi tiêu ra file CSV.
- Xem báo cáo theo tháng, năm và loại giao dịch.
- Hiển thị biểu đồ Doughnut, Line và Bar bằng Chart.js.
- Cập nhật thông tin cá nhân, ảnh đại diện và mật khẩu.
- Giao diện responsive trên máy tính và điện thoại.

## Công nghệ sử dụng

- **Backend:** PHP 8.2 trở lên, Laravel Framework 12.x, mô hình MVC.
- **Database:** MySQL 8.0.
- **Frontend:** Blade Template, Bootstrap 5, HTML, CSS và JavaScript.
- **Biểu đồ:** Chart.js.
- **Công cụ:** Visual Studio Code, Composer, NPM, Vite và XAMPP.
- **Môi trường chạy:** MySQL chạy bằng XAMPP; Laravel chạy bằng PHP Artisan Development Server.

## Cấu trúc dự án

```text
.
├── scr/                 # Mã nguồn website Laravel
├── setup/               # File cơ sở dữ liệu và hướng dẫn cài đặt
├── thesis/              # Tài liệu báo cáo, phụ lục và bài trình bày
├── progress-report/     # Báo cáo tiến độ thực hiện
├── poster-assets/       # Tài nguyên poster của đề tài
└── README.md            # Tài liệu giới thiệu và hướng dẫn chạy dự án
```

## Hướng dẫn cài đặt và chạy

### 1. Yêu cầu môi trường

- Windows.
- PHP 8.2 trở lên.
- MySQL 8.0 và phpMyAdmin, có thể sử dụng XAMPP.
- Composer.
- Node.js và NPM.

### 2. Tải mã nguồn

```bash
git clone https://github.com/lethituyettrinh/CSN-DA24TTD-LeThiTuyetTrinh-QuanLyChiTieu.git
cd CSN-DA24TTD-LeThiTuyetTrinh-QuanLyChiTieu
```

### 3. Cấu hình cơ sở dữ liệu

1. Mở XAMPP và khởi động MySQL.
2. Mở `http://localhost/phpmyadmin`.
3. Tạo database tên `quanlythuchi`.
4. Import file `setup/quanlythuchi_db.sql`.

### 4. Cài đặt thư viện Laravel

```bash
cd scr
composer install
npm install
npm run build
```

### 5. Tạo file môi trường

```bash
copy .env.example .env
php artisan key:generate
php artisan storage:link
```

Kiểm tra các thông tin database trong `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quanlythuchi
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Khởi động website

```bash
php artisan config:clear
php artisan serve
```

Mở trình duyệt và truy cập:

```text
http://127.0.0.1:8000
```

Nếu muốn xem trên điện thoại cùng mạng Wi-Fi, chạy:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Sau đó truy cập bằng địa chỉ IP LAN của máy tính, ví dụ `http://192.168.1.73:8000`.

## Ghi chú

File `.env`, thư viện `vendor`, `node_modules` và các file cache không được đưa lên GitHub. Khi cài trên máy mới, chỉ cần làm theo hướng dẫn ở trên để cài lại các thành phần cần thiết.
