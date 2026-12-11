**TRƯỜNG ĐẠI HỌC GIAO THÔNG VẬN TẢI**
**KHOA CÔNG NGHỆ THÔNG TIN**

--------- ❖ ---------

# BÁO CÁO BÀI TẬP LỚN
## MÔN HỌC: HỆ QUẢN TRỊ CƠ SỞ DỮ LIỆU ORACLE (CÔNG NGHỆ ORACLE)

**ĐỀ TÀI:**
**XÂY DỰNG CƠ SỞ DỮ LIỆU HỆ THỐNG WEBSITE BÁN HÀNG NÔNG SẢN ONLINE**

- **Giảng viên hướng dẫn:** *(Điền họ tên giảng viên)*
- **Nhóm thực hiện:** *(Điền tên nhóm)*
- **Lớp:** *(Điền tên lớp)*

| STT | Họ và tên sinh viên | Mã sinh viên | Lớp |
|---:|---|---|---|
| 1 | Đàm Minh Giang | 5260054 | *(Lớp)* |
| 2 | Trần Đức Hiệp | 5260056 | *(Lớp)* |
| 3 | Đỗ Minh Thành | 5232140 | *(Lớp)* |
| 4 | Nguyễn Quốc Khánh | 5260088 | *(Lớp)* |

*Hà Nội, tháng 12 năm 2026*

---

## NHẬN XÉT CỦA GIẢNG VIÊN

....................................................................................................................................................................
....................................................................................................................................................................
....................................................................................................................................................................
....................................................................................................................................................................
....................................................................................................................................................................
....................................................................................................................................................................
....................................................................................................................................................................

*Hà Nội, ngày ..... tháng ..... năm 2026*
**Giảng viên hướng dẫn**

*(Ký và ghi rõ họ tên)*

---

## BẢNG PHÂN CÔNG CÔNG VIỆC

| STT | Họ và tên | Mã sinh viên | Nội dung công việc đảm nhận | Mức độ hoàn thành |
|---:|---|---|---|---|
| 1 | Đàm Minh Giang | 5260054 | Nhóm trưởng; phân tích nghiệp vụ, thiết kế ERD, xây dựng CSDL Oracle (Tablespace, User, bảng, ràng buộc, dữ liệu mẫu) và phát triển website PHP (`PDO_ODBC`) | 100% |
| 2 | Trần Đức Hiệp | 5260056 | Thiết kế 12 truy vấn SQL, thực hành quản trị Oracle (Instance, Tablespace/Datafile, User/Role, Data Pump), kiểm thử và hoàn thiện báo cáo | 100% |
| 3 | Đỗ Minh Thành | 5232140 | Hỗ trợ mô tả thực thể – mối quan hệ, rà soát dữ liệu mẫu và kiểm thử truy vấn | 100% |
| 4 | Nguyễn Quốc Khánh | 5260088 | Hỗ trợ rà soát giao diện web, chụp ảnh minh họa và định dạng báo cáo | 100% |

---

## MỤC LỤC

- [LỜI MỞ ĐẦU](#lời-mở-đầu)
- [CHƯƠNG 1. TỔNG QUAN VÀ THIẾT KẾ CƠ SỞ DỮ LIỆU](#chương-1-tổng-quan-và-thiết-kế-cơ-sở-dữ-liệu)
  - [1.1 Giới thiệu đề tài](#11-giới-thiệu-đề-tài)
    - [1.1.1 Lý do chọn đề tài](#111-lý-do-chọn-đề-tài)
    - [1.1.2 Mục tiêu và phạm vi đề tài](#112-mục-tiêu-và-phạm-vi-đề-tài)
    - [1.1.3 Phương pháp nghiên cứu](#113-phương-pháp-nghiên-cứu)
  - [1.2 Phân tích yêu cầu và mô tả các thực thể](#12-phân-tích-yêu-cầu-và-mô-tả-các-thực-thể)
  - [1.3 Thiết kế mô hình quan hệ (ERD)](#13-thiết-kế-mô-hình-quan-hệ-erd)
    - [1.3.1 Sơ đồ thực thể liên kết (Code PlantUML)](#131-sơ-đồ-thực-thể-liên-kết-code-plantuml)
    - [1.3.2 Mô tả mối quan hệ giữa các thực thể](#132-mô-tả-mối-quan-hệ-giữa-các-thực-thể)
- [CHƯƠNG 2. XÂY DỰNG CƠ SỞ DỮ LIỆU CHO HỆ THỐNG](#chương-2-xây-dựng-cơ-sở-dữ-liệu-cho-hệ-thống)
  - [2.1 Khởi tạo Tablespace mới và User mới](#21-khởi-tạo-tablespace-mới-và-user-mới)
  - [2.2 Kịch bản tạo bảng, khóa chính, liên kết và ràng buộc](#22-kịch-bản-tạo-bảng-khóa-chính-liên-kết-và-ràng-buộc)
  - [2.3 Nhập dữ liệu mẫu và kiểm tra toàn vẹn](#23-nhập-dữ-liệu-mẫu-và-kiểm-tra-toàn-vẹn)
- [CHƯƠNG 3. TRUY VẤN DỮ LIỆU SQL](#chương-3-truy-vấn-dữ-liệu-sql)
  - [3.1 Các truy vấn cơ bản](#31-các-truy-vấn-cơ-bản)
  - [3.2 Truy vấn liên kết nhiều bảng](#32-truy-vấn-liên-kết-nhiều-bảng)
  - [3.3 Truy vấn sử dụng hàm thống kê và gom nhóm](#33-truy-vấn-sử-dụng-hàm-thống-kê-và-gom-nhóm)
  - [3.4 Truy vấn lồng nhau](#34-truy-vấn-lồng-nhau)
  - [3.5 Truy vấn nâng cao (CTE, Window Function và FEFO)](#35-truy-vấn-nâng-cao-cte-window-function-và-fefo)
- [CHƯƠNG 4. QUẢN TRỊ CƠ SỞ DỮ LIỆU ORACLE](#chương-4-quản-trị-cơ-sở-dữ-liệu-oracle)
  - [4.1 Quản lý Instance](#41-quản-lý-instance)
    - [4.1.1 Các chế độ khởi động (Start) và tắt (Shutdown) Database](#411-các-chế-độ-khởi-động-start-và-tắt-shutdown-database)
    - [4.1.2 Chế độ Read Only](#412-chế-độ-read-only)
    - [4.1.3 Chế độ Restricted Session](#413-chế-độ-restricted-session)
  - [4.2 Quản lý Tablespace và Datafile](#42-quản-lý-tablespace-và-datafile)
    - [4.2.1 Tạo mới, thêm Datafile và thay đổi kích thước](#421-tạo-mới-thêm-datafile-và-thay-đổi-kích-thước)
    - [4.2.2 Bật/tắt tự động mở rộng (Autoextend) cho Datafile](#422-bậttắt-tự-động-mở-rộng-autoextend-cho-datafile)
    - [4.2.3 Di chuyển vị trí Datafile và Xóa Tablespace](#423-di-chuyển-vị-trí-datafile-và-xóa-tablespace)
    - [4.2.4 Truy vấn thông tin Tablespace, Datafile và cấu trúc lưu trữ](#424-truy-vấn-thông-tin-tablespace-datafile-và-cấu-trúc-lưu-trữ)
    - [4.2.5 Khôi phục Datafile bị mất](#425-khôi-phục-datafile-bị-mất)
  - [4.3 Quản trị người dùng, phân quyền và chức danh (Role)](#43-quản-trị-người-dùng-phân-quyền-và-chức-danh-role)
    - [4.3.1 Quản lý người dùng (User)](#431-quản-lý-người-dùng-user)
    - [4.3.2 Phân quyền hệ thống và quyền đối tượng (Grant / Revoke)](#432-phân-quyền-hệ-thống-và-quyền-đối-tượng-grant--revoke)
    - [4.3.3 Tạo Role và phân quyền theo chức danh](#433-tạo-role-và-phân-quyền-theo-chức-danh)
  - [4.4 Minh họa Export / Import một Schema (Oracle Data Pump)](#44-minh-họa-export--import-một-schema-oracle-data-pump)
- [CHƯƠNG 5. XÂY DỰNG ỨNG DỤNG WEB MINH HỌA KẾT NỐI ORACLE](#chương-5-xây-dựng-ứng-dụng-web-minh-họa-kết-nối-oracle)
  - [5.1 Môi trường phát triển và kiến trúc hệ thống](#51-môi-trường-phát-triển-và-kiến-trúc-hệ-thống)
  - [5.2 Cơ chế kết nối và giao dịch Oracle qua PDO_ODBC](#52-cơ-chế-kết-nối-và-giao-dịch-oracle-qua-pdo_odbc)
  - [5.3 Chi tiết triển khai các chức năng chính](#53-chi-tiết-triển-khai-các-chức-năng-chính)
- [KẾT LUẬN VÀ KIẾN NGHỊ](#kết-luận-và-kiến-nghị)
- [LỜI CẢM ƠN](#lời-cảm-ơn)
- [TÀI LIỆU THAM KHẢO](#tài-liệu-tham-khảo)

---

## LỜI MỞ ĐẦU

Ngày nay, công nghệ thông tin phát triển mạnh mẽ và thâm nhập sâu rộng vào mọi lĩnh vực của đời sống kinh tế – xã hội. Trong lĩnh vực nông nghiệp và bán lẻ thực phẩm sạch, nhu cầu mua sắm trực tuyến ngày càng tăng cao, đòi hỏi các cửa hàng, hợp tác xã và trang trại phải chuyển đổi từ phương thức ghi chép thủ công, rời rạc sang hệ thống quản lý tập trung, minh bạch và chính xác. Một website bán hàng nông sản online hiện đại không chỉ cần hiển thị sản phẩm và xử lý giỏ hàng, đơn hàng mà còn phải quản lý được nguồn gốc xuất xứ, từng lô hàng thu hoạch, hạn sử dụng, chứng nhận an toàn thực phẩm, thanh toán và vận chuyển.

Trong các hệ quản trị cơ sở dữ liệu hiện nay, **Oracle Database** là nền tảng RDBMS mạnh mẽ hàng đầu, đáp ứng tốt các yêu cầu khắt khe về tính toàn vẹn dữ liệu, xử lý giao dịch đồng thời, phân tách không gian lưu trữ vật lý qua Tablespace/Datafile, kiểm soát truy cập theo người dùng/chức danh (User/Role) và sao lưu – phục hồi dữ liệu tin cậy.

Xuất phát từ thực tiễn đó và nhằm vận dụng trọn vẹn kiến thức học phần **Công nghệ Oracle**, nhóm chúng em thực hiện đề tài **"Xây dựng cơ sở dữ liệu hệ thống website bán hàng nông sản online (Nông Sản Xanh)"**. Báo cáo trình bày chi tiết toàn bộ quy trình từ khảo sát nghiệp vụ, thiết kế mô hình thực thể – liên kết (ERD), cài đặt cơ sở dữ liệu trong user và tablespace riêng biệt, xây dựng hệ thống truy vấn SQL, thực hành đầy đủ các kỹ thuật quản trị Oracle cho đến phát triển ứng dụng web PHP kết nối trực tiếp đến cơ sở dữ liệu Oracle.

---

## CHƯƠNG 1. TỔNG QUAN VÀ THIẾT KẾ CƠ SỞ DỮ LIỆU

### 1.1 Giới thiệu đề tài

#### 1.1.1 Lý do chọn đề tài
Trong hoạt động kinh doanh nông sản sạch, đặc thù lớn nhất của hàng hóa là tính mùa vụ và thời hạn bảo quản ngắn. Nếu quản lý kho hàng bằng sổ sách hoặc bảng tính rời rạc, doanh nghiệp dễ gặp phải tình trạng thất thoát, nhầm lẫn giữa các đợt thu hoạch, không truy xuất được nguồn gốc nông trại và khó kiểm soát trạng thái đơn hàng – thanh toán – vận chuyển theo thời gian thực.

Việc xây dựng một cơ sở dữ liệu quan hệ chặt chẽ trên hệ quản trị **Oracle Database** giúp:
- Lưu trữ tập trung toàn bộ dữ liệu khách hàng, nhà cung cấp, danh mục, sản phẩm, lô hàng, giỏ hàng, đơn hàng, thanh toán, vận chuyển và đánh giá.
- Kiểm soát chặt chẽ các ràng buộc nghiệp vụ ngay tại tầng cơ sở dữ liệu (như giá bán dương, số lượng còn lại không vượt quá số lượng nhập của lô, ngày hết hạn không nhỏ hơn ngày thu hoạch).
- Tạo nền tảng vững chắc để vận dụng các kỹ thuật quản trị Oracle (Instance, Tablespace, Datafile, User/Role, Data Pump) và kết nối ứng dụng web thực tế.

#### 1.1.2 Mục tiêu và phạm vi đề tài
**Mục tiêu đề tài:**
- Phân tích nghiệp vụ bán hàng nông sản trực tuyến, xác định đầy đủ các thực thể, thuộc tính và mối quan hệ.
- Thiết kế lược đồ thực thể liên kết (ERD) và chuyển đổi sang mô hình quan hệ chuẩn hóa.
- Cài đặt hoàn chỉnh cơ sở dữ liệu trên Oracle trong **một user mới (`RAUCU`)** và **một tablespace mới hoàn toàn (`TBS_RAUCU`)**, nhập đầy đủ dữ liệu mẫu (tối thiểu 5 bản ghi/bảng).
- Thiết kế và kiểm thử tối thiểu 10 truy vấn SQL đa dạng (cơ bản, kết hợp bảng, gom nhóm, hàm thống kê, truy vấn lồng nhau, CTE/Window Function).
- Thực hành đầy đủ các nội dung quản trị CSDL Oracle và xây dựng website PHP kết nối trực tiếp với Oracle để minh họa thao tác dữ liệu.

**Phạm vi đề tài:**
- Đối tượng quản lý: Tài khoản người dùng, sổ địa chỉ giao hàng, nhà cung cấp (HTX/trang trại), danh mục phân cấp, sản phẩm, hình ảnh sản phẩm, lô thu hoạch, giỏ hàng, đơn hàng, thanh toán, vận chuyển và đánh giá sản phẩm.
- Hệ quản trị CSDL triển khai: **Oracle AI Database 26ai Free** (Pluggable Database `FREEPDB1`).
- Ứng dụng minh họa: Website PHP sử dụng driver **`PDO_ODBC`** kết nối trực tiếp đến schema `RAUCU`.

#### 1.1.3 Phương pháp nghiên cứu
- **Nghiên cứu tài liệu:** Tổng hợp kiến thức về thiết kế CSDL quan hệ, ngôn ngữ SQL/Oracle SQL, kiến trúc bộ nhớ – lưu trữ Oracle và tài liệu hướng dẫn kết nối `PDO_ODBC`.
- **Thực nghiệm triển khai:** Trực tiếp thiết kế DDL, nạp dữ liệu, thực thi truy vấn trên `SQL*Plus`, thực nghiệm các kịch bản quản trị Instance, Tablespace, Datafile, User/Role, Data Pump (`expdp`/`impdp`) và kiểm thử trên giao diện website PHP.

---

### 1.2 Phân tích yêu cầu và mô tả các thực thể

Qua phân tích nghiệp vụ hệ thống website bán hàng nông sản online **Nông Sản Xanh**, cơ sở dữ liệu bao gồm **14 thực thể** sau:

1. **`NGUOI_DUNG`**
   Thực thể `NGUOI_DUNG` lưu trữ thông tin tài khoản của tất cả các đối tượng tham gia hệ thống gồm khách hàng, nhà cung cấp và quản trị viên.
   - `ID` *(PK, NUMBER, Identity)*: Mã định danh duy nhất của người dùng.
   - `HO_TEN` *(VARCHAR2(100), NOT NULL)*: Họ và tên đầy đủ của người dùng.
   - `EMAIL` *(VARCHAR2(150), NOT NULL, UNIQUE)*: Địa chỉ email dùng để đăng nhập và nhận thông báo.
   - `SO_DIEN_THOAI` *(VARCHAR2(20), UNIQUE)*: Số điện thoại liên hệ.
   - `MAT_KHAU_HASH` *(VARCHAR2(255), NOT NULL)*: Chuỗi mật khẩu đã được băm an toàn.
   - `VAI_TRO` *(VARCHAR2(20), NOT NULL)*: Phân loại vai trò (`KHACH_HANG`, `NHA_CUNG_CAP`, `QUAN_TRI`).
   - `TRANG_THAI` *(VARCHAR2(20), NOT NULL)*: Trạng thái hoạt động (`HOAT_DONG`, `KHOA`).
   - `NGAY_TAO` *(TIMESTAMP(6), NOT NULL)*: Thời điểm khởi tạo tài khoản.
   *Ý nghĩa:* Quản lý xác thực, phân quyền nghiệp vụ và liên kết đến sổ địa chỉ, giỏ hàng, đơn hàng, đánh giá.

2. **`DIA_CHI`**
   Thực thể `DIA_CHI` lưu trữ sổ địa chỉ giao hàng của người dùng.
   - `ID` *(PK, NUMBER, Identity)*: Mã định danh địa chỉ.
   - `NGUOI_DUNG_ID` *(FK → NGUOI_DUNG.ID, NOT NULL)*: Mã người dùng sở hữu địa chỉ.
   - `TEN_NGUOI_NHAN` *(VARCHAR2(100), NOT NULL)*: Tên người nhận hàng.
   - `SO_DIEN_THOAI` *(VARCHAR2(20), NOT NULL)*: Số điện thoại người nhận.
   - `TINH_THANH`, `QUAN_HUYEN`, `PHUONG_XA` *(VARCHAR2(100), NOT NULL)*: Đơn vị hành chính.
   - `DIA_CHI_CHI_TIET` *(VARCHAR2(255), NOT NULL)*: Số nhà, tên đường/thôn/xóm.
   - `MAC_DINH` *(CHAR(1), NOT NULL)*: Đánh dấu địa chỉ mặc định (`Y`/`N`).
   *Ý nghĩa:* Cho phép một khách hàng lưu nhiều địa chỉ giao nhận và chọn nhanh khi đặt hàng.

3. **`NHA_CUNG_CAP`**
   Thực thể `NHA_CUNG_CAP` lưu thông tin các hợp tác xã, trang trại sản xuất và phân phối nông sản.
   - `ID` *(PK, NUMBER, Identity)*: Mã nhà cung cấp.
   - `NGUOI_DUNG_ID` *(FK → NGUOI_DUNG.ID, UNIQUE, NULL)*: Tài khoản quản lý tương ứng của nhà cung cấp (nếu có).
   - `TEN` *(VARCHAR2(150), NOT NULL)*: Tên hợp tác xã/trang trại.
   - `SO_DIEN_THOAI` *(VARCHAR2(20))*, `DIA_CHI` *(VARCHAR2(255))*: Thông tin liên hệ, địa bàn canh tác.
   - `MO_TA` *(VARCHAR2(1000))*: Giới thiệu quy trình sản xuất.
   - `CHUNG_NHAN` *(VARCHAR2(500))*: Chứng nhận chất lượng (VietGAP, GlobalGAP, OCOP, Hữu cơ PGS...).
   - `TRANG_THAI` *(VARCHAR2(20), NOT NULL)*: `HOAT_DONG` hoặc `TAM_DUNG`.
   *Ý nghĩa:* Minh bạch nguồn gốc nông trại và chứng nhận an toàn thực phẩm cho từng sản phẩm.

4. **`DANH_MUC`**
   Thực thể `DANH_MUC` lưu cây danh mục phân loại nông sản theo cấu trúc phân cấp cha – con.
   - `ID` *(PK, NUMBER, Identity)*: Mã danh mục.
   - `DANH_MUC_CHA_ID` *(FK → DANH_MUC.ID, NULL)*: Mã danh mục cha (NULL nếu là danh mục gốc).
   - `TEN` *(VARCHAR2(100), NOT NULL)*: Tên danh mục.
   - `MO_TA` *(VARCHAR2(500))*: Mô tả đặc trưng nhóm hàng.
   *Ý nghĩa:* Hỗ trợ phân loại sản phẩm đa cấp và lọc hàng hóa trên giao diện cửa hàng.

5. **`SAN_PHAM`**
   Thực thể `SAN_PHAM` lưu thông tin các mặt hàng nông sản kinh doanh trên hệ thống.
   - `ID` *(PK, NUMBER, Identity)*: Mã sản phẩm.
   - `DANH_MUC_ID` *(FK → DANH_MUC.ID, NOT NULL)*: Danh mục sản phẩm.
   - `NHA_CUNG_CAP_ID` *(FK → NHA_CUNG_CAP.ID, NOT NULL)*: Nhà cung cấp sản phẩm.
   - `TEN` *(VARCHAR2(150), NOT NULL)*: Tên sản phẩm.
   - `MO_TA` *(VARCHAR2(2000))*: Mô tả chi tiết đặc điểm, quy cách đóng gói.
   - `DON_VI` *(VARCHAR2(30), NOT NULL)*: Đơn vị tính (`kg`, `hộp 500g`, `túi 5kg`, `chai 500ml`...).
   - `GIA_BAN` *(NUMBER(12,2), NOT NULL)*: Giá bán niêm yết (`> 0`).
   - `TRANG_THAI` *(VARCHAR2(20), NOT NULL)*: `DANG_BAN` hoặc `NGUNG_BAN`.
   - `NGAY_TAO` *(TIMESTAMP(6), NOT NULL)*: Ngày tạo sản phẩm.
   *Ý nghĩa:* Là thực thể trung tâm kết nối hoạt động trưng bày, tồn kho, giỏ hàng, đặt hàng và đánh giá.

6. **`ANH_SAN_PHAM`**
   Thực thể `ANH_SAN_PHAM` lưu danh sách hình ảnh minh họa cho sản phẩm.
   - `ID` *(PK, NUMBER, Identity)*: Mã hình ảnh.
   - `SAN_PHAM_ID` *(FK → SAN_PHAM.ID, NOT NULL)*: Sản phẩm sở hữu hình ảnh.
   - `DUONG_DAN` *(VARCHAR2(500), NOT NULL)*: Đường dẫn lưu ảnh local (`uploads/products/product-XX.jpg`).
   - `LA_ANH_DAI_DIEN` *(CHAR(1), NOT NULL)*: Cờ ảnh đại diện chính (`Y`/`N`).
   *Ý nghĩa:* Tách biệt lưu trữ nhiều ảnh cho mỗi sản phẩm, hỗ trợ chọn ảnh đại diện hiển thị trên danh mục.

7. **`LO_HANG`**
   Thực thể `LO_HANG` quản lý chi tiết từng đợt thu hoạch và nhập kho nông sản.
   - `ID` *(PK, NUMBER, Identity)*: Mã lô hàng.
   - `SAN_PHAM_ID` *(FK → SAN_PHAM.ID, NOT NULL)*: Sản phẩm thuộc lô.
   - `MA_LO` *(VARCHAR2(50), NOT NULL, UNIQUE)*: Mã lô truy xuất (ví dụ `LO-DT-261201`).
   - `NOI_TRONG` *(VARCHAR2(150))*: Vùng trồng cụ thể của lô hàng.
   - `NGAY_THU_HOACH` *(DATE)*, `NGAY_HET_HAN` *(DATE)*: Ngày thu hoạch và hạn sử dụng (`NGAY_HET_HAN >= NGAY_THU_HOACH`).
   - `SO_LUONG_NHAP` *(NUMBER(12,3), NOT NULL)*: Số lượng nhập ban đầu (`>= 0`).
   - `SO_LUONG_CON` *(NUMBER(12,3), NOT NULL)*: Số lượng tồn hiện tại (`0 <= SO_LUONG_CON <= SO_LUONG_NHAP`).
   - `GIA_VON` *(NUMBER(12,2), NOT NULL)*: Giá vốn nhập lô (`>= 0`).
   *Ý nghĩa:* Cho phép quản lý tồn kho theo hạn sử dụng (FEFO), tính giá vốn và truy xuất nguồn gốc đến từng lô.

8. **`GIO_HANG`**
   Thực thể `GIO_HANG` đại diện cho giỏ hàng cá nhân của từng người dùng.
   - `ID` *(PK, NUMBER, Identity)*: Mã giỏ hàng.
   - `NGUOI_DUNG_ID` *(FK → NGUOI_DUNG.ID, NOT NULL, UNIQUE)*: Người dùng sở hữu giỏ hàng.
   - `NGAY_CAP_NHAT` *(TIMESTAMP(6), NOT NULL)*: Thời điểm cập nhật giỏ gần nhất.
   *Ý nghĩa:* Lưu trữ trạng thái giỏ hàng bền vững trong CSDL cho mỗi tài khoản.

9. **`CHI_TIET_GIO_HANG`**
   Thực thể `CHI_TIET_GIO_HANG` lưu chi tiết sản phẩm và số lượng đặt trong giỏ hàng.
   - `GIO_HANG_ID` *(PK, FK → GIO_HANG.ID, NOT NULL)*: Mã giỏ hàng.
   - `SAN_PHAM_ID` *(PK, FK → SAN_PHAM.ID, NOT NULL)*: Mã sản phẩm trong giỏ.
   - `SO_LUONG` *(NUMBER(12,3), NOT NULL)*: Số lượng sản phẩm (`> 0`).
   *Ý nghĩa:* Giải quyết quan hệ nhiều–nhiều (N–N) giữa `GIO_HANG` và `SAN_PHAM`.

10. **`DON_HANG`**
    Thực thể `DON_HANG` lưu thông tin tổng hợp của mỗi đơn đặt hàng.
    - `ID` *(PK, NUMBER, Identity)*: Mã đơn hàng.
    - `NGUOI_DUNG_ID` *(FK → NGUOI_DUNG.ID, NOT NULL)*: Khách hàng đặt đơn.
    - `DIA_CHI_ID` *(FK → DIA_CHI.ID, NULL)*: Tham chiếu địa chỉ gốc tại thời điểm đặt.
    - `TEN_NGUOI_NHAN`, `SO_DIEN_THOAI_NHAN`, `DIA_CHI_GIAO` *(NOT NULL)*: Ảnh chụp thông tin giao nhận cố định tại thời điểm đặt hàng.
    - `TIEN_HANG`, `PHI_GIAO_HANG`, `GIAM_GIA`, `TONG_TIEN` *(NUMBER(12,2), NOT NULL, >= 0)*: Chi tiết giá trị tài chính đơn hàng.
    - `TRANG_THAI` *(VARCHAR2(30), NOT NULL)*: `CHO_XAC_NHAN`, `DA_XAC_NHAN`, `DANG_GIAO`, `DA_GIAO`, `DA_HUY`.
    - `NGAY_DAT` *(TIMESTAMP(6), NOT NULL)*: Thời gian đặt hàng.
    *Ý nghĩa:* Lưu giữ lịch sử giao dịch mua bán bất biến, tách biệt với việc người dùng chỉnh sửa sổ địa chỉ sau này.

11. **`CHI_TIET_DON_HANG`**
    Thực thể `CHI_TIET_DON_HANG` lưu từng mặt hàng thuộc một đơn hàng cụ thể.
    - `ID` *(PK, NUMBER, Identity)*: Mã chi tiết đơn hàng.
    - `DON_HANG_ID` *(FK → DON_HANG.ID, NOT NULL)*: Đơn hàng chứa dòng hàng.
    - `SAN_PHAM_ID` *(FK → SAN_PHAM.ID, NOT NULL)*: Sản phẩm được mua.
    - `TEN_SAN_PHAM`, `DON_VI`, `DON_GIA` *(NOT NULL)*: Lưu vết tên, đơn vị và đơn giá tại thời điểm mua.
    - `SO_LUONG` *(NUMBER(12,3), NOT NULL, > 0)*, `THANH_TIEN` *(NUMBER(12,2), NOT NULL, >= 0)*.
    - `LO_HANG_ID` *(FK → LO_HANG.ID, NULL)*: Lô hàng xuất kho phục vụ dòng hàng này.
    *Ý nghĩa:* Ràng buộc duy nhất `(DON_HANG_ID, SAN_PHAM_ID)` và lưu chính xác lô hàng xuất kho.

12. **`THANH_TOAN`**
    Thực thể `THANH_TOAN` lưu thông tin giao dịch thanh toán gắn với đơn hàng.
    - `ID` *(PK, NUMBER, Identity)*: Mã giao dịch thanh toán.
    - `DON_HANG_ID` *(FK → DON_HANG.ID, NOT NULL)*: Đơn hàng cần thanh toán.
    - `PHUONG_THUC` *(VARCHAR2(30), NOT NULL)*: `TIEN_MAT`, `CHUYEN_KHOAN`, `ONLINE`.
    - `SO_TIEN` *(NUMBER(12,2), NOT NULL, >= 0)*: Số tiền thanh toán.
    - `TRANG_THAI` *(VARCHAR2(20), NOT NULL)*: `CHO_THANH_TOAN`, `DA_THANH_TOAN`, `THAT_BAI`.
    - `MA_GIAO_DICH` *(VARCHAR2(100))*, `NGAY_THANH_TOAN` *(TIMESTAMP(6))*: Mã đối soát và thời điểm hoàn tất.
    *Ý nghĩa:* Theo dõi phương thức và trạng thái thanh toán của đơn hàng.

13. **`VAN_CHUYEN`**
    Thực thể `VAN_CHUYEN` lưu thông tin vận đơn và tiến độ giao hàng của đơn hàng.
    - `ID` *(PK, NUMBER, Identity)*: Mã vận chuyển.
    - `DON_HANG_ID` *(FK → DON_HANG.ID, NOT NULL, UNIQUE)*: Đơn hàng được giao (quan hệ 1–1).
    - `DON_VI_VAN_CHUYEN` *(VARCHAR2(100))*: Tên đơn vị vận chuyển lạnh/chuyển phát.
    - `MA_VAN_DON` *(VARCHAR2(100))*: Mã theo dõi vận đơn.
    - `TRANG_THAI` *(VARCHAR2(30), NOT NULL)*: `CHO_LAY_HANG`, `DANG_GIAO`, `DA_GIAO`, `THAT_BAI`.
    - `NGAY_GIAO` *(TIMESTAMP(6))*: Thời điểm giao thành công.
    *Ý nghĩa:* Quản lý vận chuyển độc lập với trạng thái thanh toán và trạng thái đơn hàng.

14. **`DANH_GIA`**
    Thực thể `DANH_GIA` lưu phản hồi và chấm điểm sao của khách hàng đối với sản phẩm.
    - `ID` *(PK, NUMBER, Identity)*: Mã đánh giá.
    - `NGUOI_DUNG_ID` *(FK → NGUOI_DUNG.ID, NOT NULL)*: Người viết đánh giá.
    - `SAN_PHAM_ID` *(FK → SAN_PHAM.ID, NOT NULL)*: Sản phẩm được đánh giá.
    - `SO_SAO` *(NUMBER(1,0), NOT NULL)*: Điểm đánh giá từ `1` đến `5`.
    - `NOI_DUNG` *(VARCHAR2(1000))*: Nội dung nhận xét chi tiết.
    - `NGAY_TAO` *(TIMESTAMP(6), NOT NULL)*: Thời gian gửi đánh giá.
    *Ý nghĩa:* Ràng buộc duy nhất `(NGUOI_DUNG_ID, SAN_PHAM_ID)` giúp mỗi khách hàng chỉ đánh giá 1 lần cho mỗi sản phẩm.

---

### 1.3 Thiết kế mô hình quan hệ (ERD)

#### 1.3.1 Sơ đồ thực thể liên kết (Code PlantUML)
Dưới đây là mã nguồn **PlantUML** mô tả đầy đủ 14 thực thể, khóa chính (`PK`), khóa ngoại (`FK`), kiểu dữ liệu và toàn bộ 19 mối liên kết trong cơ sở dữ liệu:

```plantuml
@startuml
hide circle
skinparam linetype ortho
skinparam roundcorner 6
skinparam class {
    BackgroundColor #FFFFFF
    BorderColor #2C3E50
    ArrowColor #2C3E50
}

entity "NGUOI_DUNG" as NGUOI_DUNG {
  * ID : NUMBER <<PK>>
  --
  * HO_TEN : VARCHAR2(100)
  * EMAIL : VARCHAR2(150) <<UQ>>
    SO_DIEN_THOAI : VARCHAR2(20) <<UQ>>
  * MAT_KHAU_HASH : VARCHAR2(255)
  * VAI_TRO : VARCHAR2(20)
  * TRANG_THAI : VARCHAR2(20)
  * NGAY_TAO : TIMESTAMP(6)
}

entity "DIA_CHI" as DIA_CHI {
  * ID : NUMBER <<PK>>
  --
  * NGUOI_DUNG_ID : NUMBER <<FK>>
  * TEN_NGUOI_NHAN : VARCHAR2(100)
  * SO_DIEN_THOAI : VARCHAR2(20)
  * TINH_THANH : VARCHAR2(100)
  * QUAN_HUYEN : VARCHAR2(100)
  * PHUONG_XA : VARCHAR2(100)
  * DIA_CHI_CHI_TIET : VARCHAR2(255)
  * MAC_DINH : CHAR(1)
}

entity "NHA_CUNG_CAP" as NHA_CUNG_CAP {
  * ID : NUMBER <<PK>>
  --
    NGUOI_DUNG_ID : NUMBER <<FK, UQ>>
  * TEN : VARCHAR2(150)
    SO_DIEN_THOAI : VARCHAR2(20)
    DIA_CHI : VARCHAR2(255)
    MO_TA : VARCHAR2(1000)
    CHUNG_NHAN : VARCHAR2(500)
  * TRANG_THAI : VARCHAR2(20)
}

entity "DANH_MUC" as DANH_MUC {
  * ID : NUMBER <<PK>>
  --
    DANH_MUC_CHA_ID : NUMBER <<FK>>
  * TEN : VARCHAR2(100)
    MO_TA : VARCHAR2(500)
}

entity "SAN_PHAM" as SAN_PHAM {
  * ID : NUMBER <<PK>>
  --
  * DANH_MUC_ID : NUMBER <<FK>>
  * NHA_CUNG_CAP_ID : NUMBER <<FK>>
  * TEN : VARCHAR2(150)
    MO_TA : VARCHAR2(2000)
  * DON_VI : VARCHAR2(30)
  * GIA_BAN : NUMBER(12,2)
  * TRANG_THAI : VARCHAR2(20)
  * NGAY_TAO : TIMESTAMP(6)
}

entity "ANH_SAN_PHAM" as ANH_SAN_PHAM {
  * ID : NUMBER <<PK>>
  --
  * SAN_PHAM_ID : NUMBER <<FK>>
  * DUONG_DAN : VARCHAR2(500)
  * LA_ANH_DAI_DIEN : CHAR(1)
}

entity "LO_HANG" as LO_HANG {
  * ID : NUMBER <<PK>>
  --
  * SAN_PHAM_ID : NUMBER <<FK>>
  * MA_LO : VARCHAR2(50) <<UQ>>
    NOI_TRONG : VARCHAR2(150)
    NGAY_THU_HOACH : DATE
    NGAY_HET_HAN : DATE
  * SO_LUONG_NHAP : NUMBER(12,3)
  * SO_LUONG_CON : NUMBER(12,3)
  * GIA_VON : NUMBER(12,2)
}

entity "GIO_HANG" as GIO_HANG {
  * ID : NUMBER <<PK>>
  --
  * NGUOI_DUNG_ID : NUMBER <<FK, UQ>>
  * NGAY_CAP_NHAT : TIMESTAMP(6)
}

entity "CHI_TIET_GIO_HANG" as CHI_TIET_GIO_HANG {
  * GIO_HANG_ID : NUMBER <<PK, FK>>
  * SAN_PHAM_ID : NUMBER <<PK, FK>>
  --
  * SO_LUONG : NUMBER(12,3)
}

entity "DON_HANG" as DON_HANG {
  * ID : NUMBER <<PK>>
  --
  * NGUOI_DUNG_ID : NUMBER <<FK>>
    DIA_CHI_ID : NUMBER <<FK>>
  * TEN_NGUOI_NHAN : VARCHAR2(100)
  * SO_DIEN_THOAI_NHAN : VARCHAR2(20)
  * DIA_CHI_GIAO : VARCHAR2(500)
  * TIEN_HANG : NUMBER(12,2)
  * PHI_GIAO_HANG : NUMBER(12,2)
  * GIAM_GIA : NUMBER(12,2)
  * TONG_TIEN : NUMBER(12,2)
  * TRANG_THAI : VARCHAR2(30)
  * NGAY_DAT : TIMESTAMP(6)
}

entity "CHI_TIET_DON_HANG" as CHI_TIET_DON_HANG {
  * ID : NUMBER <<PK>>
  --
  * DON_HANG_ID : NUMBER <<FK>>
  * SAN_PHAM_ID : NUMBER <<FK>>
    LO_HANG_ID : NUMBER <<FK>>
  * TEN_SAN_PHAM : VARCHAR2(150)
  * DON_VI : VARCHAR2(30)
  * DON_GIA : NUMBER(12,2)
  * SO_LUONG : NUMBER(12,3)
  * THANH_TIEN : NUMBER(12,2)
}

entity "THANH_TOAN" as THANH_TOAN {
  * ID : NUMBER <<PK>>
  --
  * DON_HANG_ID : NUMBER <<FK>>
  * PHUONG_THUC : VARCHAR2(30)
  * SO_TIEN : NUMBER(12,2)
  * TRANG_THAI : VARCHAR2(20)
    MA_GIAO_DICH : VARCHAR2(100)
    NGAY_THANH_TOAN : TIMESTAMP(6)
}

entity "VAN_CHUYEN" as VAN_CHUYEN {
  * ID : NUMBER <<PK>>
  --
  * DON_HANG_ID : NUMBER <<FK, UQ>>
    DON_VI_VAN_CHUYEN : VARCHAR2(100)
    MA_VAN_DON : VARCHAR2(100)
  * TRANG_THAI : VARCHAR2(30)
    NGAY_GIAO : TIMESTAMP(6)
}

entity "DANH_GIA" as DANH_GIA {
  * ID : NUMBER <<PK>>
  --
  * NGUOI_DUNG_ID : NUMBER <<FK>>
  * SAN_PHAM_ID : NUMBER <<FK>>
  * SO_SAO : NUMBER(1,0)
    NOI_DUNG : VARCHAR2(1000)
  * NGAY_TAO : TIMESTAMP(6)
}

NGUOI_DUNG ||--o{ DIA_CHI : "so huu"
NGUOI_DUNG |o--o| NHA_CUNG_CAP : "quan ly"
NGUOI_DUNG ||--o| GIO_HANG : "co"
NGUOI_DUNG ||--o{ DON_HANG : "dat"
NGUOI_DUNG ||--o{ DANH_GIA : "viet"

DANH_MUC |o--o{ DANH_MUC : "cha - con"
DANH_MUC ||--o{ SAN_PHAM : "phan loai"
NHA_CUNG_CAP ||--o{ SAN_PHAM : "cung cap"

SAN_PHAM ||--o{ ANH_SAN_PHAM : "gom anh"
SAN_PHAM ||--o{ LO_HANG : "nhap lo"
SAN_PHAM ||--o{ CHI_TIET_GIO_HANG : "trong gio"
SAN_PHAM ||--o{ CHI_TIET_DON_HANG : "duoc mua"
SAN_PHAM ||--o{ DANH_GIA : "duoc danh gia"

GIO_HANG ||--o{ CHI_TIET_GIO_HANG : "chua"
DIA_CHI |o--o{ DON_HANG : "giao den"
LO_HANG |o--o{ CHI_TIET_DON_HANG : "xuat tu"

DON_HANG ||--o{ CHI_TIET_DON_HANG : "gom chi tiet"
DON_HANG ||--o{ THANH_TOAN : "thanh toan"
DON_HANG ||--o| VAN_CHUYEN : "van chuyen"
@enduml
```

*(Hình 1.1: Sơ đồ thực thể liên kết (ERD) của hệ thống — render từ mã PlantUML trên).*

#### 1.3.2 Mô tả mối quan hệ giữa các thực thể

1. **Quan hệ `NGUOI_DUNG` – `DIA_CHI`**
   - *Bản chất quan hệ:* Lưu trữ các địa chỉ giao hàng thuộc về một người dùng.
   - *Kiểu quan hệ:* **1 – N** (Một người dùng có thể có nhiều địa chỉ; một địa chỉ chỉ thuộc về một người dùng).
   - *Ràng buộc nghiệp vụ:* Giá trị `MAC_DINH` chỉ nhận `'Y'` hoặc `'N'`.
   - *Triển khai CSDL:* Đặt khóa ngoại `NGUOI_DUNG_ID` trong bảng `DIA_CHI` (`FK_DIA_CHI_NGUOI_DUNG`).

2. **Quan hệ `NGUOI_DUNG` – `NHA_CUNG_CAP`**
   - *Bản chất quan hệ:* Gắn kết tài khoản người dùng có vai trò nhà cung cấp với hồ sơ trang trại/hợp tác xã tương ứng.
   - *Kiểu quan hệ:* **1 – 1 (tùy chọn)** (Một tài khoản quản lý tối đa một nhà cung cấp; một nhà cung cấp có thể gắn với một tài khoản hoặc để `NULL` nếu do admin quản lý hộ).
   - *Ràng buộc nghiệp vụ:* Không cho phép hai nhà cung cấp dùng chung một tài khoản quản lý (`UQ_NCC_USER`).
   - *Triển khai CSDL:* Đặt khóa ngoại `NGUOI_DUNG_ID` kèm ràng buộc `UNIQUE` trong bảng `NHA_CUNG_CAP` (`FK_NCC_NGUOI_DUNG`).

3. **Quan hệ `NGUOI_DUNG` – `GIO_HANG`**
   - *Bản chất quan hệ:* Mỗi người dùng khi sử dụng website sẽ được cấp một giỏ hàng riêng.
   - *Kiểu quan hệ:* **1 – 1** (Một người dùng có tối đa một giỏ hàng; một giỏ hàng thuộc về đúng một người dùng).
   - *Ràng buộc nghiệp vụ:* Cột `NGUOI_DUNG_ID` là duy nhất và không được rỗng.
   - *Triển khai CSDL:* Đặt khóa ngoại `NGUOI_DUNG_ID` kèm `UNIQUE` trong bảng `GIO_HANG` (`FK_GIO_HANG_NGUOI_DUNG`).

4. **Quan hệ `GIO_HANG` – `SAN_PHAM` (qua `CHI_TIET_GIO_HANG`)**
   - *Bản chất quan hệ:* Biểu diễn việc người dùng thêm nhiều sản phẩm vào giỏ hàng và ngược lại.
   - *Kiểu quan hệ:* **N – N** (Một giỏ hàng chứa nhiều sản phẩm; một sản phẩm có thể nằm trong nhiều giỏ hàng khác nhau).
   - *Ràng buộc nghiệp vụ:* Số lượng trong giỏ hàng phải lớn hơn 0 (`SO_LUONG > 0`).
   - *Triển khai CSDL:* Tạo bảng trung gian `CHI_TIET_GIO_HANG` với khóa chính phức hợp `(GIO_HANG_ID, SAN_PHAM_ID)` và hai khóa ngoại `FK_CTG_GIO_HANG`, `FK_CTG_SAN_PHAM`.

5. **Quan hệ `DANH_MUC` – `DANH_MUC` (Đệ quy cha – con)**
   - *Bản chất quan hệ:* Tổ chức cây danh mục nhiều cấp (ví dụ: *Rau củ hữu cơ* là cha của *Rau ăn lá hữu cơ*).
   - *Kiểu quan hệ:* **1 – N** (Một danh mục cha có nhiều danh mục con; một danh mục con chỉ thuộc tối đa một danh mục cha).
   - *Ràng buộc nghiệp vụ:* Danh mục gốc có `DANH_MUC_CHA_ID IS NULL`.
   - *Triển khai CSDL:* Đặt khóa ngoại tự tham chiếu `DANH_MUC_CHA_ID` trong bảng `DANH_MUC` (`FK_DANH_MUC_CHA`).

6. **Quan hệ `DANH_MUC` – `SAN_PHAM` và `NHA_CUNG_CAP` – `SAN_PHAM`**
   - *Bản chất quan hệ:* Phân loại sản phẩm theo danh mục và xác định nhà cung cấp sản xuất sản phẩm đó.
   - *Kiểu quan hệ:* **1 – N** (Một danh mục / một nhà cung cấp có nhiều sản phẩm; mỗi sản phẩm thuộc một danh mục và một nhà cung cấp).
   - *Ràng buộc nghiệp vụ:* Giá bán sản phẩm phải lớn hơn 0 (`GIA_BAN > 0`).
   - *Triển khai CSDL:* Đặt khóa ngoại `DANH_MUC_ID` (`FK_SP_DANH_MUC`) và `NHA_CUNG_CAP_ID` (`FK_SP_NHA_CUNG_CAP`) trong bảng `SAN_PHAM`.

7. **Quan hệ `SAN_PHAM` – `ANH_SAN_PHAM`**
   - *Bản chất quan hệ:* Lưu trữ bộ sưu tập hình ảnh của từng sản phẩm.
   - *Kiểu quan hệ:* **1 – N** (Một sản phẩm có nhiều hình ảnh; một hình ảnh thuộc một sản phẩm).
   - *Ràng buộc nghiệp vụ:* Cờ `LA_ANH_DAI_DIEN` chỉ nhận `'Y'` hoặc `'N'`.
   - *Triển khai CSDL:* Đặt khóa ngoại `SAN_PHAM_ID` trong bảng `ANH_SAN_PHAM` (`FK_ANH_SAN_PHAM`).

8. **Quan hệ `SAN_PHAM` – `LO_HANG`**
   - *Bản chất quan hệ:* Quản lý các đợt thu hoạch, nhập kho theo lô của từng sản phẩm.
   - *Kiểu quan hệ:* **1 – N** (Một sản phẩm được nhập về qua nhiều lô hàng theo thời gian; một lô hàng chỉ thuộc một sản phẩm).
   - *Ràng buộc nghiệp vụ:* `MA_LO` duy nhất; `SO_LUONG_CON <= SO_LUONG_NHAP`; `NGAY_HET_HAN >= NGAY_THU_HOACH`.
   - *Triển khai CSDL:* Đặt khóa ngoại `SAN_PHAM_ID` trong bảng `LO_HANG` (`FK_LO_HANG_SAN_PHAM`).

9. **Quan hệ `NGUOI_DUNG` – `DON_HANG` và `DIA_CHI` – `DON_HANG`**
   - *Bản chất quan hệ:* Ghi nhận khách hàng thực hiện đặt đơn và địa chỉ giao hàng được chọn.
   - *Kiểu quan hệ:* **1 – N** (Một người dùng có thể đặt nhiều đơn hàng; một địa chỉ có thể dùng cho nhiều đơn hàng).
   - *Ràng buộc nghiệp vụ:* Các cột tài chính (`TIEN_HANG`, `PHI_GIAO_HANG`, `GIAM_GIA`, `TONG_TIEN`) phải `>= 0`.
   - *Triển khai CSDL:* Đặt `NGUOI_DUNG_ID` (`FK_DH_NGUOI_DUNG`) và `DIA_CHI_ID` (`FK_DH_DIA_CHI`) trong bảng `DON_HANG`.

10. **Quan hệ `DON_HANG` – `CHI_TIET_DON_HANG`, `SAN_PHAM` – `CHI_TIET_DON_HANG` và `LO_HANG` – `CHI_TIET_DON_HANG`**
    - *Bản chất quan hệ:* Lưu các dòng sản phẩm thuộc đơn hàng và truy vết lô hàng đã xuất kho.
    - *Kiểu quan hệ:* **1 – N** từ `DON_HANG`, `SAN_PHAM` và `LO_HANG` đến `CHI_TIET_DON_HANG`.
    - *Ràng buộc nghiệp vụ:* Một sản phẩm chỉ xuất hiện tối đa 1 dòng trong cùng 1 đơn hàng (`UQ_CTDH_DON_SP`); `SO_LUONG > 0`.
    - *Triển khai CSDL:* Đặt `DON_HANG_ID` (`FK_CTDH_DON_HANG`), `SAN_PHAM_ID` (`FK_CTDH_SAN_PHAM`), `LO_HANG_ID` (`FK_CTDH_LO_HANG`) trong bảng `CHI_TIET_DON_HANG`.

11. **Quan hệ `DON_HANG` – `THANH_TOAN` và `DON_HANG` – `VAN_CHUYEN`**
    - *Bản chất quan hệ:* Theo dõi giao dịch thanh toán và quá trình vận chuyển cho đơn hàng.
    - *Kiểu quan hệ:* `DON_HANG` – `THANH_TOAN` là **1 – N** (hỗ trợ lưu lại các lần thử thanh toán nếu thất bại); `DON_HANG` – `VAN_CHUYEN` là **1 – 1** (`DON_HANG_ID` là `UNIQUE`).
    - *Ràng buộc nghiệp vụ:* Kiểm soát chặt tập giá trị trạng thái thanh toán và vận chuyển bằng `CHECK`.
    - *Triển khai CSDL:* Đặt `DON_HANG_ID` trong `THANH_TOAN` (`FK_THANH_TOAN_DON_HANG`) và `VAN_CHUYEN` (`FK_VAN_CHUYEN_DON_HANG`).

12. **Quan hệ `NGUOI_DUNG` – `SAN_PHAM` (qua `DANH_GIA`)**
    - *Bản chất quan hệ:* Khách hàng đánh giá chất lượng sản phẩm đã trải nghiệm.
    - *Kiểu quan hệ:* **N – N** (Một người dùng có thể đánh giá nhiều sản phẩm; một sản phẩm nhận nhiều đánh giá).
    - *Ràng buộc nghiệp vụ:* `SO_SAO BETWEEN 1 AND 5`; mỗi cặp `(NGUOI_DUNG_ID, SAN_PHAM_ID)` là duy nhất (`UQ_DANH_GIA_USER_SP`).
    - *Triển khai CSDL:* Tạo bảng `DANH_GIA` chứa `NGUOI_DUNG_ID` (`FK_DG_NGUOI_DUNG`) và `SAN_PHAM_ID` (`FK_DG_SAN_PHAM`).

---

## CHƯƠNG 2. XÂY DỰNG CƠ SỞ DỮ LIỆU CHO HỆ THỐNG

### 2.1 Khởi tạo Tablespace mới và User mới

Theo đúng yêu cầu kỹ thuật của đề tài, toàn bộ bảng và dữ liệu không đặt trên tablespace mặc định (`SYSTEM`, `SYSAUX`, `USERS`) mà được tách biệt vào **tablespace mới `TBS_RAUCU`** và **user mới `RAUCU`** trong Pluggable Database `FREEPDB1`.

Kết nối bằng quyền quản trị tối cao (`sqlplus / as sysdba`) và thực thi:

```sql
ALTER SESSION SET CONTAINER = FREEPDB1;

-- 1. Tạo Tablespace mới hoàn toàn: TBS_RAUCU
CREATE TABLESPACE TBS_RAUCU
  DATAFILE 'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU01.DBF'
  SIZE 100M
  AUTOEXTEND ON NEXT 50M MAXSIZE UNLIMITED;

-- 2. Tạo User mới: RAUCU, gắn DEFAULT TABLESPACE là TBS_RAUCU
CREATE USER RAUCU IDENTIFIED BY "1234"
  DEFAULT TABLESPACE TBS_RAUCU
  TEMPORARY TABLESPACE TEMP
  QUOTA UNLIMITED ON TBS_RAUCU;

-- 3. Cấp các quyền cần thiết cho User RAUCU
GRANT DB_DEVELOPER_ROLE TO RAUCU;
GRANT CREATE SESSION, CREATE TABLE, CREATE VIEW,
      CREATE SEQUENCE, CREATE PROCEDURE, CREATE TRIGGER TO RAUCU;
```

Kiểm tra kết quả khởi tạo trong từ điển dữ liệu Oracle:

```sql
SELECT USERNAME, ACCOUNT_STATUS, DEFAULT_TABLESPACE
FROM DBA_USERS
WHERE USERNAME = 'RAUCU';

SELECT TABLESPACE_NAME, STATUS, CONTENTS
FROM DBA_TABLESPACES
WHERE TABLESPACE_NAME = 'TBS_RAUCU';
```

### 2.2 Kịch bản tạo bảng, khóa chính, liên kết và ràng buộc

Đăng nhập bằng tài khoản vừa tạo (`sqlplus raucu/1234@localhost:1521/FREEPDB1`) và chạy kịch bản DDL khởi tạo 14 bảng trên `TABLESPACE TBS_RAUCU`:

```sql
-- 1. Bảng NGUOI_DUNG
CREATE TABLE NGUOI_DUNG (
    ID              NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    HO_TEN          VARCHAR2(100 BYTE) NOT NULL,
    EMAIL           VARCHAR2(150 BYTE) NOT NULL UNIQUE,
    SO_DIEN_THOAI   VARCHAR2(20 BYTE)  CONSTRAINT UQ_ND_SDT UNIQUE,
    MAT_KHAU_HASH   VARCHAR2(255 BYTE) NOT NULL,
    VAI_TRO         VARCHAR2(20 BYTE)  DEFAULT 'KHACH_HANG' NOT NULL
                    CHECK (VAI_TRO IN ('KHACH_HANG', 'NHA_CUNG_CAP', 'QUAN_TRI')),
    TRANG_THAI      VARCHAR2(20 BYTE)  DEFAULT 'HOAT_DONG' NOT NULL
                    CHECK (TRANG_THAI IN ('HOAT_DONG', 'KHOA')),
    NGAY_TAO        TIMESTAMP (6)      DEFAULT SYSTIMESTAMP NOT NULL
) TABLESPACE TBS_RAUCU;

-- 2. Bảng DIA_CHI
CREATE TABLE DIA_CHI (
    ID               NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    NGUOI_DUNG_ID    NUMBER NOT NULL,
    TEN_NGUOI_NHAN   VARCHAR2(100 BYTE) NOT NULL,
    SO_DIEN_THOAI    VARCHAR2(20 BYTE)  NOT NULL,
    TINH_THANH       VARCHAR2(100 BYTE) NOT NULL,
    QUAN_HUYEN       VARCHAR2(100 BYTE) NOT NULL,
    PHUONG_XA        VARCHAR2(100 BYTE) NOT NULL,
    DIA_CHI_CHI_TIET VARCHAR2(255 BYTE) NOT NULL,
    MAC_DINH         CHAR(1 BYTE) DEFAULT 'N' NOT NULL
                     CONSTRAINT CK_DC_MD CHECK (MAC_DINH IN ('Y', 'N')),
    CONSTRAINT FK_DIA_CHI_NGUOI_DUNG FOREIGN KEY (NGUOI_DUNG_ID) REFERENCES NGUOI_DUNG(ID)
) TABLESPACE TBS_RAUCU;

-- 3. Bảng NHA_CUNG_CAP
CREATE TABLE NHA_CUNG_CAP (
    ID              NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    NGUOI_DUNG_ID   NUMBER CONSTRAINT UQ_NCC_USER UNIQUE,
    TEN             VARCHAR2(150 BYTE) NOT NULL,
    SO_DIEN_THOAI   VARCHAR2(20 BYTE),
    DIA_CHI         VARCHAR2(255 BYTE),
    MO_TA           VARCHAR2(1000 BYTE),
    CHUNG_NHAN      VARCHAR2(500 BYTE),
    TRANG_THAI      VARCHAR2(20 BYTE) DEFAULT 'HOAT_DONG' NOT NULL
                    CHECK (TRANG_THAI IN ('HOAT_DONG', 'TAM_DUNG')),
    CONSTRAINT FK_NCC_NGUOI_DUNG FOREIGN KEY (NGUOI_DUNG_ID) REFERENCES NGUOI_DUNG(ID)
) TABLESPACE TBS_RAUCU;

-- 4. Bảng DANH_MUC
CREATE TABLE DANH_MUC (
    ID              NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    DANH_MUC_CHA_ID NUMBER,
    TEN             VARCHAR2(100 BYTE) NOT NULL,
    MO_TA           VARCHAR2(500 BYTE),
    CONSTRAINT FK_DANH_MUC_CHA FOREIGN KEY (DANH_MUC_CHA_ID) REFERENCES DANH_MUC(ID)
) TABLESPACE TBS_RAUCU;

-- 5. Bảng SAN_PHAM
CREATE TABLE SAN_PHAM (
    ID              NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    DANH_MUC_ID     NUMBER NOT NULL,
    NHA_CUNG_CAP_ID NUMBER NOT NULL,
    TEN             VARCHAR2(150 BYTE) NOT NULL,
    MO_TA           VARCHAR2(2000 BYTE),
    DON_VI          VARCHAR2(30 BYTE)  NOT NULL,
    GIA_BAN         NUMBER(12,2)       NOT NULL CONSTRAINT CK_SP_GIA CHECK (GIA_BAN > 0),
    TRANG_THAI      VARCHAR2(20 BYTE)  DEFAULT 'DANG_BAN' NOT NULL
                    CHECK (TRANG_THAI IN ('DANG_BAN', 'NGUNG_BAN')),
    NGAY_TAO        TIMESTAMP (6)      DEFAULT SYSTIMESTAMP NOT NULL,
    CONSTRAINT FK_SP_DANH_MUC     FOREIGN KEY (DANH_MUC_ID)     REFERENCES DANH_MUC(ID),
    CONSTRAINT FK_SP_NHA_CUNG_CAP FOREIGN KEY (NHA_CUNG_CAP_ID) REFERENCES NHA_CUNG_CAP(ID)
) TABLESPACE TBS_RAUCU;

-- 6. Bảng ANH_SAN_PHAM
CREATE TABLE ANH_SAN_PHAM (
    ID              NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    SAN_PHAM_ID     NUMBER NOT NULL,
    DUONG_DAN       VARCHAR2(500 BYTE) NOT NULL,
    LA_ANH_DAI_DIEN CHAR(1 BYTE) DEFAULT 'N' NOT NULL
                    CONSTRAINT CK_ASP_DD CHECK (LA_ANH_DAI_DIEN IN ('Y', 'N')),
    CONSTRAINT FK_ANH_SAN_PHAM FOREIGN KEY (SAN_PHAM_ID) REFERENCES SAN_PHAM(ID)
) TABLESPACE TBS_RAUCU;

-- 7. Bảng LO_HANG
CREATE TABLE LO_HANG (
    ID             NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    SAN_PHAM_ID    NUMBER NOT NULL,
    MA_LO          VARCHAR2(50 BYTE)  NOT NULL UNIQUE,
    NOI_TRONG      VARCHAR2(150 BYTE),
    NGAY_THU_HOACH DATE,
    NGAY_HET_HAN   DATE,
    SO_LUONG_NHAP  NUMBER(12,3) DEFAULT 0 NOT NULL CONSTRAINT CK_LH_SL_NHAP CHECK (SO_LUONG_NHAP >= 0),
    SO_LUONG_CON   NUMBER(12,3) DEFAULT 0 NOT NULL CONSTRAINT CK_LH_SL_CON  CHECK (SO_LUONG_CON >= 0),
    GIA_VON        NUMBER(12,2) DEFAULT 0 NOT NULL CONSTRAINT CK_LH_GIA_VON CHECK (GIA_VON >= 0),
    CONSTRAINT CK_LO_HANG_SO_LUONG CHECK (SO_LUONG_CON <= SO_LUONG_NHAP),
    CONSTRAINT CK_LO_HANG_NGAY     CHECK (NGAY_HET_HAN IS NULL OR NGAY_THU_HOACH IS NULL OR NGAY_HET_HAN >= NGAY_THU_HOACH),
    CONSTRAINT FK_LO_HANG_SAN_PHAM FOREIGN KEY (SAN_PHAM_ID) REFERENCES SAN_PHAM(ID)
) TABLESPACE TBS_RAUCU;

-- 8. Bảng GIO_HANG
CREATE TABLE GIO_HANG (
    ID            NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    NGUOI_DUNG_ID NUMBER NOT NULL UNIQUE,
    NGAY_CAP_NHAT TIMESTAMP (6) DEFAULT SYSTIMESTAMP NOT NULL,
    CONSTRAINT FK_GIO_HANG_NGUOI_DUNG FOREIGN KEY (NGUOI_DUNG_ID) REFERENCES NGUOI_DUNG(ID)
) TABLESPACE TBS_RAUCU;

-- 9. Bảng CHI_TIET_GIO_HANG
CREATE TABLE CHI_TIET_GIO_HANG (
    GIO_HANG_ID NUMBER NOT NULL,
    SAN_PHAM_ID NUMBER NOT NULL,
    SO_LUONG    NUMBER(12,3) NOT NULL CONSTRAINT CK_CTG_SL CHECK (SO_LUONG > 0),
    CONSTRAINT PK_CHI_TIET_GIO_HANG PRIMARY KEY (GIO_HANG_ID, SAN_PHAM_ID),
    CONSTRAINT FK_CTG_GIO_HANG FOREIGN KEY (GIO_HANG_ID) REFERENCES GIO_HANG(ID),
    CONSTRAINT FK_CTG_SAN_PHAM FOREIGN KEY (SAN_PHAM_ID) REFERENCES SAN_PHAM(ID)
) TABLESPACE TBS_RAUCU;

-- 10. Bảng DON_HANG
CREATE TABLE DON_HANG (
    ID                 NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    NGUOI_DUNG_ID      NUMBER NOT NULL,
    DIA_CHI_ID         NUMBER,
    TEN_NGUOI_NHAN     VARCHAR2(100 BYTE) NOT NULL,
    SO_DIEN_THOAI_NHAN VARCHAR2(20 BYTE)  NOT NULL,
    DIA_CHI_GIAO       VARCHAR2(500 BYTE) NOT NULL,
    TIEN_HANG          NUMBER(12,2) DEFAULT 0 NOT NULL CHECK (TIEN_HANG >= 0),
    PHI_GIAO_HANG      NUMBER(12,2) DEFAULT 0 NOT NULL CHECK (PHI_GIAO_HANG >= 0),
    GIAM_GIA           NUMBER(12,2) DEFAULT 0 NOT NULL CHECK (GIAM_GIA >= 0),
    TONG_TIEN          NUMBER(12,2) DEFAULT 0 NOT NULL CHECK (TONG_TIEN >= 0),
    TRANG_THAI         VARCHAR2(30 BYTE) DEFAULT 'CHO_XAC_NHAN' NOT NULL
                       CHECK (TRANG_THAI IN ('CHO_XAC_NHAN', 'DA_XAC_NHAN', 'DANG_GIAO', 'DA_GIAO', 'DA_HUY')),
    NGAY_DAT           TIMESTAMP (6) DEFAULT SYSTIMESTAMP NOT NULL,
    CONSTRAINT FK_DH_NGUOI_DUNG FOREIGN KEY (NGUOI_DUNG_ID) REFERENCES NGUOI_DUNG(ID),
    CONSTRAINT FK_DH_DIA_CHI    FOREIGN KEY (DIA_CHI_ID)    REFERENCES DIA_CHI(ID)
) TABLESPACE TBS_RAUCU;

-- 11. Bảng CHI_TIET_DON_HANG
CREATE TABLE CHI_TIET_DON_HANG (
    ID           NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    DON_HANG_ID  NUMBER NOT NULL,
    SAN_PHAM_ID  NUMBER NOT NULL,
    TEN_SAN_PHAM VARCHAR2(150 BYTE) NOT NULL,
    DON_VI       VARCHAR2(30 BYTE)  NOT NULL,
    DON_GIA      NUMBER(12,2)       NOT NULL CONSTRAINT CK_CTDH_GIA CHECK (DON_GIA >= 0),
    SO_LUONG     NUMBER(12,3)       NOT NULL CONSTRAINT CK_CTDH_SL  CHECK (SO_LUONG > 0),
    THANH_TIEN   NUMBER(12,2)       NOT NULL CONSTRAINT CK_CTDH_TT  CHECK (THANH_TIEN >= 0),
    LO_HANG_ID   NUMBER,
    CONSTRAINT UQ_CTDH_DON_SP   UNIQUE (DON_HANG_ID, SAN_PHAM_ID),
    CONSTRAINT FK_CTDH_DON_HANG FOREIGN KEY (DON_HANG_ID) REFERENCES DON_HANG(ID),
    CONSTRAINT FK_CTDH_SAN_PHAM FOREIGN KEY (SAN_PHAM_ID) REFERENCES SAN_PHAM(ID),
    CONSTRAINT FK_CTDH_LO_HANG  FOREIGN KEY (LO_HANG_ID)  REFERENCES LO_HANG(ID)
) TABLESPACE TBS_RAUCU;

-- 12. Bảng THANH_TOAN
CREATE TABLE THANH_TOAN (
    ID              NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    DON_HANG_ID     NUMBER NOT NULL,
    PHUONG_THUC     VARCHAR2(30 BYTE) NOT NULL CHECK (PHUONG_THUC IN ('TIEN_MAT', 'CHUYEN_KHOAN', 'ONLINE')),
    SO_TIEN         NUMBER(12,2)      NOT NULL CHECK (SO_TIEN >= 0),
    TRANG_THAI      VARCHAR2(20 BYTE) DEFAULT 'CHO_THANH_TOAN' NOT NULL
                    CHECK (TRANG_THAI IN ('CHO_THANH_TOAN', 'DA_THANH_TOAN', 'THAT_BAI')),
    MA_GIAO_DICH    VARCHAR2(100 BYTE),
    NGAY_THANH_TOAN TIMESTAMP (6),
    CONSTRAINT FK_THANH_TOAN_DON_HANG FOREIGN KEY (DON_HANG_ID) REFERENCES DON_HANG(ID)
) TABLESPACE TBS_RAUCU;

-- 13. Bảng VAN_CHUYEN
CREATE TABLE VAN_CHUYEN (
    ID                NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    DON_HANG_ID       NUMBER NOT NULL UNIQUE,
    DON_VI_VAN_CHUYEN VARCHAR2(100 BYTE),
    MA_VAN_DON        VARCHAR2(100 BYTE),
    TRANG_THAI        VARCHAR2(30 BYTE) DEFAULT 'CHO_LAY_HANG' NOT NULL
                      CHECK (TRANG_THAI IN ('CHO_LAY_HANG', 'DANG_GIAO', 'DA_GIAO', 'THAT_BAI')),
    NGAY_GIAO         TIMESTAMP (6),
    CONSTRAINT FK_VAN_CHUYEN_DON_HANG FOREIGN KEY (DON_HANG_ID) REFERENCES DON_HANG(ID)
) TABLESPACE TBS_RAUCU;

-- 14. Bảng DANH_GIA
CREATE TABLE DANH_GIA (
    ID            NUMBER GENERATED BY DEFAULT AS IDENTITY PRIMARY KEY,
    NGUOI_DUNG_ID NUMBER NOT NULL,
    SAN_PHAM_ID   NUMBER NOT NULL,
    SO_SAO        NUMBER(1,0) NOT NULL CONSTRAINT CK_DG_SAO CHECK (SO_SAO BETWEEN 1 AND 5),
    NOI_DUNG      VARCHAR2(1000 BYTE),
    NGAY_TAO      TIMESTAMP (6) DEFAULT SYSTIMESTAMP NOT NULL,
    CONSTRAINT UQ_DANH_GIA_USER_SP UNIQUE (NGUOI_DUNG_ID, SAN_PHAM_ID),
    CONSTRAINT FK_DG_NGUOI_DUNG    FOREIGN KEY (NGUOI_DUNG_ID) REFERENCES NGUOI_DUNG(ID),
    CONSTRAINT FK_DG_SAN_PHAM      FOREIGN KEY (SAN_PHAM_ID)   REFERENCES SAN_PHAM(ID)
) TABLESPACE TBS_RAUCU;
```

**Kiểm tra ràng buộc và phân bổ Tablespace sau khi tạo bảng:**

```sql
SELECT TABLE_NAME, TABLESPACE_NAME FROM USER_TABLES ORDER BY TABLE_NAME;
SELECT CONSTRAINT_TYPE, COUNT(*) AS SO_LUONG FROM USER_CONSTRAINTS GROUP BY CONSTRAINT_TYPE;
```

Kết quả thực tế ghi nhận trên `RAUCU`:
- **14/14 bảng** đều được lưu trong **`TBS_RAUCU`**.
- **Tổng số ràng buộc:** 14 Primary Key (`P`), 19 Foreign Key (`R`), 8 Unique (`U`), 115 Check/NOT NULL (`C`) — toàn bộ đều ở trạng thái `ENABLED` và `VALIDATED`.

### 2.3 Nhập dữ liệu mẫu và kiểm tra toàn vẹn

Dữ liệu được nhập theo thứ tự từ bảng cha đến bảng con nhằm đảm bảo mọi khóa ngoại đều hợp lệ. Dưới đây là tập lệnh nhập dữ liệu tiêu biểu cho các bảng:

```sql
ALTER SESSION SET NLS_DATE_FORMAT = 'YYYY-MM-DD';
ALTER SESSION SET NLS_TIMESTAMP_FORMAT = 'YYYY-MM-DD HH24:MI:SS';

-- 1. Nhập dữ liệu NGUOI_DUNG (10 bản ghi)
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(5, 'Quản trị Nông Sản Xanh', 'admin@nongsanxanh.vn', '0901000111', '$2y$10$2.2ZtR1cPnu3PI/bIPLQKOK87yLp7JDZyUO7/pSt6NWZvU3gsCvr6', 'QUAN_TRI', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(6, 'Nguyễn Văn Minh (HTX Đà Lạt)', 'dalatfarm@nongsanxanh.vn', '0912345678', '$2y$10$WBntkDDPHqaYYdzPPT/Kku0jTa5BV/LLviSVDhEts/LA6.2JqgUUm', 'NHA_CUNG_CAP', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(8, 'Lê Hoàng Nam', 'khachhang@nongsanxanh.vn', '0909888777', '$2y$10$v6G.m5d5tHfwwA2Fkj7TBu9.szOOeKMQ0C7CmHN/ZFzmqQpO518/i', 'KHACH_HANG', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(11, 'Nguyễn Thị Hương', 'huong.nguyen@gmail.com', '0903224466', '$2y$10$v6G.m5d5tHfwwA2Fkj7TBu9.szOOeKMQ0C7CmHN/ZFzmqQpO518/i', 'KHACH_HANG', 'HOAT_DONG');
-- (Cùng 6 bản ghi người dùng khác...)

-- 2. Nhập dữ liệu DANH_MUC (8 bản ghi: 5 danh mục gốc, 3 danh mục con)
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA) VALUES
(29, NULL, 'Rau củ hữu cơ', 'Rau xanh, củ quả thu hoạch trong ngày đạt chuẩn VietGAP & hữu cơ');
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA) VALUES
(30, NULL, 'Trái cây tươi', 'Trái cây chín cây tự nhiên từ Đà Lạt, Tây Nguyên và ĐBSCL');
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA) VALUES
(34, 29, 'Rau ăn lá hữu cơ', 'Các loại rau cải, xà lách, cải xoăn trồng nhà lưới không thuốc trừ sâu');
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA) VALUES
(35, 30, 'Trái cây nhiệt đới', 'Bưởi da xanh, xoài cát, bơ sáp đặc sản các vùng miền');

-- 3. Nhập dữ liệu NHA_CUNG_CAP (6 bản ghi)
INSERT INTO NHA_CUNG_CAP (ID, NGUOI_DUNG_ID, TEN, SO_DIEN_THOAI, DIA_CHI, MO_TA, CHUNG_NHAN, TRANG_THAI) VALUES
(7, 6, 'HTX Nông Nghiệp Sạch Đà Lạt', '02633888999', 'Phường 7, TP. Đà Lạt, Lâm Đồng', 'Canh tác rau củ quả ôn đới nhà kính đạt chuẩn VietGAP & hữu cơ.', 'VietGAP, OCOP 4 sao', 'HOAT_DONG');
INSERT INTO NHA_CUNG_CAP (ID, NGUOI_DUNG_ID, TEN, SO_DIEN_THOAI, DIA_CHI, MO_TA, CHUNG_NHAN, TRANG_THAI) VALUES
(10, 9, 'HTX Rau An Toàn Mộc Châu', '02123866999', 'Thị trấn Nông trường Mộc Châu, Sơn La', 'Chuyên rau ăn lá ôn đới và củ gia vị vùng cao nguyên Mộc Châu.', 'VietGAP, OCOP 4 sao', 'HOAT_DONG');

-- 4. Nhập dữ liệu SAN_PHAM (16 bản ghi) và ANH_SAN_PHAM (16 bản ghi - đường dẫn local)
INSERT INTO SAN_PHAM (ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TRANG_THAI) VALUES
(5, 30, 7, 'Dâu tây Đà Lạt giống Nhật', 'Dâu tây chín mọng trồng giá thể sạch trong nhà kính Đà Lạt.', 'hộp 500g', 89000, 'DANG_BAN');
INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN) VALUES
(2, 5, 'uploads/products/product-05.jpg', 'Y');

-- 5. Nhập dữ liệu LO_HANG (18 bản ghi)
INSERT INTO LO_HANG (ID, SAN_PHAM_ID, MA_LO, NOI_TRONG, NGAY_THU_HOACH, NGAY_HET_HAN, SO_LUONG_NHAP, SO_LUONG_CON, GIA_VON) VALUES
(5, 5, 'LO-DT-261201', 'Phường 7, Đà Lạt, Lâm Đồng', DATE '2026-12-01', DATE '2026-12-07', 45, 35, 62000);

-- 6. Đồng bộ lại IDENTITY sequence cho các bảng sau khi chèn ID tường minh
ALTER TABLE SAN_PHAM MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE DON_HANG MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
-- (Thực hiện tương tự cho toàn bộ các bảng có cột IDENTITY)
COMMIT;
```

**Thống kê số lượng bản ghi thực tế của cả 14 bảng (đều >= 5 bản ghi):**

| STT | Tên bảng | Số bản ghi | STT | Tên bảng | Số bản ghi |
|---:|---|---:|---:|---|---:|
| 1 | `ANH_SAN_PHAM` | 16 | 8 | `GIO_HANG` | 6 |
| 2 | `CHI_TIET_DON_HANG` | 14 | 9 | `LO_HANG` | 18 |
| 3 | `CHI_TIET_GIO_HANG` | 8 | 10 | `NGUOI_DUNG` | 10 |
| 4 | `DANH_GIA` | 10 | 11 | `NHA_CUNG_CAP` | 6 |
| 5 | `DANH_MUC` | 8 | 12 | `SAN_PHAM` | 16 |
| 6 | `DIA_CHI` | 8 | 13 | `THANH_TOAN` | 9 |
| 7 | `DON_HANG` | 9 | 14 | `VAN_CHUYEN` | 9 |

---

## CHƯƠNG 3. TRUY VẤN DỮ LIỆU SQL

Toàn bộ 12 câu truy vấn SQL dưới đây được lưu tại `Documents/truy_van_sql.sql` và đã được thực thi kiểm chứng trực tiếp trên schema `RAUCU`.

### 3.1 Các truy vấn cơ bản

**Truy vấn 1:** Liệt kê các sản phẩm đang kinh doanh có giá bán từ 50.000đ trở lên, sắp xếp theo giá bán giảm dần.
```sql
SELECT ID, TEN, DON_VI, GIA_BAN, TRANG_THAI
FROM SAN_PHAM
WHERE TRANG_THAI = 'DANG_BAN' AND GIA_BAN >= 50000
ORDER BY GIA_BAN DESC;
```
*Kết quả thực thi (10 dòng):* Đứng đầu là `Gạo ST25 Lúa Tôm Sóc Trăng` (`185000`), `Hạt điều rang muối Bình Phước` (`165000`), `Nấm hương rừng Sa Pa sấy lạnh` (`155000`), ..., thấp nhất trong nhóm là `Cam mật Cao Phong` (`52000`).

### 3.2 Truy vấn liên kết nhiều bảng

**Truy vấn 2 (JOIN + Self-Join):** Hiển thị danh sách sản phẩm kèm tên danh mục, tên danh mục cha (nếu có) và tên nhà cung cấp.
```sql
SELECT sp.ID,
       sp.TEN AS TEN_SAN_PHAM,
       dm.TEN AS DANH_MUC,
       dm_cha.TEN AS DANH_MUC_CHA,
       ncc.TEN AS NHA_CUNG_CAP,
       sp.GIA_BAN
FROM SAN_PHAM sp
JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
LEFT JOIN DANH_MUC dm_cha ON dm_cha.ID = dm.DANH_MUC_CHA_ID
JOIN NHA_CUNG_CAP ncc ON ncc.ID = sp.NHA_CUNG_CAP_ID
ORDER BY sp.ID;
```
*Kết quả thực thi (16 dòng):* Hiển thị đầy đủ 16 sản phẩm cùng phân cấp cha – con (ví dụ: `Cải kale hữu cơ Mộc Châu` thuộc `Rau ăn lá hữu cơ` – danh mục cha `Rau củ hữu cơ`, cung cấp bởi `HTX Rau An Toàn Mộc Châu`).

**Truy vấn 3 (JOIN 4 bảng):** Tra cứu chi tiết các đơn hàng đã giao thành công kèm khách hàng, phương thức thanh toán và mã vận đơn.
```sql
SELECT dh.ID AS MA_DON,
       nd.HO_TEN AS KHACH_HANG,
       dh.TONG_TIEN,
       tt.PHUONG_THUC,
       tt.TRANG_THAI AS TT_THANH_TOAN,
       vc.DON_VI_VAN_CHUYEN,
       vc.MA_VAN_DON,
       vc.TRANG_THAI AS TT_VAN_CHUYEN
FROM DON_HANG dh
JOIN NGUOI_DUNG nd ON nd.ID = dh.NGUOI_DUNG_ID
JOIN THANH_TOAN tt ON tt.DON_HANG_ID = dh.ID
JOIN VAN_CHUYEN vc ON vc.DON_HANG_ID = dh.ID
WHERE dh.TRANG_THAI = 'DA_GIAO'
ORDER BY dh.ID;
```
*Kết quả thực thi (3 dòng):* Trả về đơn `#24` (Nguyễn Thị Hương – `330000` – `CHUYEN_KHOAN` – `VD26120300024`), đơn `#25` (Trần Quốc Bảo – `300000` – `ONLINE` – `VD26120400025`) và đơn `#28` (Nguyễn Thị Hương – `210000` – `ONLINE` – `VD26120500028`).

### 3.3 Truy vấn sử dụng hàm thống kê và gom nhóm

**Truy vấn 4:** Thống kê số lô hàng, tổng số lượng tồn kho và giá vốn trung bình theo từng sản phẩm.
```sql
SELECT sp.ID,
       sp.TEN,
       COUNT(lh.ID) AS SO_LO_HANG,
       NVL(SUM(lh.SO_LUONG_CON), 0) AS TONG_TON_KHO,
       ROUND(AVG(lh.GIA_VON), 0) AS GIA_VON_TB,
       sp.GIA_BAN
FROM SAN_PHAM sp
LEFT JOIN LO_HANG lh ON lh.SAN_PHAM_ID = sp.ID
GROUP BY sp.ID, sp.TEN, sp.GIA_BAN
HAVING NVL(SUM(lh.SO_LUONG_CON), 0) > 0
ORDER BY TONG_TON_KHO DESC;
```
*Kết quả thực thi (16 dòng):* `Bơ sáp 034 Tây Nguyên` có `2` lô với tổng tồn kho cao nhất (`73`, giá vốn TB `45500`), tiếp theo là `Dâu tây Đà Lạt giống Nhật` (`2` lô, tồn `65`, giá vốn TB `62500`).

**Truy vấn 5:** Thống kê số lượng đơn hàng, tổng tiền hàng, tổng phí ship, tổng doanh thu và giá trị đơn trung bình theo từng trạng thái đơn hàng.
```sql
SELECT TRANG_THAI,
       COUNT(*) AS SO_DON_HANG,
       SUM(TIEN_HANG) AS TONG_TIEN_HANG,
       SUM(PHI_GIAO_HANG) AS TONG_PHI_SHIP,
       SUM(TONG_TIEN) AS TONG_DOANH_THU,
       ROUND(AVG(TONG_TIEN), 0) AS GIA_TRI_DON_TB
FROM DON_HANG
GROUP BY TRANG_THAI
ORDER BY TONG_DOANH_THU DESC;
```
*Kết quả thực thi (5 nhóm trạng thái):*

| TRANG_THAI | SO_DON_HANG | TONG_TIEN_HANG | TONG_PHI_SHIP | TONG_DOANH_THU | GIA_TRI_DON_TB |
|---|---:|---:|---:|---:|---:|
| `DA_GIAO` | 3 | 805000 | 50000 | 840000 | 280000 |
| `DA_XAC_NHAN` | 2 | 403000 | 45000 | 448000 | 224000 |
| `DANG_GIAO` | 2 | 388000 | 50000 | 438000 | 219000 |
| `CHO_XAC_NHAN` | 1 | 330000 | 0 | 330000 | 330000 |
| `DA_HUY` | 1 | 136000 | 25000 | 161000 | 161000 |

**Truy vấn 6:** Thống kê điểm đánh giá trung bình, thấp nhất, cao nhất của các sản phẩm có điểm trung bình từ 4.5 sao trở lên.
```sql
SELECT sp.ID,
       sp.TEN,
       COUNT(dg.ID) AS LUOT_DANH_GIA,
       ROUND(AVG(dg.SO_SAO), 2) AS SAO_TRUNG_BINH,
       MIN(dg.SO_SAO) AS SAO_THAP_NHAT,
       MAX(dg.SO_SAO) AS SAO_CAO_NHAT
FROM SAN_PHAM sp
JOIN DANH_GIA dg ON dg.SAN_PHAM_ID = sp.ID
GROUP BY sp.ID, sp.TEN
HAVING AVG(dg.SO_SAO) >= 4.5
ORDER BY SAO_TRUNG_BINH DESC, LUOT_DANH_GIA DESC;
```
*Kết quả thực thi (7 dòng):* Có 6 sản phẩm đạt `5` sao tuyệt đối (`Dâu tây Đà Lạt giống Nhật` 2 lượt, `Cà chua bi hữu cơ`, `Bơ sáp 034 Tây Nguyên`, `Nấm hương rừng Sa Pa sấy lạnh`, `Hạt điều rang muối Bình Phước`, `Bưởi da xanh Bến Tre ruột hồng`) và `Gạo ST25 Lúa Tôm Sóc Trăng` đạt `4.5` sao (2 lượt, min 4, max 5).

### 3.4 Truy vấn lồng nhau

**Truy vấn 7 (Scalar Subquery):** Tìm các sản phẩm có giá bán cao hơn giá bán trung bình của toàn bộ sản phẩm.
```sql
SELECT ID, TEN, DON_VI, GIA_BAN,
       ROUND((SELECT AVG(GIA_BAN) FROM SAN_PHAM), 0) AS GIA_TRUNG_BINH
FROM SAN_PHAM
WHERE GIA_BAN > (SELECT AVG(GIA_BAN) FROM SAN_PHAM)
ORDER BY GIA_BAN DESC;
```
*Kết quả thực thi (6 dòng):* Giá trung bình toàn hệ thống là `84063`đ; có 6 sản phẩm cao hơn mức này (`185000`đ đến `89000`đ).

**Truy vấn 8 (Correlated Subquery):** Tìm sản phẩm có giá bán cao nhất trong từng danh mục.
```sql
SELECT sp.ID, sp.TEN, dm.TEN AS DANH_MUC, sp.GIA_BAN
FROM SAN_PHAM sp
JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
WHERE sp.GIA_BAN = (
    SELECT MAX(sp2.GIA_BAN)
    FROM SAN_PHAM sp2
    WHERE sp2.DANH_MUC_ID = sp.DANH_MUC_ID
)
ORDER BY sp.GIA_BAN DESC;
```
*Kết quả thực thi (8 dòng):* Trả về đúng 8 sản phẩm đắt nhất đại diện cho 8 danh mục.

**Truy vấn 9 (`NOT EXISTS`):** Liệt kê các sản phẩm chưa từng xuất hiện trong bất kỳ đơn hàng nào.
```sql
SELECT sp.ID, sp.TEN, sp.GIA_BAN
FROM SAN_PHAM sp
WHERE NOT EXISTS (
    SELECT 1
    FROM CHI_TIET_DON_HANG ct
    WHERE ct.SAN_PHAM_ID = sp.ID
)
ORDER BY sp.ID;
```
*Kết quả thực thi (5 dòng):* Gồm `Cà chua bi hữu cơ`, `Rau cải ngọt VietGAP`, `Cam mật Cao Phong`, `Xoài cát Hòa Lộc chín cây`, `Tỏi cô đơn Lý Sơn loại 1`.

**Truy vấn 10 (`IN` + `GROUP BY` + `HAVING`):** Tìm các khách hàng đã đặt từ 2 đơn hàng hợp lệ trở lên (không tính đơn đã hủy).
```sql
SELECT nd.ID, nd.HO_TEN, nd.EMAIL, nd.SO_DIEN_THOAI
FROM NGUOI_DUNG nd
WHERE nd.ID IN (
    SELECT dh.NGUOI_DUNG_ID
    FROM DON_HANG dh
    WHERE dh.TRANG_THAI <> 'DA_HUY'
    GROUP BY dh.NGUOI_DUNG_ID
    HAVING COUNT(*) >= 2
);
```
*Kết quả thực thi (2 dòng):* `Lê Hoàng Nam` (`khachhang@nongsanxanh.vn`) và `Nguyễn Thị Hương` (`huong.nguyen@gmail.com`).

### 3.5 Truy vấn nâng cao (CTE, Window Function và FEFO)

**Truy vấn 11 (CTE `WITH` + `RANK() OVER`):** Xếp hạng doanh thu của các nhà cung cấp trên các đơn hàng không bị hủy.
```sql
WITH DOANH_THU_NCC AS (
    SELECT ncc.ID,
           ncc.TEN AS NHA_CUNG_CAP,
           SUM(ct.SO_LUONG) AS TONG_SL_BAN,
           SUM(ct.THANH_TIEN) AS DOANH_THU
    FROM NHA_CUNG_CAP ncc
    JOIN SAN_PHAM sp ON sp.NHA_CUNG_CAP_ID = ncc.ID
    JOIN CHI_TIET_DON_HANG ct ON ct.SAN_PHAM_ID = sp.ID
    JOIN DON_HANG dh ON dh.ID = ct.DON_HANG_ID
    WHERE dh.TRANG_THAI <> 'DA_HUY'
    GROUP BY ncc.ID, ncc.TEN
)
SELECT ID,
       NHA_CUNG_CAP,
       TONG_SL_BAN,
       DOANH_THU,
       RANK() OVER (ORDER BY DOANH_THU DESC) AS XEP_HANG
FROM DOANH_THU_NCC;
```
*Kết quả thực thi (6 dòng):* Hạng 1 là `Trang Trại Bơ & Mật Ong Tây Nguyên` (`853000`đ), hạng 2 là `Hợp Tác Xã Lúa Tôm & Trái Cây Miền Tây` (`370000`đ), hạng 3 là `HTX Nông Nghiệp Sạch Đà Lạt` (`335000`đ)...

**Truy vấn 12 (Truy vấn FEFO / Cảnh báo hạn sử dụng):** Liệt kê các lô hàng còn tồn kho sắp hết hạn trong vòng 7 ngày kể từ `2026-12-06` để ưu tiên xuất bán hoặc khuyến mãi.
```sql
SELECT lh.MA_LO,
       sp.TEN AS SAN_PHAM,
       lh.NOI_TRONG,
       lh.NGAY_THU_HOACH,
       lh.NGAY_HET_HAN,
       lh.SO_LUONG_CON,
       (lh.NGAY_HET_HAN - DATE '2026-12-06') AS SO_NGAY_CON_LAI
FROM LO_HANG lh
JOIN SAN_PHAM sp ON sp.ID = lh.SAN_PHAM_ID
WHERE lh.SO_LUONG_CON > 0
  AND lh.NGAY_HET_HAN <= DATE '2026-12-06' + 7
ORDER BY lh.NGAY_HET_HAN ASC;
```
*Kết quả thực thi (8 dòng):* Cảnh báo sớm nhất là `LO-CN-261202` (`Rau cải ngọt VietGAP`, còn 0 ngày) và `LO-DT-261201` (`Dâu tây Đà Lạt giống Nhật`, còn 1 ngày).

---

## CHƯƠNG 4. QUẢN TRỊ CƠ SỞ DỮ LIỆU ORACLE

Các thao tác quản trị được thực hiện qua `SQL*Plus` hoặc `CMD/PowerShell` với quyền quản trị (`SYSDBA`).

### 4.1 Quản lý Instance

#### 4.1.1 Các chế độ khởi động (Start) và tắt (Shutdown) Database
Một Oracle Instance trải qua 3 trạng thái chính khi khởi động:
- **`NOMOUNT`:** Đọc file tham số (`SPFILE`/`PFILE`), cấp phát vùng nhớ SGA và khởi chạy các tiến trình nền (dùng khi tạo DB mới hoặc phục hồi Control File).
- **`MOUNT`:** Mở Control File để xác định cấu trúc vật lý các Datafile và Redo Log nhưng chưa cho người dùng truy cập (dùng để đổi tên/di chuyển Datafile, chuyển chế độ `ARCHIVELOG`, phục hồi).
- **`OPEN`:** Mở toàn bộ Datafile và Online Redo Log, sẵn sàng phục vụ truy vấn và giao dịch.

```sql
-- Tắt cơ sở dữ liệu an toàn (rollback giao dịch chưa commit, ngắt session, checkpoint)
SHUTDOWN IMMEDIATE;

-- Các tùy chọn tắt khác:
-- SHUTDOWN NORMAL;        -- Chờ tất cả user tự ngắt kết nối mới tắt
-- SHUTDOWN TRANSACTIONAL; -- Chờ giao dịch đang chạy hoàn tất rồi tắt
-- SHUTDOWN ABORT;         -- Tắt khẩn cấp (nguy cơ cần instance recovery khi mở lại)

-- Khởi động theo từng bước để kiểm soát
STARTUP NOMOUNT;
ALTER DATABASE MOUNT;
ALTER DATABASE OPEN;

-- Với kiến trúc Multitenant (CDB/PDB), mở Pluggable Database FREEPDB1 và lưu trạng thái:
ALTER PLUGGABLE DATABASE FREEPDB1 OPEN;
ALTER PLUGGABLE DATABASE FREEPDB1 SAVE STATE;

-- Kiểm tra trạng thái Instance và các PDB
SELECT INSTANCE_NAME, STATUS FROM V$INSTANCE;
SHOW PDBS;
```

#### 4.1.2 Chế độ Read Only
Ở chế độ **Read Only**, mọi người dùng chỉ được phép thực hiện thao tác đọc (`SELECT`), toàn bộ lệnh ghi (`INSERT`, `UPDATE`, `DELETE`) đều bị Oracle chặn để bảo vệ dữ liệu tuyệt đối.

```sql
-- Chuyển FREEPDB1 sang chế độ READ ONLY
ALTER PLUGGABLE DATABASE FREEPDB1 CLOSE IMMEDIATE;
ALTER PLUGGABLE DATABASE FREEPDB1 OPEN READ ONLY;

-- Kiểm tra trạng thái mở
SELECT NAME, OPEN_MODE FROM V$PDBS WHERE NAME = 'FREEPDB1';
```

*Kiểm chứng bằng user `RAUCU`:*
```sql
CONNECT raucu/1234@localhost:1521/FREEPDB1;
SELECT COUNT(*) FROM SAN_PHAM; -- Thành công (trả về 16)
DELETE FROM SAN_PHAM WHERE ID = 5;
-- Lỗi xảy ra: ORA-16000: database or pluggable database open for read-only access
```

*Đưa database trở lại chế độ ghi bình thường (`READ WRITE`):*
```sql
CONNECT / AS SYSDBA;
ALTER PLUGGABLE DATABASE FREEPDB1 CLOSE IMMEDIATE;
ALTER PLUGGABLE DATABASE FREEPDB1 OPEN READ WRITE;
```

#### 4.1.3 Chế độ Restricted Session
Chế độ **Restricted Session** giới hạn quyền kết nối, chỉ cho phép các tài khoản có quyền hệ thống `RESTRICTED SESSION` (như `SYS`, `SYSTEM` hoặc user được DBA cấp quyền tạm) đăng nhập để thực hiện bảo trì.

```sql
ALTER SESSION SET CONTAINER = FREEPDB1;

-- Bật chế độ hạn chế phiên
ALTER SYSTEM ENABLE RESTRICTED SESSION;
SELECT LOGINS FROM V$INSTANCE;
```
*Kiểm chứng hành vi:*
- Các phiên của user `RAUCU` đã kết nối từ trước khi bật vẫn có thể tiếp tục `SELECT`.
- Khi mở một kết nối mới bằng `sqlplus raucu/1234@localhost:1521/FREEPDB1`, hệ thống từ chối và báo lỗi **`ORA-01035: ORACLE only available to users with RESTRICTED SESSION privilege`**.
- Nếu muốn cấp quyền tạm thời cho user `RAUCU` truy cập bảo trì: `GRANT RESTRICTED SESSION TO RAUCU;` (sau đó thu hồi bằng `REVOKE RESTRICTED SESSION FROM RAUCU;`).

*Tắt chế độ Restricted Session sau khi bảo trì xong:*
```sql
ALTER SYSTEM DISABLE RESTRICTED SESSION;
```

### 4.2 Quản lý Tablespace và Datafile

#### 4.2.1 Tạo mới, thêm Datafile và thay đổi kích thước
```sql
ALTER SESSION SET CONTAINER = FREEPDB1;

-- Tạo mới một Tablespace thử nghiệm để minh họa quản trị
CREATE TABLESPACE TBS_RAUCU_EXTRA
  DATAFILE 'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU_EXTRA01.DBF'
  SIZE 50M AUTOEXTEND ON NEXT 10M MAXSIZE 500M;

-- Thêm Datafile thứ 2 vào Tablespace khi dữ liệu tăng trưởng
ALTER TABLESPACE TBS_RAUCU_EXTRA
  ADD DATAFILE 'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU_EXTRA02.DBF'
  SIZE 50M AUTOEXTEND OFF;

-- Thay đổi kích thước cứng (RESIZE) của Datafile
ALTER DATABASE DATAFILE
  'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU_EXTRA02.DBF'
  RESIZE 100M;
```

#### 4.2.2 Bật/tắt tự động mở rộng (Autoextend) cho Datafile
```sql
-- Bật tự động mở rộng (tăng mỗi lần 20MB, tối đa 1GB)
ALTER DATABASE DATAFILE
  'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU_EXTRA02.DBF'
  AUTOEXTEND ON NEXT 20M MAXSIZE 1G;

-- Tắt tự động mở rộng để kiểm soát chặt dung lượng ổ đĩa
ALTER DATABASE DATAFILE
  'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU_EXTRA02.DBF'
  AUTOEXTEND OFF;
```

#### 4.2.3 Di chuyển vị trí Datafile và Xóa Tablespace
Từ Oracle 12c trở lên (bao gồm Oracle 26ai Free), lệnh `ALTER DATABASE MOVE DATAFILE` hỗ trợ di chuyển vị trí datafile **trực tuyến (Online)** mà không cần ngắt kết nối hay đưa tablespace về `OFFLINE`:

```sql
-- Di chuyển vị trí Datafile trực tuyến (Online)
ALTER DATABASE MOVE DATAFILE
  'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU_EXTRA02.DBF'
  TO 'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU_EXTRA02_NEW.DBF';

-- Xóa Tablespace thử nghiệm kèm toàn bộ nội dung và xóa file vật lý trên đĩa
DROP TABLESPACE TBS_RAUCU_EXTRA INCLUDING CONTENTS AND DATAFILES;
```

#### 4.2.4 Truy vấn thông tin Tablespace, Datafile và cấu trúc lưu trữ
```sql
ALTER SESSION SET CONTAINER = FREEPDB1;
SET LINESIZE 200 PAGESIZE 100
COL TABLESPACE_NAME FORMAT A20
COL FILE_NAME FORMAT A65

-- 1. Truy vấn thông tin Tablespace và Datafile
SELECT t.TABLESPACE_NAME, t.STATUS, t.CONTENTS,
       f.FILE_NAME, ROUND(f.BYTES/1024/1024, 2) AS SIZE_MB, f.AUTOEXTENSIBLE
FROM DBA_TABLESPACES t
JOIN DBA_DATA_FILES f ON t.TABLESPACE_NAME = f.TABLESPACE_NAME
ORDER BY t.TABLESPACE_NAME;

-- 2. Truy vấn dung lượng trống còn lại của Tablespace
SELECT TABLESPACE_NAME, ROUND(SUM(BYTES)/1024/1024, 2) AS FREE_MB
FROM DBA_FREE_SPACE
GROUP BY TABLESPACE_NAME;

-- 3. Truy vấn thông tin Segment và Extent của các bảng thuộc user RAUCU
SELECT SEGMENT_NAME, SEGMENT_TYPE, TABLESPACE_NAME,
       ROUND(BYTES/1024, 2) AS SIZE_KB, EXTENTS
FROM DBA_SEGMENTS
WHERE OWNER = 'RAUCU'
ORDER BY SEGMENT_NAME;
```

#### 4.2.5 Khôi phục Datafile bị mất
Khi một datafile vật lý bị xóa nhầm hoặc hỏng trên đĩa, tùy vào chế độ hoạt động của cơ sở dữ liệu mà DBA xử lý theo 2 phương án:

- **Phương án 1: Database chạy ở chế độ `ARCHIVELOG` (có bản sao lưu RMAN):**
  ```sql
  -- 1. Đưa Datafile bị mất về OFFLINE
  ALTER DATABASE DATAFILE 'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU01.DBF' OFFLINE;
  ```
  ```text
  -- 2. Dùng RMAN khôi phục file từ bản backup và chạy lại Redo Log
  RMAN> RESTORE DATAFILE 'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU01.DBF';
  RMAN> RECOVER DATAFILE 'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU01.DBF';
  ```
  ```sql
  -- 3. Đưa Datafile hoạt động trở lại
  ALTER DATABASE DATAFILE 'D:\Program\x64\oracle\26ai\oradata\FREE\FREEPDB1\TBS_RAUCU01.DBF' ONLINE;
  ```

- **Phương án 2: Database chạy ở chế độ `NOARCHIVELOG` (lỗi `ORA-01157` / `ORA-01110` thực tế đã xử lý trên hệ thống):**
  Khi khởi động nếu datafile không thuộc `SYSTEM` bị xóa mất trên đĩa, Oracle sẽ dừng ở trạng thái `MOUNT` và báo lỗi `ORA-01157: cannot identify/lock data file ...`. Để khắc phục và mở lại CSDL:
  ```sql
  -- 1. Tại trạng thái MOUNT, đánh dấu OFFLINE DROP cho datafile bị mất
  ALTER DATABASE DATAFILE 'D:\DUONG_DAN\FILE_BI_MAT.DBF' OFFLINE DROP;

  -- 2. Mở lại CDB và Pluggable Database FREEPDB1
  ALTER DATABASE OPEN;
  ALTER PLUGGABLE DATABASE FREEPDB1 OPEN;

  -- 3. Xóa tablespace hỏng, tạo lại tablespace mới TBS_RAUCU và khôi phục lại dữ liệu từ bản backup Data Pump (RAUCU.DMP)
  DROP TABLESPACE TB_CU INCLUDING CONTENTS AND DATAFILES;
  ```

### 4.3 Quản trị người dùng, phân quyền và chức danh (Role)

#### 4.3.1 Quản lý người dùng (User)
```sql
ALTER SESSION SET CONTAINER = FREEPDB1;

-- Tạo người dùng mới gắn vào tablespace TBS_RAUCU với hạn mức dung lượng
CREATE USER NV_KHO IDENTIFIED BY "Kho@2026"
  DEFAULT TABLESPACE TBS_RAUCU
  QUOTA 50M ON TBS_RAUCU;

-- Đổi mật khẩu người dùng
ALTER USER NV_KHO IDENTIFIED BY "KhoNew@2026";

-- Khóa (Lock) và Mở khóa (Unlock) tài khoản
ALTER USER NV_KHO ACCOUNT LOCK;
ALTER USER NV_KHO ACCOUNT UNLOCK;
```

#### 4.3.2 Phân quyền hệ thống và quyền đối tượng (Grant / Revoke)
```sql
-- Cấp quyền hệ thống
GRANT CREATE SESSION, CREATE VIEW TO NV_KHO;

-- Cấp quyền đối tượng trên các bảng của schema RAUCU
GRANT SELECT, INSERT, UPDATE ON RAUCU.LO_HANG TO NV_KHO;
GRANT SELECT ON RAUCU.SAN_PHAM TO NV_KHO;

-- Thu hồi quyền khi không còn nhu cầu
REVOKE UPDATE ON RAUCU.LO_HANG FROM NV_KHO;
```

#### 4.3.3 Tạo Role và phân quyền theo chức danh
Để quản lý phân quyền tập trung theo từng bộ phận nghiệp vụ của website bán nông sản, ta tạo các **Role (Chức danh)** tương ứng:

```sql
-- 1. Tạo các Role theo chức danh nghiệp vụ
CREATE ROLE ROLE_NHAN_VIEN_KHO;
CREATE ROLE ROLE_KE_TOAN;

-- 2. Cấp quyền cho từng Role
GRANT CREATE SESSION TO ROLE_NHAN_VIEN_KHO;
GRANT SELECT, INSERT, UPDATE ON RAUCU.LO_HANG TO ROLE_NHAN_VIEN_KHO;
GRANT SELECT ON RAUCU.SAN_PHAM TO ROLE_NHAN_VIEN_KHO;
GRANT SELECT ON RAUCU.NHA_CUNG_CAP TO ROLE_NHAN_VIEN_KHO;

GRANT CREATE SESSION TO ROLE_KE_TOAN;
GRANT SELECT ON RAUCU.DON_HANG TO ROLE_KE_TOAN;
GRANT SELECT ON RAUCU.CHI_TIET_DON_HANG TO ROLE_KE_TOAN;
GRANT SELECT ON RAUCU.THANH_TOAN TO ROLE_KE_TOAN;

-- 3. Gán Role cho tài khoản nhân viên
GRANT ROLE_NHAN_VIEN_KHO TO NV_KHO;

-- 4. Kiểm tra danh sách Role và quyền đã cấp
SELECT GRANTEE, GRANTED_ROLE FROM DBA_ROLE_PRIVS WHERE GRANTEE = 'NV_KHO';
SELECT GRANTEE, TABLE_NAME, PRIVILEGE FROM DBA_TAB_PRIVS WHERE GRANTEE = 'ROLE_NHAN_VIEN_KHO';
```

### 4.4 Minh họa Export / Import một Schema (Oracle Data Pump)

Công cụ **Oracle Data Pump (`expdp` / `impdp`)** cho phép sao lưu và khôi phục trọn vẹn toàn bộ schema `RAUCU` (cả cấu trúc bảng, khóa, `IDENTITY`, ràng buộc lẫn toàn bộ dữ liệu) ra tệp nhị phân `.dmp` tốc độ cao, tránh hoàn toàn các lỗi định dạng ngày tháng hoặc trùng lặp đối tượng khi import bằng file `.sql`.

**Bước 1: Tạo đối tượng `DIRECTORY` trong `FREEPDB1` (chạy bằng `SYSDBA`):**
```sql
ALTER SESSION SET CONTAINER = FREEPDB1;
CREATE OR REPLACE DIRECTORY RAUCU_BACKUP_DIR AS 'D:\UTC\Oracle\ban_nong_san_on\oracle-data';
GRANT READ, WRITE ON DIRECTORY RAUCU_BACKUP_DIR TO RAUCU;
```

**Bước 2: Export toàn bộ schema `RAUCU` ra file `RAUCU.DMP` (chạy ở PowerShell/CMD):**
```powershell
expdp raucu/1234@localhost:1521/FREEPDB1 SCHEMAS=RAUCU DIRECTORY=RAUCU_BACKUP_DIR DUMPFILE=RAUCU.DMP LOGFILE=raucu_export.log REUSE_DUMPFILES=YES
```
*Kết quả thực tế (`oracle-data/raucu_export.log`):* Xuất đầy đủ 14/14 bảng (16 bản ghi `SAN_PHAM`, 18 bản ghi `LO_HANG`, 14 bản ghi `CHI_TIET_DON_HANG`, ...) và kết thúc với thông báo `Job "RAUCU"."SYS_EXPORT_SCHEMA_01" successfully completed`.

**Bước 3: Import (Restore) schema từ file `RAUCU.DMP`:**
```powershell
# Trường hợp 1: Khôi phục trực tiếp vào schema RAUCU hiện tại
impdp raucu/1234@localhost:1521/FREEPDB1 DIRECTORY=RAUCU_BACKUP_DIR DUMPFILE=RAUCU.DMP SCHEMAS=RAUCU TABLE_EXISTS_ACTION=REPLACE LOGFILE=raucu_import.log

# Trường hợp 2: Khôi phục sang một User mới và Tablespace mới khác
impdp system/<mat_khau>@localhost:1521/FREEPDB1 DIRECTORY=RAUCU_BACKUP_DIR DUMPFILE=RAUCU.DMP REMAP_SCHEMA=RAUCU:USER_MOI REMAP_TABLESPACE=TBS_RAUCU:TABLESPACE_MOI LOGFILE=raucu_import.log
```

---

## CHƯƠNG 5. XÂY DỰNG ỨNG DỤNG WEB MINH HỌA KẾT NỐI ORACLE

### 5.1 Môi trường phát triển và kiến trúc hệ thống

Ứng dụng web minh họa **Nông Sản Xanh** được phát triển bằng ngôn ngữ **PHP** kết nối trực tiếp đến cơ sở dữ liệu **Oracle AI Database 26ai Free (`FREEPDB1`, user `RAUCU`)** thông qua extension **`PDO_ODBC`** và ODBC driver **`Oracle in OraDB23Home1`**.

**Kiến trúc thư mục chính của website:**
- `index.php`: Điểm vào chính của hệ thống.
- `config/database.php`: Khai báo thông số kết nối `FREEPDB1`, hàm khởi tạo kết nối `db()`, hàm lấy khóa tự tăng từ `USER_TAB_IDENTITY_COLS` (`db_last_insert_id()`) và hàm quản lý giao dịch `db_transaction()`.
- `includes/`:
  - `bootstrap.php`: Quản lý session, bảo vệ CSRF, xử lý tải ảnh sản phẩm về thư mục `uploads/products/`.
  - `cart_service.php`: Đồng bộ giỏ hàng phiên khách và tài khoản trên `GIO_HANG`, `CHI_TIET_GIO_HANG`.
  - `header.php`, `footer.php`: Giao diện khung chung của cửa hàng.
- `catalog/`:
  - `index.php`: Trang cửa hàng hiển thị danh sách sản phẩm, lọc danh mục, tìm kiếm và sắp xếp.
  - `product.php`: Trang chi tiết sản phẩm, bộ sưu tập ảnh (`ANH_SAN_PHAM`), đánh giá (`DANH_GIA`).
  - `partner.php`: Trang thông tin nhà cung cấp (`NHA_CUNG_CAP`).
- `auth/`: Đăng nhập (`login.php`), đăng ký (`register.php`), đăng xuất (`logout.php`).
- `cart/`: Hiển thị giỏ hàng (`index.php`) và xử lý thêm/sửa/xóa sản phẩm (`action.php`).
- `checkout/index.php`: Xử lý đặt hàng, chọn hoặc nhập mới địa chỉ giao (`DIA_CHI`), tạo đồng bộ bản ghi `DON_HANG`, `CHI_TIET_DON_HANG`, `THANH_TOAN`, `VAN_CHUYEN`.
- `orders/index.php`: Theo dõi đơn hàng của khách hàng và hủy đơn ở trạng thái chờ xác nhận.
- `profile/index.php`: Cập nhật thông tin tài khoản và sổ địa chỉ.
- `admin/`: Phân hệ quản trị (`overview`, `orders`, `products`, `categories`, `users`, `reports`) sử dụng `FOR UPDATE` và transaction để đảm bảo an toàn dữ liệu khi nhiều người cùng thao tác.

### 5.2 Cơ chế kết nối và giao dịch Oracle qua PDO_ODBC

Trích đoạn mã nguồn kết nối trong `config/database.php`:

```php
define('DB_DRIVER', 'Oracle in OraDB23Home1');
define('DB_HOST', 'localhost');
define('DB_PORT', '1521');
define('DB_SERVICE', 'FREEPDB1');
define('DB_USER', 'raucu');
define('DB_PASS', '1234');

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    putenv('NLS_LANG=AMERICAN_AMERICA.AL32UTF8');
    $_ENV['NLS_LANG'] = 'AMERICAN_AMERICA.AL32UTF8';

    $dbq = sprintf('//%s:%s/%s', DB_HOST, DB_PORT, DB_SERVICE);
    $dsn = sprintf('odbc:Driver={%s};Dbq=%s;Uid=%s;Pwd=%s;', DB_DRIVER, $dbq, DB_USER, DB_PASS);

    $pdo = new PDO($dsn, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_CASE               => PDO::CASE_UPPER,
    ]);

    $pdo->exec("ALTER SESSION SET NLS_DATE_FORMAT = 'YYYY-MM-DD'");
    $pdo->exec("ALTER SESSION SET NLS_TIMESTAMP_FORMAT = 'YYYY-MM-DD HH24:MI:SS'");
    return $pdo;
}
```

### 5.3 Chi tiết triển khai các chức năng chính

1. **Hiển thị danh sách, lọc và tìm kiếm sản phẩm (`catalog/index.php`):**
   Truy vấn kết hợp `SAN_PHAM`, `DANH_MUC`, `ANH_SAN_PHAM` và `DANH_GIA`, hỗ trợ tìm kiếm không phân biệt hoa thường bằng `LOWER(...) LIKE ...`, lọc theo danh mục và sắp xếp theo giá bán, điểm đánh giá hoặc ngày tạo mới nhất.
   *(Chèn Hình 5.1: Giao diện trang chủ cửa hàng Nông Sản Xanh)*

2. **Chi tiết sản phẩm và Đánh giá (`catalog/product.php`):**
   Hiển thị thông tin chi tiết nông sản, ảnh đại diện và ảnh phụ từ thư mục local `uploads/products/`, thông tin chứng nhận và bình luận đánh giá sao từ khách hàng.
   *(Chèn Hình 5.2: Giao diện chi tiết sản phẩm và đánh giá)*

3. **Giỏ hàng và Đặt hàng giao dịch (`cart/`, `checkout/index.php`, `orders/index.php`):**
   Cho phép khách hàng thêm/sửa/xóa mặt hàng trong giỏ hàng; khi đặt hàng (`checkout/index.php`) toàn bộ thao tác tạo `DON_HANG`, `CHI_TIET_DON_HANG`, `THANH_TOAN`, `VAN_CHUYEN` và xóa giỏ hàng được bọc trong `db_transaction()` (tự động `COMMIT` khi thành công hoặc `ROLLBACK` khi có lỗi). Khách hàng có thể theo dõi trạng thái đơn và hủy đơn ở trạng thái `CHO_XAC_NHAN`.
   *(Chèn Hình 5.3: Giao diện giỏ hàng và thanh toán đơn hàng)*

4. **Quản trị hệ thống (`admin/index.php` & `admin/pages/`):**
   Quản trị viên (`QUAN_TRI`) thực hiện đầy đủ các thao tác thêm, sửa, xóa sản phẩm (`products.php`), danh mục (`categories.php`), người dùng (`users.php`), cập nhật trạng thái đơn hàng – thanh toán – vận chuyển (`orders.php`) và xem báo cáo thống kê tổng quan (`overview.php`, `reports.php`).
   *(Chèn Hình 5.4: Giao diện trang quản trị sản phẩm và đơn hàng)*

---

## KẾT LUẬN VÀ KIẾN NGHỊ

### Kết quả đạt được
Qua thời gian nghiên cứu và thực hiện đề tài **"Xây dựng cơ sở dữ liệu hệ thống website bán hàng nông sản online"**, nhóm đã hoàn thành toàn diện các yêu cầu của học phần Công nghệ Oracle:
- Thiết kế hoàn chỉnh mô hình thực thể – liên kết (ERD) gồm **14 thực thể**, **14 khóa chính**, **19 khóa ngoại** và hệ thống ràng buộc toàn vẹn chặt chẽ.
- Triển khai cơ sở dữ liệu độc lập trên user mới **`RAUCU`** và tablespace mới **`TBS_RAUCU`** tại `FREEPDB1`, nhập dữ liệu mẫu đầy đủ cho tất cả 14 bảng (mỗi bảng từ 6 đến 18 bản ghi, đạt và vượt mức tối thiểu 5 bản ghi/bảng).
- Thiết kế và kiểm thử thành công **12 câu truy vấn SQL** (cơ bản, JOIN nhiều bảng, gom nhóm, hàm thống kê, truy vấn lồng nhau, CTE, Window Function và truy vấn cảnh báo hạn sử dụng lô hàng).
- Thực hành đầy đủ các nghiệp vụ quản trị Oracle: quản lý các chế độ Instance, quản lý Tablespace/Datafile và khôi phục datafile bị mất, quản trị User/Role, và sao lưu – phục hồi schema bằng Oracle Data Pump (`RAUCU.DMP`).
- Xây dựng website PHP kết nối trực tiếp đến Oracle qua `PDO_ODBC` để minh họa trọn vẹn luồng nghiệp vụ mua hàng và quản trị.

### Tồn tại
- Website minh họa hiện chủ yếu thao tác SQL trực tiếp từ phía PHP, chưa chuyển toàn bộ các xử lý nghiệp vụ phức tạp (như tính toán đơn hàng tự động hoặc ghi nhật ký biến động lô hàng) thành Stored Procedure/Trigger chuyên sâu trong Oracle.
- Chức năng thanh toán trực tuyến mới dừng ở mức mô phỏng trạng thái giao dịch trong bảng `THANH_TOAN`, chưa tích hợp cổng thanh toán thực tế.

### Hướng phát triển
- Xây dựng thêm các **PL/SQL Package, Stored Procedure, Function và Trigger** trong schema `RAUCU` để tự động hóa kiểm soát tồn kho lô hàng và kiểm toán thay đổi dữ liệu.
- Thiết lập lịch sao lưu tự động định kỳ kết hợp chế độ `ARCHIVELOG` và RMAN để tăng mức độ an toàn dữ liệu khi triển khai thực tế.
- Nâng cấp giao diện và tích hợp mã QR truy xuất nguồn gốc từng lô thu hoạch (`LO_HANG.MA_LO`) cho người tiêu dùng.

---

## LỜI CẢM ƠN

Lời đầu tiên, nhóm chúng em xin gửi lời cảm ơn chân thành và sâu sắc nhất tới **Giảng viên hướng dẫn** cùng các thầy cô trong **Khoa Công nghệ Thông tin – Trường Đại học Giao thông Vận tải** đã tận tình giảng dạy, truyền đạt những kiến thức nền tảng và kinh nghiệm thực tiễn quý báu về hệ quản trị cơ sở dữ liệu Oracle trong suốt quá trình học tập môn học.

Trong quá trình thực hiện bài tập lớn và hoàn thiện báo cáo, dù nhóm đã nỗ lực tìm hiểu, thực hành kiểm chứng kỹ lưỡng từng câu lệnh và chức năng trên hệ thống, song do thời gian và kinh nghiệm thực tế còn hạn chế nên khó tránh khỏi những thiếu sót. Nhóm rất mong nhận được những ý kiến đóng góp, nhận xét của thầy cô để chúng em hoàn thiện kiến thức và kỹ năng chuyên môn tốt hơn trong các dự án tiếp theo.

*Chúng em xin chân thành cảm ơn!*

---

## TÀI LIỆU THAM KHẢO

1. Slide và bài giảng học phần **Công nghệ Oracle / Hệ quản trị Cơ sở dữ liệu Oracle** – Khoa Công nghệ Thông tin, Trường Đại học Giao thông Vận tải.
2. Oracle Corporation, *Oracle AI Database 26ai Free Documentation – Database Administrator's Guide & SQL Language Reference* (https://docs.oracle.com).
3. Oracle Corporation, *Oracle Database Utilities – Data Pump Export (`expdp`) and Import (`impdp`)*.
4. PHP Documentation, *PDO_ODBC – ODBC and DB2 Functions* (https://www.php.net/manual/en/ref.pdo-odbc.php).
