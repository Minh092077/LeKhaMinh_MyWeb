# MyShop - Lab 06 (PHP & MySQL)

Website bán phụ kiện công nghệ, xây dựng theo mô hình MVC cơ bản (Model - DAO - Controller - View), dùng PDO.

## Chức năng
- Khu vực Admin dùng chung Layout (Header, Sidebar, Footer) với Output Buffering.
- Routing: `admin/index.php?page=<chức năng>&action=<thao tác>`.
- CRUD **Danh mục**, **Thương hiệu**, **Người dùng** (mật khẩu băm bằng `password_hash()`).
- Danh sách **Sản phẩm** (CRUD hoàn thiện ở Lab 07).

## Cài đặt
1. Chép project vào `htdocs` của XAMPP, bật Apache và MySQL.
2. Vào phpMyAdmin, **Import** file `database/myshop.sql` (tự tạo CSDL `myshop`).
3. Sửa thông tin kết nối (nếu cần) trong `config/DatabasePDO.php`.
4. Truy cập `http://localhost/<ten-thu-muc>/admin/`.

Tài khoản mẫu (mật khẩu `123456`): `admin`, `staff`, `customer`.

## Cấu trúc thư mục
```
admin/        Điểm tiếp nhận yêu cầu khu vực quản trị
config/       Kết nối CSDL, cấu hình và hàm dùng chung
controllers/  Controller (admin, client)
models/       Các lớp biểu diễn dữ liệu
dao/          Truy cập CSDL bằng PDO
views/        Giao diện (admin, client)
assets/       CSS, JS, hình ảnh tĩnh
uploads/      File tải lên
database/     File SQL khởi tạo CSDL
```
