<div class="kpi-grid admin-kpi-grid">
    <a class="kpi-card kpi-card-link" href="<?= e(app_url('/admin/reports/index.php')) ?>"><span class="kpi-label">Doanh thu đã thanh toán</span><strong class="kpi-val"><?= format_vnd($stats['paid_revenue']) ?></strong></a>
    <a class="kpi-card kpi-card-link" href="<?= e(app_url('/admin/reports/index.php')) ?>"><span class="kpi-label">Lợi nhuận ước tính</span><strong class="kpi-val"><?= format_vnd($stats['paid_profit']) ?></strong></a>
    <a class="kpi-card kpi-card-link" href="<?= e(app_url('/admin/orders/index.php')) ?>"><span class="kpi-label">Tổng đơn hàng</span><strong class="kpi-val"><?= $stats['orders'] ?></strong></a>
    <a class="kpi-card kpi-card-link" href="<?= e(app_url('/admin/orders/index.php?filter=CHO_XAC_NHAN')) ?>"><span class="kpi-label">Đơn chờ xác nhận</span><strong class="kpi-val"><?= $stats['pending'] ?></strong></a>
    <a class="kpi-card kpi-card-link" href="<?= e(app_url('/admin/orders/index.php?payment=CHO_THANH_TOAN')) ?>"><span class="kpi-label">Thanh toán chờ đối soát</span><strong class="kpi-val"><?= $stats['pending_payment'] ?></strong></a>
</div>
<div class="admin-overview-grid">
    <div class="card"><h2>Hoạt động cần xử lý</h2>
        <div class="task-list">
            <a class="task-item" href="<?= e(app_url('/admin/orders/index.php?filter=CHO_XAC_NHAN')) ?>"><span class="task-icon">1</span><div><strong><?= $stats['pending'] ?> đơn chờ xác nhận</strong><small>Kiểm tra và xác nhận đơn hàng mới</small></div></a>
            <a class="task-item" href="<?= e(app_url('/admin/orders/index.php?payment=CHO_THANH_TOAN')) ?>"><span class="task-icon">2</span><div><strong><?= $stats['pending_payment'] ?> thanh toán chờ đối soát</strong><small>Xác nhận đã nhận tiền</small></div></a>
            <a class="task-item" href="<?= e(app_url('/admin/products/index.php')) ?>"><span class="task-icon">3</span><div><strong><?= $stats['products'] ?> sản phẩm đang bán</strong><small>Mở quản lý sản phẩm</small></div></a>
        </div>
    </div>
    <div class="card"><h2>Đơn hàng mới nhất</h2>
        <?php
        $recent = $pdo->query("SELECT ID,TEN_NGUOI_NHAN,TONG_TIEN,NGAY_DAT FROM DON_HANG ORDER BY NGAY_DAT DESC,ID DESC FETCH FIRST 5 ROWS ONLY")->fetchAll();
        foreach ($recent as $o): ?>
            <a class="recent-order" href="<?= e(app_url('/admin/orders/index.php')) ?>?q=<?= rawurlencode((string)$o['ID']) ?>">
                <div><strong>#<?= (int)$o['ID'] ?></strong><small><?= e($o['TEN_NGUOI_NHAN']) ?></small></div>
                <strong><?= format_vnd($o['TONG_TIEN']) ?></strong>
            </a>
        <?php endforeach; ?>
        <?php if(empty($recent)): ?><p class="muted">Chưa có đơn hàng.</p><?php endif; ?>
    </div>
</div>
