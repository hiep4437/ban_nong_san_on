-- ============================================================================
-- HỆ THỐNG BÁN NÔNG SẢN TRỰC TUYẾN (RAUCU - TBS_RAUCU)
-- 12 TRUY VẤN SQL MẪU (Cơ bản, Join, Nhóm/Thống kê, Lồng nhau, CTE/Window)
-- ============================================================================

-- 1. [Cơ bản] Liệt kê các sản phẩm đang kinh doanh có giá bán từ 50.000đ trở lên, sắp xếp theo giá bán giảm dần.
SELECT ID, TEN, DON_VI, GIA_BAN, TRANG_THAI
FROM SAN_PHAM
WHERE TRANG_THAI = 'DANG_BAN' AND GIA_BAN >= 50000
ORDER BY GIA_BAN DESC;

-- 2. [Kết hợp nhiều bảng + Self-Join] Hiển thị danh sách sản phẩm kèm tên danh mục và tên danh mục cha (nếu có).
SELECT sp.ID,
       sp.TEN AS TEN_SAN_PHAM,
       dm.TEN AS DANH_MUC,
       dm_cha.TEN AS DANH_MUC_CHA,
       sp.GIA_BAN
FROM SAN_PHAM sp
JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
LEFT JOIN DANH_MUC dm_cha ON dm_cha.ID = dm.DANH_MUC_CHA_ID
ORDER BY sp.ID;

-- 3. [Truy vấn kết hợp 4 bảng] Hiển thị thông tin sản phẩm, danh mục cha, danh mục con và hình ảnh sản phẩm.
SELECT sp.TEN, dm.TEN AS DANH_MUC,
       cha.TEN AS DANH_MUC_CHA, a.DUONG_DAN
FROM SAN_PHAM sp
JOIN DANH_MUC dm ON sp.DANH_MUC_ID = dm.ID
JOIN DANH_MUC cha ON dm.DANH_MUC_CHA_ID = cha.ID
JOIN ANH_SAN_PHAM a ON sp.ID = a.SAN_PHAM_ID;


-- 4. Thống kê số lượng sản phẩm, giá bán trung bình và tổng số lượng tồn kho theo từng danh mục.
SELECT dm.TEN AS DANH_MUC,
       COUNT(sp.ID) AS SO_SAN_PHAM,
       AVG(sp.GIA_BAN) AS GIA_TRUNG_BINH,
       SUM(sp.TON_KHO) AS TONG_TON_KHO
FROM DANH_MUC dm
JOIN SAN_PHAM sp ON dm.ID = sp.DANH_MUC_ID
GROUP BY dm.TEN;


-- 5. Đếm số lượng người dùng theo từng vai trò trong hệ thống.
SELECT VAI_TRO, COUNT(*) AS SO_NGUOI_DUNG
FROM NGUOI_DUNG
GROUP BY VAI_TRO;


-- 6. Thống kê giá bán cao nhất và thấp nhất theo danh mục
SELECT dm.TEN AS DANH_MUC,
       MAX(sp.GIA_BAN) AS GIA_CAO_NHAT,
       MIN(sp.GIA_BAN) AS GIA_THAP_NHAT
FROM DANH_MUC dm
JOIN SAN_PHAM sp ON dm.ID = sp.DANH_MUC_ID
GROUP BY dm.TEN;


-- 7. [Truy vấn lồng nhau - Scalar Subquery] Hiển thị tên sản phẩm, giá bán và mức chênh lệch so với giá bán trung bình của toàn bộ sản phẩm
SELECT TEN, GIA_BAN,
       (SELECT AVG(GIA_BAN) FROM SAN_PHAM) AS GIA_TB,
       GIA_BAN - (SELECT AVG(GIA_BAN) FROM SAN_PHAM) AS CHENH_LECH
FROM SAN_PHAM;


-- 8. [Truy vấn lồng nhau - Correlated Subquery] Hiển thị các sản phẩm có giá bán cao hơn giá bán trung bình của các sản phẩm trong cùng danh mục
SELECT sp.TEN, sp.GIA_BAN, sp.DANH_MUC_ID
FROM SAN_PHAM sp
WHERE sp.GIA_BAN > (
    SELECT AVG(s.GIA_BAN)
    FROM SAN_PHAM s
    WHERE s.DANH_MUC_ID = sp.DANH_MUC_ID
);


-- 9. [Truy vấn lồng nhau – NOT EXISTS] Liệt kê các sản phẩm chưa từng được khách hàng đánh giá
SELECT sp.ID, sp.TEN, sp.GIA_BAN
FROM SAN_PHAM sp
WHERE NOT EXISTS (
    SELECT 1
    FROM DANH_GIA dg
    WHERE dg.SAN_PHAM_ID = sp.ID
)
ORDER BY sp.ID;

-- 10. [Truy vấn lồng nhau - IN + GROUP BY] Hiển thị các sản phẩm thuộc những danh mục có từ 3 sản phẩm trở lên.
SELECT TEN, GIA_BAN, DANH_MUC_ID
FROM SAN_PHAM
WHERE DANH_MUC_ID IN (
    SELECT DANH_MUC_ID
    FROM SAN_PHAM
    GROUP BY DANH_MUC_ID
    HAVING COUNT(*) >= 3
);

-- 11. [CTE + Window Function] Xếp hạng doanh thu các danh mục sản phẩm (tính trên các đơn hàng không bị hủy)
WITH XEP_HANG AS (
    SELECT TEN, GIA_BAN,
           RANK() OVER (ORDER BY GIA_BAN DESC) AS HANG
    FROM SAN_PHAM
)
SELECT TEN, GIA_BAN, HANG
FROM XEP_HANG
WHERE HANG <= 3
ORDER BY HANG;


-- 12. [Truy vấn FEFO / Cảnh báo hạn sử dụng] Phân loại tình trạng tồn kho của sản phẩm dựa trên số lượng hàng còn lại.
SELECT TEN, TON_KHO,
       CASE
           WHEN TON_KHO = 0 THEN 'Hết hàng'
           WHEN TON_KHO < 60 THEN 'Sắp hết hàng'
           ELSE 'Còn hàng'
       END AS TINH_TRANG
FROM SAN_PHAM;
