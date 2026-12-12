DELETE FROM DANH_GIA;
DELETE FROM VAN_CHUYEN;
DELETE FROM THANH_TOAN;
DELETE FROM CHI_TIET_DON_HANG;
DELETE FROM DON_HANG;
DELETE FROM CHI_TIET_GIO_HANG;
DELETE FROM GIO_HANG;
DELETE FROM LO_HANG;
DELETE FROM ANH_SAN_PHAM;
DELETE FROM SAN_PHAM;
DELETE FROM DIA_CHI;
DELETE FROM NHA_CUNG_CAP;
DELETE FROM DANH_MUC;
DELETE FROM NGUOI_DUNG;

COMMIT;
-- 1. NHẬP DỮ LIỆU NGUOI_DUNG (10 bản ghi)
--===========================================================================
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(1, 'Quản trị Nông Sản Xanh', 'admin@nongsanxanh.vn', '0901000111', '$2y$10$2.2ZtR1cPnu3PI/bIPLQKOK87yLp7JDZyUO7/pSt6NWZvU3gsCvr6', 'QUAN_TRI', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(2, 'Nguyễn Văn Minh (HTX Đà Lạt)', 'dalatfarm@nongsanxanh.vn', '0912345678', '$2y$10$WBntkDDPHqaYYdzPPT/Kku0jTa5BV/LLviSVDhEts/LA6.2JqgUUm', 'NHA_CUNG_CAP', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(3, 'Trần Thị Thu Hà (Mộc Châu)', 'mocchaufarm@nongsanxanh.vn', '0912345679', '$2y$10$WBntkDDPHqaYYdzPPT/Kku0jTa5BV/LLviSVDhEts/LA6.2JqgUUm', 'NHA_CUNG_CAP', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(4, 'Phạm Quốc Bảo (Bến Tre)', 'bentreorchard@nongsanxanh.vn', '0912345680', '$2y$10$WBntkDDPHqaYYdzPPT/Kku0jTa5BV/LLviSVDhEts/LA6.2JqgUUm', 'NHA_CUNG_CAP', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(5, 'Lê Minh Tuấn (Đắk Lắk)', 'taynguyenagri@nongsanxanh.vn', '0912345681', '$2y$10$WBntkDDPHqaYYdzPPT/Kku0jTa5BV/LLviSVDhEts/LA6.2JqgUUm', 'NHA_CUNG_CAP', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(6, 'Vũ Thị Lan Anh (Hòa Bình)', 'hoabinhcitrus@nongsanxanh.vn', '0912345682', '$2y$10$WBntkDDPHqaYYdzPPT/Kku0jTa5BV/LLviSVDhEts/LA6.2JqgUUm', 'NHA_CUNG_CAP', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(7, 'Đặng Hữu Phước (Tiền Giang)', 'tiengiangfruit@nongsanxanh.vn', '0912345683', '$2y$10$WBntkDDPHqaYYdzPPT/Kku0jTa5BV/LLviSVDhEts/LA6.2JqgUUm', 'NHA_CUNG_CAP', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(8, 'Lê Hoàng Nam', 'khachhang@nongsanxanh.vn', '0909888777', '$2y$10$v6G.m5d5tHfwwA2Fkj7TBu9.szOOeKMQ0C7CmHN/ZFzmqQpO518/i', 'KHACH_HANG', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(9, 'Nguyễn Thị Hương', 'huong.nguyen@gmail.com', '0903224466', '$2y$10$v6G.m5d5tHfwwA2Fkj7TBu9.szOOeKMQ0C7CmHN/ZFzmqQpO518/i', 'KHACH_HANG', 'HOAT_DONG');
INSERT INTO NGUOI_DUNG (ID, HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI) VALUES
(10, 'Trịnh Quang Huy', 'huy.trinh@gmail.com', '0905112233', '$2y$10$v6G.m5d5tHfwwA2Fkj7TBu9.szOOeKMQ0C7CmHN/ZFzmqQpO518/i', 'KHACH_HANG', 'HOAT_DONG');


--===========================================================================
-- 2. NHẬP DỮ LIỆU DANH_MUC (8 bản ghi) 
--===========================================================================

-- NHẬP DỮ LIỆU DANH_MUC (8 bản ghi)

INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA)VALUES 
(1, NULL, 'Rau củ hữu cơ','Rau xanh, củ quả thu hoạch trong ngày đạt chuẩn VietGAP và hữu cơ');
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA)VALUES 
(2, NULL, 'Trái cây tươi','Trái cây chín cây tự nhiên từ Đà Lạt, Tây Nguyên và ĐBSCL');
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA)VALUES 
(3, NULL, 'Nông sản khô và Hạt','Các loại hạt dinh dưỡng, đậu đỗ và nông sản sấy tự nhiên');
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA)VALUES 
(4, NULL, 'Gia vị và Thảo mộc','Gừng, nghệ, sả, tỏi và các loại rau thơm canh tác sạch');
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA)VALUES 
(5, NULL, 'Gạo và Ngũ cốc sạch','Gạo hữu cơ, gạo ST25 và các loại ngũ cốc nguyên cám');
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA)VALUES 
(6, 1, 'Rau ăn lá hữu cơ','Các loại rau cải, xà lách, cải xoăn trồng nhà lưới không thuốc trừ sâu');
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA)VALUES 
(7, 1, 'Củ quả Đà Lạt','Khoai tây, cà rốt, củ dền, bí đỏ trồng vùng cao nguyên');
INSERT INTO DANH_MUC (ID, DANH_MUC_CHA_ID, TEN, MO_TA)VALUES 
(8, 2, 'Trái cây nhiệt đới','Bưởi da xanh, xoài cát, bơ sáp đặc sản các vùng miền');
COMMIT;
COMMIT;

--===========================================================================
-- 3. NHẬP DỮ LIỆU NHA_CUNG_CAP (6 bản ghi) 
--===========================================================================

INSERT INTO NHA_CUNG_CAP (ID, NGUOI_DUNG_ID, TEN, SO_DIEN_THOAI, DIA_CHI, MO_TA, CHUNG_NHAN, TRANG_THAI) VALUES
(1, 2, 'HTX Nông Nghiệp Sạch Đà Lạt', '02633888999', 'Phường 7, TP. Đà Lạt, Lâm Đồng', 'Canh tác rau củ quả ôn đới nhà kính đạt chuẩn VietGAP vs hữu cơ.', 'VietGAP, OCOP 4 sao', 'HOAT_DONG');
INSERT INTO NHA_CUNG_CAP (ID, NGUOI_DUNG_ID, TEN, SO_DIEN_THOAI, DIA_CHI, MO_TA, CHUNG_NHAN, TRANG_THAI) VALUES
(2, 3, 'HTX Rau An Toàn Mộc Châu', '02123866999', 'Thị trấn Nông trường Mộc Châu, Sơn La', 'Chuyên rau ăn lá ôn đới và củ gia vị vùng cao nguyên Mộc Châu.', 'VietGAP, OCOP 4 sao', 'HOAT_DONG');
INSERT INTO NHA_CUNG_CAP (ID, NGUOI_DUNG_ID, TEN, SO_DIEN_THOAI, DIA_CHI, MO_TA, CHUNG_NHAN, TRANG_THAI) VALUES
(3, 4, 'Nhà Vườn Bưởi Da Xanh Bến Tre', '02753822111', 'Huyện Châu Thành, Bến Tre', 'Chuyên canh bưởi da xanh ruột hồng xuất khẩu và dừa xiêm hữu cơ.', 'GlobalGAP, VietGAP', 'HOAT_DONG');
INSERT INTO NHA_CUNG_CAP (ID, NGUOI_DUNG_ID, TEN, SO_DIEN_THOAI, DIA_CHI, MO_TA, CHUNG_NHAN, TRANG_THAI) VALUES
(4, 5, 'Nông Trại Hữu Cơ Tây Nguyên', '02623855444', 'TP. Buôn Ma Thuột, Đắk Lắk', 'Cung cấp bơ sáp 034, mắc ca và hồ tiêu hữu cơ vùng đất đỏ bazan.', 'USDA Organic, VietGAP', 'HOAT_DONG');
INSERT INTO NHA_CUNG_CAP (ID, NGUOI_DUNG_ID, TEN, SO_DIEN_THOAI, DIA_CHI, MO_TA, CHUNG_NHAN, TRANG_THAI) VALUES
(5, 6, 'HTX Cam Cao Phong Hòa Bình', '02183844333', 'Thị trấn Cao Phong, Hòa Bình', 'Trồng cam lòng vàng, cam canh theo quy trình sinh học an toàn.', 'VietGAP, Chỉ dẫn địa lý', 'HOAT_DONG');
INSERT INTO NHA_CUNG_CAP (ID, NGUOI_DUNG_ID, TEN, SO_DIEN_THOAI, DIA_CHI, MO_TA, CHUNG_NHAN, TRANG_THAI) VALUES
(6, 7, 'Vườn Trái Cây Cái Bè Tiền Giang', '02733899777', 'Huyện Cái Bè, Tiền Giang', 'Chuyên xoài cát Hòa Lộc, vú sữa Lò Rèn và sầu riêng Ri6 chín cây.', 'VietGAP, OCOP 4 sao', 'HOAT_DONG');

--===========================================================================
-- 4. NHẬP DỮ LIỆU SAN_PHAM (16 bản ghi) VÀ ANH_SAN_PHAM (16 bản ghi)
--===========================================================================

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(1, 6, 1, 'Xà lách Carol thủy canh Đà Lạt',
'Xà lách giòn ngọt, trồng hệ thống thủy canh tuần hoàn không dư lượng.',
'túi 500g', 28000, 100, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(1, 1, 'uploads/products/product-01.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(2, 6, 2, 'Cải bó xôi hữu cơ Mộc Châu',
'Rau chân vịt giàu sắt và vitamin, thu hoạch sáng sớm tại Mộc Châu.',
'túi 500g', 32000, 80, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(2, 2, 'uploads/products/product-02.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(3, 6, 1, 'Cải xoăn Kale lá xoăn Đà Lạt',
'Cải Kale hữu cơ chuyên dùng làm sinh tố xanh và salad.',
'túi 300g', 35000, 60, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(3, 3, 'uploads/products/product-03.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(4, 7, 1, 'Cà rốt baby hữu cơ Đà Lạt',
'Cà rốt củ nhỏ ngọt thanh, giòn, có thể ăn sống hoặc hấp.',
'túi 500g', 26000, 120, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(4, 4, 'uploads/products/product-04.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(5, 2, 1, 'Dâu tây Đà Lạt giống Nhật',
'Dâu tây chín mọng trồng giá thể sạch trong nhà kính Đà Lạt.',
'hộp 500g', 89000, 50, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(5, 5, 'uploads/products/product-05.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(6, 7, 1, 'Khoai tây vàng Đà Lạt loại 1',
'Khoai tây ruột vàng bở thơm, vỏ mỏng, thu hoạch trực tiếp tại vườn.',
'túi 1kg', 34000, 150, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(6, 6, 'uploads/products/product-06.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(7, 1, 2, 'Bắp cải trái tim Mộc Châu',
'Bắp cải cuộn chặt, lá mềm ngọt tự nhiên, không thuốc bảo vệ thực vật.',
'cái ~800g', 24000, 90, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(7, 7, 'uploads/products/product-07.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(8, 8, 3, 'Bưởi da xanh ruột hồng Bến Tre',
'Bưởi da xanh tuyển chọn quả từ 1.4kg đến 1.7kg, tép hồng mọng nước.',
'quả ~1.5kg', 65000, 100, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(8, 8, 'uploads/products/product-08.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(9, 8, 4, 'Bơ sáp 034 Đắk Lắk loại tuyển',
'Bơ sáp dẻo quánh, hạt nhỏ, cơm vàng béo ngậy đặc sản Tây Nguyên.',
'kg', 58000, 85, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(9, 9, 'uploads/products/product-09.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(10, 8, 6, 'Xoài cát Hòa Lộc Cái Bè',
'Xoài chín cây tự nhiên, hương thơm đặc trưng, vị ngọt đậm.',
'kg', 72000, 120, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(10, 10, 'uploads/products/product-10.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(11, 2, 5, 'Cam lòng vàng Cao Phong Hòa Bình',
'Cam mọng nước, vị ngọt thanh hòa quyện chút chua nhẹ đặc trưng.',
'kg', 42000, 200, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(11, 11, 'uploads/products/product-11.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(12, 3, 4, 'Hạt mắc ca Đắk Lắk nứt vỏ sấy lạnh',
'Hạt mắc ca nguyên hạt size đại, sấy lạnh giữ trọn dưỡng chất.',
'hộp 500g', 145000, 60, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(12, 12, 'uploads/products/product-12.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(13, 3, 4, 'Hạt điều rang muối Bình Phước',
'Hạt điều loại A còn vỏ lụa, rang củi truyền thống giòn bùi.',
'hộp 500g', 135000, 75, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(13, 13, 'uploads/products/product-13.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(14, 4, 2, 'Gừng sẻ hữu cơ Mộc Châu',
'Gừng củ nhỏ, cay nồng và thơm đậm, trồng tự nhiên trên đất đồi.',
'túi 500g', 25000, 110, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(14, 14, 'uploads/products/product-14.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(15, 4, 4, 'Nghệ đỏ hữu cơ Tây Nguyên',
'Củ nghệ đỏ hàm lượng curcumin cao, thu hoạch đủ tuổi.',
'túi 500g', 29000, 95, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(15, 15, 'uploads/products/product-15.jpg', 'Y');

INSERT INTO SAN_PHAM(ID, DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TON_KHO, TRANG_THAI)VALUES
(16, 5, 6, 'Gạo ST25 hữu cơ Sóc Trăng',
'Gạo thơm đặc sản hạt dài, cơm dẻo mềm và ngọt hậu.',
'túi 5kg', 185000, 150, 'DANG_BAN');

INSERT INTO ANH_SAN_PHAM (ID, SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN)VALUES 
(16, 16, 'uploads/products/product-16.jpg', 'Y');

COMMIT;


--===========================================================================
-- 5. NHẬP DỮ LIỆU LO_HANG (18 bản ghi)
--===========================================================================
-- NHẬP DỮ LIỆU DIA_CHI (10 bản ghi)

INSERT INTO DIA_CHI(ID, NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)VALUES
(1, 1, 'Quản trị Nông Sản Xanh', '0901000111','Hà Nội', 'Cầu Giấy', 'Dịch Vọng', 'Số 25, đường Cầu Giấy', 'Y');

INSERT INTO DIA_CHI(ID, NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)VALUES
(2, 2, 'Nguyễn Văn Minh', '0912345678','Lâm Đồng', 'Đà Lạt', 'Phường 7', 'Số 45, đường Ankroet', 'Y');

INSERT INTO DIA_CHI(ID, NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)VALUES
(3, 3, 'Trần Thị Thu Hà', '0912345679','Sơn La', 'Mộc Châu', 'Đông Sang', 'Số 18, bản Áng', 'Y');

INSERT INTO DIA_CHI(ID, NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)VALUES
(4, 4, 'Phạm Quốc Bảo', '0912345680','Bến Tre', 'Châu Thành', 'Phú Túc', 'Số 32, ấp Phú Hòa', 'Y');

INSERT INTO DIA_CHI(ID, NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)VALUES
(5, 5, 'Lê Minh Tuấn', '0912345681','Đắk Lắk', 'Buôn Ma Thuột', 'Tân Lập', 'Số 68, đường Nguyễn Văn Cừ', 'Y');

INSERT INTO DIA_CHI(ID, NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)VALUES
(6, 6, 'Vũ Thị Lan Anh', '0912345682','Hòa Bình', 'Cao Phong', 'Tây Phong', 'Số 15, xóm Mới', 'Y');

INSERT INTO DIA_CHI(ID, NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)VALUES
(7, 7, 'Đặng Hữu Phước', '0912345683','Tiền Giang', 'Cái Bè', 'Hòa Hưng', 'Số 28, ấp Hòa Phúc', 'Y');

INSERT INTO DIA_CHI(ID, NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)VALUES
(8, 8, 'Lê Hoàng Nam', '0909888777','Hà Nội', 'Thanh Xuân', 'Nhân Chính', 'Số 56, đường Nguyễn Tuân', 'Y');

INSERT INTO DIA_CHI(ID, NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)VALUES
(9, 9, 'Nguyễn Thị Hương', '0903224466','Hà Nội', 'Hà Đông', 'Mộ Lao', 'Số 24, đường Nguyễn Văn Lộc', 'Y');

INSERT INTO DIA_CHI(ID, NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)VALUES
(10, 10, 'Trịnh Quang Huy', '0905112233','Hà Nội', 'Hoàng Mai', 'Định Công', 'Số 38, đường Định Công', 'Y');

COMMIT;
--===========================================================================
-- 6. NHẬP DỮ LIỆU DIA_CHI (10 bản ghi)
--===========================================================================

--===========================================================================
-- 6. ĐỒNG BỘ LẠI IDENTITY SEQUENCE CHO TẤT CẢ CÁC BẢNG SAU KHI CHÈN ID 
--===========================================================================
ALTER TABLE NGUOI_DUNG MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE DIA_CHI MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE NHA_CUNG_CAP MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE DANH_MUC MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE SAN_PHAM MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE ANH_SAN_PHAM MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE LO_HANG MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE GIO_HANG MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE DON_HANG MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE CHI_TIET_DON_HANG MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE THANH_TOAN MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE VAN_CHUYEN MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
ALTER TABLE DANH_GIA MODIFY ID GENERATED BY DEFAULT AS IDENTITY (START WITH LIMIT VALUE);
