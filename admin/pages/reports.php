<?php
$summary = $pdo->query(
    "SELECT COUNT(*) AS SO_DON,
            NVL(SUM(TONG_TIEN), 0) AS DOANH_THU,
            NVL(ROUND(AVG(TONG_TIEN), 0), 0) AS DON_TB,
            SUM(CASE WHEN TRANG_THAI = 'DA_GIAO' THEN 1 ELSE 0 END) AS DA_GIAO
     FROM DON_HANG
     WHERE TRANG_THAI <> 'DA_HUY'"
)->fetch();
$averageProductPrice = (float)$pdo->query(
    'SELECT NVL(ROUND(AVG(GIA_BAN), 0), 0) FROM SAN_PHAM'
)->fetchColumn();
$daily = $pdo->query(
    "SELECT TRUNC(NGAY_DAT) AS NGAY, COUNT(*) AS SO_DON,
            NVL(SUM(TONG_TIEN), 0) AS DOANH_THU
     FROM DON_HANG
     WHERE NGAY_DAT >= TRUNC(SYSDATE) - 29 AND TRANG_THAI <> 'DA_HUY'
     GROUP BY TRUNC(NGAY_DAT)
     ORDER BY TRUNC(NGAY_DAT)"
)->fetchAll();
$statusRows = $pdo->query(
    "SELECT TRANG_THAI, COUNT(*) AS SO_DON,
            NVL(SUM(TIEN_HANG), 0) AS TIEN_HANG,
            NVL(SUM(PHI_GIAO_HANG), 0) AS PHI_SHIP,
            NVL(SUM(TONG_TIEN), 0) AS TONG_TIEN,
            NVL(ROUND(AVG(TONG_TIEN), 0), 0) AS DON_TB
     FROM DON_HANG
     GROUP BY TRANG_THAI
     ORDER BY COUNT(*) DESC"
)->fetchAll();
$categoryRevenue = $pdo->query(
    "WITH DOANH_THU_DM AS (
        SELECT dm.ID, dm.TEN AS DANH_MUC,
               SUM(ct.SO_LUONG) AS TONG_SL_BAN,
               SUM(ct.THANH_TIEN) AS DOANH_THU
        FROM DANH_MUC dm
        JOIN SAN_PHAM sp ON sp.DANH_MUC_ID = dm.ID
        JOIN CHI_TIET_DON_HANG ct ON ct.SAN_PHAM_ID = sp.ID
        JOIN DON_HANG dh ON dh.ID = ct.DON_HANG_ID
        WHERE dh.TRANG_THAI <> 'DA_HUY'
        GROUP BY dm.ID, dm.TEN
     )
     SELECT ID, DANH_MUC, TONG_SL_BAN, DOANH_THU,
            RANK() OVER (ORDER BY DOANH_THU DESC) AS XEP_HANG
     FROM DOANH_THU_DM
     ORDER BY XEP_HANG
     FETCH FIRST 10 ROWS ONLY"
)->fetchAll();
$ratingLeaders = $pdo->query(
    "SELECT sp.TEN, COUNT(dg.ID) AS LUOT_DANH_GIA,
            ROUND(AVG(dg.SO_SAO), 2) AS SAO_TRUNG_BINH,
            MIN(dg.SO_SAO) AS SAO_THAP_NHAT,
            MAX(dg.SO_SAO) AS SAO_CAO_NHAT
     FROM SAN_PHAM sp
     JOIN DANH_GIA dg ON dg.SAN_PHAM_ID = sp.ID
     GROUP BY sp.ID, sp.TEN
     HAVING AVG(dg.SO_SAO) >= 4.5
     ORDER BY AVG(dg.SO_SAO) DESC, COUNT(dg.ID) DESC
     FETCH FIRST 10 ROWS ONLY"
)->fetchAll();
$repeatCustomers = $pdo->query(
    "SELECT nd.HO_TEN, nd.EMAIL, COUNT(dh.ID) AS SO_DON,
            NVL(SUM(dh.TONG_TIEN), 0) AS TONG_CHI
     FROM NGUOI_DUNG nd
     JOIN DON_HANG dh ON dh.NGUOI_DUNG_ID = nd.ID
     WHERE dh.TRANG_THAI <> 'DA_HUY'
     GROUP BY nd.ID, nd.HO_TEN, nd.EMAIL
     HAVING COUNT(dh.ID) >= 2
     ORDER BY COUNT(dh.ID) DESC, SUM(dh.TONG_TIEN) DESC
     FETCH FIRST 10 ROWS ONLY"
)->fetchAll();
$unsoldProducts = $pdo->query(
    "SELECT sp.TEN, dm.TEN AS DANH_MUC, sp.GIA_BAN
     FROM SAN_PHAM sp
     JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
     WHERE NOT EXISTS (
         SELECT 1 FROM CHI_TIET_DON_HANG ct WHERE ct.SAN_PHAM_ID = sp.ID
     )
     ORDER BY sp.ID DESC
     FETCH FIRST 10 ROWS ONLY"
)->fetchAll();
$aboveAverageProducts = $pdo->query(
    "SELECT ID, TEN, DON_VI, GIA_BAN
     FROM SAN_PHAM
     WHERE GIA_BAN > (SELECT AVG(GIA_BAN) FROM SAN_PHAM)
     ORDER BY GIA_BAN DESC
     FETCH FIRST 10 ROWS ONLY"
)->fetchAll();
$categoryPriceLeaders = $pdo->query(
    "SELECT sp.TEN, dm.TEN AS DANH_MUC, sp.GIA_BAN
     FROM SAN_PHAM sp
     JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
     WHERE sp.GIA_BAN = (
         SELECT MAX(sp2.GIA_BAN)
         FROM SAN_PHAM sp2
         WHERE sp2.DANH_MUC_ID = sp.DANH_MUC_ID
     )
     ORDER BY sp.GIA_BAN DESC
     FETCH FIRST 10 ROWS ONLY"
)->fetchAll();
$deliveredOrders = $pdo->query(
    "SELECT dh.ID, nd.HO_TEN AS KHACH_HANG, dh.TONG_TIEN,
            tt.PHUONG_THUC, tt.TRANG_THAI AS TT_THANH_TOAN,
            vc.DON_VI_VAN_CHUYEN, vc.MA_VAN_DON, vc.TRANG_THAI AS TT_VAN_CHUYEN
     FROM DON_HANG dh
     JOIN NGUOI_DUNG nd ON nd.ID = dh.NGUOI_DUNG_ID
     JOIN THANH_TOAN tt ON tt.DON_HANG_ID = dh.ID
     JOIN VAN_CHUYEN vc ON vc.DON_HANG_ID = dh.ID
     WHERE dh.TRANG_THAI = 'DA_GIAO'
     ORDER BY dh.ID DESC
     FETCH FIRST 10 ROWS ONLY"
)->fetchAll();

$q = trim((string)($_GET['q'] ?? ''));
$topSearch = '';
$topParams = [];
if ($q !== '') {
    $topSearch = ' AND LOWER(sp.TEN) LIKE :search';
    $topParams[':search'] = '%' . mb_strtolower($q, 'UTF-8') . '%';
}
$topStmt = $pdo->prepare(
    "SELECT sp.TEN, NVL(SUM(ct.THANH_TIEN), 0) AS DOANH_THU,
            NVL(SUM(ct.SO_LUONG), 0) AS SO_LUONG_BAN
     FROM SAN_PHAM sp
     JOIN CHI_TIET_DON_HANG ct ON ct.SAN_PHAM_ID = sp.ID
     JOIN DON_HANG dh ON dh.ID = ct.DON_HANG_ID
     WHERE dh.TRANG_THAI <> 'DA_HUY'{$topSearch}
     GROUP BY sp.ID, sp.TEN
     ORDER BY SUM(ct.THANH_TIEN) DESC
     FETCH FIRST 10 ROWS ONLY"
);
$topStmt->execute($topParams);
$topProducts = $topStmt->fetchAll();
?>
<div class="card cms-card reports-page">
    <div class="cms-toolbar">
        <div>
            <h2>Báo cáo thống kê</h2>
            <p class="muted">Doanh thu, đơn hàng, sản phẩm và khách hàng</p>
        </div>
    </div>

    <div class="report-summary-grid">
        <div class="kpi-card">
            <span class="kpi-label">Doanh thu đơn chưa hủy</span>
            <strong class="kpi-val"><?= format_vnd($summary['DOANH_THU']) ?></strong>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Đơn chưa hủy</span>
            <strong class="kpi-val"><?= (int)$summary['SO_DON'] ?></strong>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Đơn giao thành công</span>
            <strong class="kpi-val"><?= (int)$summary['DA_GIAO'] ?></strong>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Giá trị đơn trung bình</span>
            <strong class="kpi-val"><?= format_vnd($summary['DON_TB']) ?></strong>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Giá bán trung bình</span>
            <strong class="kpi-val"><?= format_vnd($averageProductPrice) ?></strong>
        </div>
    </div>

    <div class="report-grid">
        <section class="card report-chart-card report-wide">
            <h2>Doanh thu theo ngày · 30 ngày gần nhất</h2>
            <?php if ($daily): ?>
                <?php $maxDailyRevenue = max(array_map(static fn($row) => (float)$row['DOANH_THU'], $daily)); ?>
                <div class="daily-chart" role="img" aria-label="Biểu đồ doanh thu theo ngày">
                    <?php foreach ($daily as $day): ?>
                        <?php
                        $height = (int)round(((float)$day['DOANH_THU'] / max(1, $maxDailyRevenue)) * 100);
                        $level = max(10, (int)(floor(max(8, $height) / 10) * 10));
                        ?>
                        <div class="chart-column" title="<?= e(format_vnd($day['DOANH_THU'])) ?> · <?= (int)$day['SO_DON'] ?> đơn">
                            <strong><?= format_vnd($day['DOANH_THU']) ?></strong>
                            <div class="chart-bar chart-height-<?= $level ?>"></div>
                            <span><?= format_oracle_date((string)$day['NGAY'], 'd/m') ?></span>
                            <small><?= (int)$day['SO_DON'] ?> đơn</small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="muted">Chưa có dữ liệu trong 30 ngày gần nhất.</p>
            <?php endif; ?>
        </section>

        <section class="card report-wide">
            <h2>Đơn hàng theo trạng thái</h2>
            <div class="table-responsive">
                <table class="table cms-table">
                    <thead>
                        <tr>
                            <th>Trạng thái</th>
                            <th>Số đơn</th>
                            <th>Tiền hàng</th>
                            <th>Phí giao</th>
                            <th>Tổng tiền</th>
                            <th>Giá trị TB</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($statusRows as $row): ?>
                            <tr>
                                <td><span class="badge"><?= e(order_status_meta((string)$row['TRANG_THAI'])['label']) ?></span></td>
                                <td><?= (int)$row['SO_DON'] ?></td>
                                <td><?= format_vnd($row['TIEN_HANG']) ?></td>
                                <td><?= format_vnd($row['PHI_SHIP']) ?></td>
                                <td><strong><?= format_vnd($row['TONG_TIEN']) ?></strong></td>
                                <td><?= format_vnd($row['DON_TB']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$statusRows): ?>
                            <tr><td colspan="6" class="muted">Chưa có dữ liệu.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card report-wide">
            <h2>Xếp hạng doanh thu theo danh mục</h2>
            <div class="table-responsive">
                <table class="table cms-table">
                    <thead><tr><th>Hạng</th><th>Danh mục</th><th>Đã bán</th><th>Doanh thu</th></tr></thead>
                    <tbody>
                        <?php foreach ($categoryRevenue as $row): ?>
                            <tr>
                                <td>#<?= (int)$row['XEP_HANG'] ?></td>
                                <td><?= e($row['DANH_MUC']) ?></td>
                                <td><?= format_qty($row['TONG_SL_BAN']) ?></td>
                                <td><strong><?= format_vnd($row['DOANH_THU']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$categoryRevenue): ?>
                            <tr><td colspan="4" class="muted">Chưa có doanh thu theo danh mục.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card report-wide">
            <div class="cms-toolbar">
                <div><h2>Top sản phẩm theo doanh thu</h2></div>
                <form method="get" class="admin-filter-bar">
                    <input type="hidden" name="tab" value="reports">
                    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm sản phẩm">
                    <button class="btn btn-outline" type="submit">Lọc</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table cms-table">
                    <thead><tr><th>Hạng</th><th>Sản phẩm</th><th>Đã bán</th><th>Doanh thu</th></tr></thead>
                    <tbody>
                        <?php foreach ($topProducts as $index => $row): ?>
                            <tr>
                                <td>#<?= $index + 1 ?></td>
                                <td><strong><?= e($row['TEN']) ?></strong></td>
                                <td><?= format_qty($row['SO_LUONG_BAN']) ?></td>
                                <td><strong><?= format_vnd($row['DOANH_THU']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$topProducts): ?>
                            <tr><td colspan="4" class="muted">Không tìm thấy sản phẩm có doanh thu.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <h2>Sản phẩm được đánh giá cao</h2>
            <p class="muted">Điểm trung bình từ 4,5 sao</p>
            <div class="table-responsive">
                <table class="table cms-table">
                    <thead><tr><th>Sản phẩm</th><th>Điểm TB</th><th>Lượt</th><th>Thấp–cao</th></tr></thead>
                    <tbody>
                        <?php foreach ($ratingLeaders as $row): ?>
                            <tr>
                                <td><?= e($row['TEN']) ?></td>
                                <td><strong><?= number_format((float)$row['SAO_TRUNG_BINH'], 2) ?> ★</strong></td>
                                <td><?= (int)$row['LUOT_DANH_GIA'] ?></td>
                                <td><?= (int)$row['SAO_THAP_NHAT'] ?>–<?= (int)$row['SAO_CAO_NHAT'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$ratingLeaders): ?>
                            <tr><td colspan="4" class="muted">Chưa có sản phẩm đạt mức đánh giá này.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <h2>Khách hàng quay lại</h2>
            <p class="muted">Từ 2 đơn chưa hủy</p>
            <div class="table-responsive">
                <table class="table cms-table">
                    <thead><tr><th>Khách hàng</th><th>Số đơn</th><th>Tổng tiền</th></tr></thead>
                    <tbody>
                        <?php foreach ($repeatCustomers as $row): ?>
                            <tr>
                                <td><?= e($row['HO_TEN']) ?><div class="muted small"><?= e($row['EMAIL']) ?></div></td>
                                <td><?= (int)$row['SO_DON'] ?></td>
                                <td><strong><?= format_vnd($row['TONG_CHI']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$repeatCustomers): ?>
                            <tr><td colspan="3" class="muted">Chưa có khách hàng đủ 2 đơn.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <h2>Sản phẩm chưa từng bán</h2>
            <div class="table-responsive">
                <table class="table cms-table">
                    <thead><tr><th>Sản phẩm</th><th>Danh mục</th><th>Giá</th></tr></thead>
                    <tbody>
                        <?php foreach ($unsoldProducts as $row): ?>
                            <tr>
                                <td><?= e($row['TEN']) ?></td>
                                <td><?= e($row['DANH_MUC']) ?></td>
                                <td><?= format_vnd($row['GIA_BAN']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$unsoldProducts): ?>
                            <tr><td colspan="3" class="muted">Tất cả sản phẩm đã có trong đơn hàng.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <h2>Sản phẩm trên giá bán trung bình</h2>
            <p class="muted">Giá trung bình: <?= format_vnd($averageProductPrice) ?></p>
            <div class="table-responsive">
                <table class="table cms-table">
                    <thead><tr><th>Sản phẩm</th><th>Đơn vị</th><th>Giá bán</th></tr></thead>
                    <tbody>
                        <?php foreach ($aboveAverageProducts as $row): ?>
                            <tr>
                                <td><?= e($row['TEN']) ?></td>
                                <td><?= e($row['DON_VI']) ?></td>
                                <td><strong><?= format_vnd($row['GIA_BAN']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$aboveAverageProducts): ?>
                            <tr><td colspan="3" class="muted">Không có sản phẩm phù hợp.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card report-wide">
            <h2>Sản phẩm có giá cao nhất theo danh mục</h2>
            <div class="table-responsive">
                <table class="table cms-table">
                    <thead><tr><th>Sản phẩm</th><th>Danh mục</th><th>Giá bán</th></tr></thead>
                    <tbody>
                        <?php foreach ($categoryPriceLeaders as $row): ?>
                            <tr>
                                <td><?= e($row['TEN']) ?></td>
                                <td><?= e($row['DANH_MUC']) ?></td>
                                <td><strong><?= format_vnd($row['GIA_BAN']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$categoryPriceLeaders): ?>
                            <tr><td colspan="3" class="muted">Chưa có dữ liệu sản phẩm.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card report-wide">
            <h2>Đơn hàng đã giao gần đây</h2>
            <div class="table-responsive">
                <table class="table cms-table">
                    <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Tổng tiền</th><th>Thanh toán</th><th>Vận chuyển</th><th>Mã vận đơn</th></tr></thead>
                    <tbody>
                        <?php foreach ($deliveredOrders as $row): ?>
                            <tr>
                                <td><a href="<?= e(app_url('/admin/orders/index.php?q=' . (int)$row['ID'])) ?>">#<?= (int)$row['ID'] ?></a></td>
                                <td><?= e($row['KHACH_HANG']) ?></td>
                                <td><strong><?= format_vnd($row['TONG_TIEN']) ?></strong></td>
                                <td><?= e(payment_method_label((string)$row['PHUONG_THUC'])) ?><div class="muted small"><?= e(db_value_label((string)$row['TT_THANH_TOAN'])) ?></div></td>
                                <td><?= e($row['DON_VI_VAN_CHUYEN']) ?><div class="muted small"><?= e(db_value_label((string)$row['TT_VAN_CHUYEN'])) ?></div></td>
                                <td><?= e($row['MA_VAN_DON']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$deliveredOrders): ?>
                            <tr><td colspan="6" class="muted">Chưa có đơn giao thành công.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
