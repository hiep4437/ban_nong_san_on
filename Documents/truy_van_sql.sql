-- ============================================================================
-- HỆ THỐNG BÁN NÔNG SẢN TRỰC TUYẾN (RAUCU - TBS_RAUCU)
-- 12 TRUY VẤN SQL MẪU (Cơ bản, Join, Nhóm/Thống kê, Lồng nhau, CTE/Window)
-- ============================================================================

-- 1. [Cơ bản] Liệt kê các sản phẩm đang bán có giá từ 50.000đ trở lên, sắp xếp giá giảm dần
SELECT ID, TEN, DON_VI, GIA_BAN, TRANG_THAI
FROM SAN_PHAM
WHERE TRANG_THAI = 'DANG_BAN' AND GIA_BAN >= 50000
ORDER BY GIA_BAN DESC;

-- 2. [Kết hợp nhiều bảng + Self-Join] Hiển thị sản phẩm kèm danh mục, danh mục cha và nhà cung cấp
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

-- 3. [Nhóm & Thống kê] Thống kê tổng số lượng tồn kho, số lô hàng và giá vốn trung bình theo từng sản phẩm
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

-- 4. [Nhóm & Thống kê] Thống kê số đơn hàng và tổng doanh thu theo từng trạng thái đơn hàng
SELECT TRANG_THAI,
       COUNT(*) AS SO_DON_HANG,
       SUM(TIEN_HANG) AS TONG_TIEN_HANG,
       SUM(PHI_GIAO_HANG) AS TONG_PHI_SHIP,
       SUM(TONG_TIEN) AS TONG_DOANH_THU,
       ROUND(AVG(TONG_TIEN), 0) AS GIA_TRI_DON_TB
FROM DON_HANG
GROUP BY TRANG_THAI
ORDER BY TONG_DOANH_THU DESC;

-- 5. [Nhóm & HAVING] Thống kê điểm đánh giá trung bình và lượt đánh giá của các sản phẩm có sao TB >= 4.5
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

-- 6. [Truy vấn lồng nhau - Scalar Subquery] Tìm các sản phẩm có giá bán cao hơn giá bán trung bình của toàn bộ sản phẩm
SELECT ID, TEN, DON_VI, GIA_BAN,
       ROUND((SELECT AVG(GIA_BAN) FROM SAN_PHAM), 0) AS GIA_TRUNG_BINH
FROM SAN_PHAM
WHERE GIA_BAN > (SELECT AVG(GIA_BAN) FROM SAN_PHAM)
ORDER BY GIA_BAN DESC;

-- 7. [Truy vấn lồng nhau - Correlated Subquery] Tìm các sản phẩm có giá bán cao nhất trong từng danh mục
SELECT sp.ID, sp.TEN, dm.TEN AS DANH_MUC, sp.GIA_BAN
FROM SAN_PHAM sp
JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
WHERE sp.GIA_BAN = (
    SELECT MAX(sp2.GIA_BAN)
    FROM SAN_PHAM sp2
    WHERE sp2.DANH_MUC_ID = sp.DANH_MUC_ID
)
ORDER BY sp.GIA_BAN DESC;

-- 8. [Truy vấn lồng nhau - NOT EXISTS] Liệt kê các sản phẩm chưa từng xuất hiện trong bất kỳ đơn hàng nào
SELECT sp.ID, sp.TEN, sp.GIA_BAN
FROM SAN_PHAM sp
WHERE NOT EXISTS (
    SELECT 1
    FROM CHI_TIET_DON_HANG ct
    WHERE ct.SAN_PHAM_ID = sp.ID
)
ORDER BY sp.ID;

-- 9. [Truy vấn lồng nhau - IN + GROUP BY] Tìm các khách hàng đã đặt từ 2 đơn hàng trở lên (không tính đơn đã hủy)
SELECT nd.ID, nd.HO_TEN, nd.EMAIL, nd.SO_DIEN_THOAI
FROM NGUOI_DUNG nd
WHERE nd.ID IN (
    SELECT dh.NGUOI_DUNG_ID
    FROM DON_HANG dh
    WHERE dh.TRANG_THAI <> 'DA_HUY'
    GROUP BY dh.NGUOI_DUNG_ID
    HAVING COUNT(*) >= 2
);

-- 10. [Truy vấn kết hợp 4 bảng] Chi tiết đơn hàng đã giao kèm thông tin khách hàng, thanh toán và vận chuyển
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

-- 11. [CTE + Window Function] Xếp hạng doanh thu các nhà cung cấp (tính trên các đơn hàng không bị hủy)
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

-- 12. [Truy vấn FEFO / Cảnh báo hạn sử dụng] Liệt kê các lô hàng còn tồn kho sắp hết hạn trong vòng 7 ngày kể từ 2026-12-06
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
