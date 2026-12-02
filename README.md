# Nông Sản Xanh — Website Bán Nông Sản Trực Tuyến (PHP + Oracle)

Website bán nông sản sạch xây dựng bằng PHP thuần kết nối trực tiếp đến cơ sở dữ liệu Oracle (`FREEPDB1`, user `blt_bannongsan`) thông qua `PDO_ODBC` (`Oracle in OraDB23Home1`).

## Cấu trúc thư mục
- `config/database.php`: Kết nối Oracle `FREEPDB1` qua PDO ODBC (`UTF-8`), lấy ID tự tăng từ `USER_TAB_IDENTITY_COLS`.
- `includes/seed.php`: Tự động khởi tạo dữ liệu mẫu vào các bảng khi CSDL còn trống.
- `includes/bootstrap.php`, `includes/cart_service.php`: Xác thực người dùng, CSRF, đồng bộ giỏ hàng (`GIO_HANG`, `CHI_TIET_GIO_HANG`) và tính tồn kho theo lô (`LO_HANG`).
- `index.php`: Trang chủ cửa hàng, lọc danh mục (`DANH_MUC`), tìm kiếm, sắp xếp.
- `product.php`: Chi tiết sản phẩm, thông tin nhà cung cấp (`NHA_CUNG_CAP`), truy xuất lô thu hoạch (`LO_HANG`) và đánh giá (`DANH_GIA`).
- `cart.php`, `cart_action.php`: Giỏ hàng (hỗ trợ AJAX).
- `checkout.php`: Thanh toán, chọn/lưu địa chỉ (`DIA_CHI`), trừ tồn kho FEFO trên `LO_HANG`, tạo `DON_HANG`, `CHI_TIET_DON_HANG`, `THANH_TOAN`, `VAN_CHUYEN`.
- `orders.php`: Theo dõi đơn hàng và hủy đơn (hoàn lại tồn kho vào `LO_HANG`).
- `admin.php`: Quản lý đơn hàng, sản phẩm và nhập lô thu hoạch mới.

## Cách chạy nhanh
1. Chạy file `start-server.bat` (mở PHP built-in server với `-d extension=pdo_odbc` tại `http://127.0.0.1:8000`).
2. Hoặc nếu chạy qua XAMPP Apache, hãy mở `D:\xampp\php\php.ini` và bỏ dấu `;` trước dòng `extension=pdo_odbc`, sau đó khởi động lại Apache.

## Tài khoản mẫu (tự động tạo trong bảng `NGUOI_DUNG`)
- Khách hàng: `khachhang@nongsanxanh.vn` / `Khach@123`
- Quản trị viên: `admin@nongsanxanh.vn` / `Admin@123`
- Nhà vườn Đà Lạt: `dalatfarm@nongsanxanh.vn` / `Farm@123`
