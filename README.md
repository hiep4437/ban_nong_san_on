# Nông Sản Xanh — Website Bán Nông Sản Trực Tuyến (PHP + Oracle)

Website bán nông sản sạch xây dựng bằng PHP thuần kết nối trực tiếp đến cơ sở dữ liệu Oracle (`FREEPDB1`, user `blt_bannongsan`) thông qua `PDO_ODBC` (`Oracle in OraDB23Home1`).

## Cấu trúc thư mục
- `config/database.php`: Kết nối Oracle `FREEPDB1` qua PDO ODBC (`UTF-8`), lấy ID tự tăng từ `USER_TAB_IDENTITY_COLS`.
- `includes/seed.php`: Tự động khởi tạo dữ liệu mẫu vào các bảng khi CSDL còn trống.
- `includes/bootstrap.php`, `includes/cart_service.php`: Xác thực người dùng, CSRF, đồng bộ giỏ hàng (`GIO_HANG`, `CHI_TIET_GIO_HANG`) và tính tồn kho theo sản phẩm (`SAN_PHAM.TON_KHO`).
- `index.php`: Trang chủ cửa hàng, lọc danh mục (`DANH_MUC`), tìm kiếm, sắp xếp.
- `product.php`: Chi tiết sản phẩm, thông tin nhà cung cấp (`NHA_CUNG_CAP`) và đánh giá (`DANH_GIA`).
- `cart.php`, `cart_action.php`: Giỏ hàng (hỗ trợ AJAX).
- `checkout.php`: Thanh toán, chọn/lưu địa chỉ (`DIA_CHI`), trừ tồn kho trên `SAN_PHAM`, tạo `DON_HANG`, `CHI_TIET_DON_HANG`, `THANH_TOAN`, `VAN_CHUYEN`.
- `orders.php`: Theo dõi đơn hàng và hủy đơn (hoàn lại tồn kho sản phẩm).
- `admin.php`: Quản lý đơn hàng và sản phẩm.

## Cách chạy nhanh
1. Chạy file `start-server.bat` (mở PHP built-in server với `-d extension=pdo_odbc` tại `http://127.0.0.1:8000`).
2. Hoặc nếu chạy qua XAMPP Apache, hãy mở `D:\xampp\php\php.ini` và bỏ dấu `;` trước dòng `extension=pdo_odbc`, sau đó khởi động lại Apache.

### Sửa ORA-00001 khi tạo đơn hàng sau khi restore dữ liệu

Nếu gặp lỗi `unique constraint ... DON_HANG ... (ID)` khi checkout, hãy chạy migration
`database/migrations/2026-12-10-sync-identity-sequences.sql` bằng schema `NONGSAN`.
Migration này đồng bộ identity sequence với `MAX(DON_HANG.ID)`; không cần sửa câu
`INSERT` trong `checkout/index.php`.

## Tài khoản mẫu (tự động tạo trong bảng `NGUOI_DUNG`)
- Khách hàng: `khachhang@nongsanxanh.vn` / `Khach@123`
- Quản trị viên: `admin@nongsanxanh.vn` / `Admin@123`
- Nhà vườn Đà Lạt: `dalatfarm@nongsanxanh.vn` / `Farm@123`

## Backup & Restore Oracle Database (Data Pump `.dmp`)

Thư mục `oracle-data/` chứa file backup `RAUCU.DMP` được xuất bằng **Oracle Data Pump (`expdp`)**. File này chứa **đầy đủ (full)** cả cấu trúc schema (14 bảng, cột `IDENTITY`, khóa chính, khóa ngoại, index, ràng buộc) lẫn toàn bộ dữ liệu hiện có của user `RAUCU` trên tablespace `TBS_RAUCU`.

### 1. Chuẩn bị trên máy mới (nếu chưa có user / tablespace / directory)
Đăng nhập `sqlplus / as sysdba` và chạy:
```sql
ALTER SESSION SET CONTAINER = FREEPDB1;

CREATE TABLESPACE TBS_RAUCU
  DATAFILE 'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU01.DBF'
  SIZE 100M AUTOEXTEND ON NEXT 50M MAXSIZE UNLIMITED;

CREATE USER RAUCU IDENTIFIED BY "1234"
  DEFAULT TABLESPACE TBS_RAUCU
  TEMPORARY TABLESPACE TEMP
  QUOTA UNLIMITED ON TBS_RAUCU;

GRANT DB_DEVELOPER_ROLE TO RAUCU;
GRANT CREATE SESSION, CREATE TABLE, CREATE VIEW, CREATE SEQUENCE, CREATE PROCEDURE, CREATE TRIGGER TO RAUCU;

CREATE OR REPLACE DIRECTORY RAUCU_BACKUP_DIR AS 'D:\UTC\Oracle\ban_nong_san_on\oracle-data';
GRANT READ, WRITE ON DIRECTORY RAUCU_BACKUP_DIR TO RAUCU;
```

### 2. Restore vào chính user `RAUCU` (tablespace `TBS_RAUCU`)
Chạy trong PowerShell / Command Prompt:
```powershell
impdp raucu/1234@localhost:1521/FREEPDB1 DIRECTORY=RAUCU_BACKUP_DIR DUMPFILE=RAUCU.DMP SCHEMAS=RAUCU TABLE_EXISTS_ACTION=REPLACE LOGFILE=raucu_import.log
```
> **Lưu ý:** Nếu restore vào user `RAUCU` hoàn toàn trống (mới tạo), có thể bỏ `TABLE_EXISTS_ACTION=REPLACE`.

### 3. Restore sang user mới và tablespace mới khác
```powershell
impdp system/<mat_khau_system>@localhost:1521/FREEPDB1 DIRECTORY=RAUCU_BACKUP_DIR DUMPFILE=RAUCU.DMP REMAP_SCHEMA=RAUCU:USER_MOI REMAP_TABLESPACE=TBS_RAUCU:TABLESPACE_MOI LOGFILE=raucu_import.log
```

### 4. Tạo lại file backup mới (`expdp`)
```powershell
expdp raucu/1234@localhost:1521/FREEPDB1 SCHEMAS=RAUCU DIRECTORY=RAUCU_BACKUP_DIR DUMPFILE=RAUCU.DMP LOGFILE=raucu_export.log REUSE_DUMPFILES=YES
```
