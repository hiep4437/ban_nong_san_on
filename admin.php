<?php
/**
 * Admin & Supplier Management Dashboard:
 * - Manage orders, payment & shipping status (DON_HANG, THANH_TOAN, VAN_CHUYEN)
 * - Add/update products & images (SAN_PHAM, ANH_SAN_PHAM)
 * - Add harvest batches (LO_HANG)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$user = require_login('login.php?next=admin.php');
if (!is_admin_or_supplier($user)) {
    set_flash('danger', 'Bạn không có quyền truy cập khu vực quản trị.');
    redirect('index.php');
}

$pdo = db();
$tab = (string)($_GET['tab'] ?? 'orders');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');

    try {
        if ($action === 'update_order') {
            $orderId = (int)($_POST['order_id'] ?? 0);
            $orderStatus = (string)($_POST['order_status'] ?? 'CHO_XAC_NHAN');
            $payStatus = (string)($_POST['payment_status'] ?? 'CHO_THANH_TOAN');
            $shipStatus = (string)($_POST['shipping_status'] ?? 'CHO_LAY_HANG');
            $carrier = trim((string)($_POST['carrier'] ?? ''));
            $waybill = trim((string)($_POST['waybill'] ?? ''));

            $validOrder = ['CHO_XAC_NHAN', 'DA_XAC_NHAN', 'DANG_GIAO', 'DA_GIAO', 'DA_HUY'];
            $validPay = ['CHO_THANH_TOAN', 'DA_THANH_TOAN', 'THAT_BAI'];
            $validShip = ['CHO_LAY_HANG', 'DANG_GIAO', 'DA_GIAO', 'THAT_BAI'];
            if (!in_array($orderStatus, $validOrder, true) || !in_array($payStatus, $validPay, true) || !in_array($shipStatus, $validShip, true)) {
                throw new RuntimeException('Trạng thái cập nhật không hợp lệ.');
            }

            db_transaction(function (PDO $pdo) use ($orderId, $orderStatus, $payStatus, $shipStatus, $carrier, $waybill): void {
                $pdo->prepare('UPDATE DON_HANG SET TRANG_THAI = :st WHERE ID = :id')
                    ->execute([':st' => $orderStatus, ':id' => $orderId]);

                if ($payStatus === 'DA_THANH_TOAN') {
                    $pdo->prepare("UPDATE THANH_TOAN SET TRANG_THAI = :st, NGAY_THANH_TOAN = NVL(NGAY_THANH_TOAN, SYSTIMESTAMP) WHERE DON_HANG_ID = :id")
                        ->execute([':st' => $payStatus, ':id' => $orderId]);
                } else {
                    $pdo->prepare('UPDATE THANH_TOAN SET TRANG_THAI = :st WHERE DON_HANG_ID = :id')
                        ->execute([':st' => $payStatus, ':id' => $orderId]);
                }

                if ($shipStatus === 'DA_GIAO') {
                    $pdo->prepare("UPDATE VAN_CHUYEN SET TRANG_THAI = :st, DON_VI_VAN_CHUYEN = :dv, MA_VAN_DON = :mvd, NGAY_GIAO = NVL(NGAY_GIAO, SYSTIMESTAMP) WHERE DON_HANG_ID = :id")
                        ->execute([':st' => $shipStatus, ':dv' => $carrier ?: null, ':mvd' => $waybill ?: null, ':id' => $orderId]);
                } else {
                    $pdo->prepare('UPDATE VAN_CHUYEN SET TRANG_THAI = :st, DON_VI_VAN_CHUYEN = :dv, MA_VAN_DON = :mvd WHERE DON_HANG_ID = :id')
                        ->execute([':st' => $shipStatus, ':dv' => $carrier ?: null, ':mvd' => $waybill ?: null, ':id' => $orderId]);
                }
            });

            set_flash('success', "Đã cập nhật đơn hàng #{$orderId}.");
            redirect('admin.php?tab=orders');
        }

        if ($action === 'add_product') {
            $ten = trim((string)($_POST['ten'] ?? ''));
            $dmId = (int)($_POST['danh_muc_id'] ?? 0);
            $nccId = (int)($_POST['nha_cung_cap_id'] ?? 0);
            $donVi = trim((string)($_POST['don_vi'] ?? 'kg'));
            $giaBan = (float)($_POST['gia_ban'] ?? 0);
            $moTa = trim((string)($_POST['mo_ta'] ?? ''));
            $anhUrl = trim((string)($_POST['anh_url'] ?? ''));

            if ($ten === '' || $dmId <= 0 || $nccId <= 0 || $giaBan <= 0 || $donVi === '') {
                throw new RuntimeException('Vui lòng nhập đầy đủ tên, danh mục, nhà cung cấp, đơn vị và giá bán > 0.');
            }

            db_transaction(function (PDO $pdo) use ($ten, $dmId, $nccId, $donVi, $giaBan, $moTa, $anhUrl): void {
                $pdo->prepare(
                    "INSERT INTO SAN_PHAM (DANH_MUC_ID, NHA_CUNG_CAP_ID, TEN, MO_TA, DON_VI, GIA_BAN, TRANG_THAI)
                     VALUES (:dm, :ncc, :ten, :mota, :dv, :gia, 'DANG_BAN')"
                )->execute([
                    ':dm' => $dmId, ':ncc' => $nccId, ':ten' => $ten,
                    ':mota' => $moTa ?: null, ':dv' => $donVi, ':gia' => $giaBan,
                ]);
                $spId = db_last_insert_id($pdo, 'SAN_PHAM');

                if ($anhUrl !== '') {
                    $pdo->prepare("INSERT INTO ANH_SAN_PHAM (SAN_PHAM_ID, DUONG_DAN, LA_ANH_DAI_DIEN) VALUES (:sp, :url, 'Y')")
                        ->execute([':sp' => $spId, ':url' => $anhUrl]);
                }
            });

            set_flash('success', "Đã thêm sản phẩm \"{$ten}\". Hãy nhập thêm lô thu hoạch để mở bán tồn kho.");
            redirect('admin.php?tab=products');
        }

        if ($action === 'toggle_product') {
            $spId = (int)($_POST['product_id'] ?? 0);
            $newPrice = (float)($_POST['gia_ban'] ?? 0);
            $status = ($_POST['trang_thai'] ?? 'DANG_BAN') === 'NGUNG_BAN' ? 'NGUNG_BAN' : 'DANG_BAN';
            if ($newPrice <= 0) {
                throw new RuntimeException('Giá bán phải lớn hơn 0.');
            }
            $pdo->prepare('UPDATE SAN_PHAM SET GIA_BAN = :gia, TRANG_THAI = :st WHERE ID = :id')
                ->execute([':gia' => $newPrice, ':st' => $status, ':id' => $spId]);
            set_flash('success', "Đã cập nhật sản phẩm #{$spId}.");
            redirect('admin.php?tab=products');
        }

        if ($action === 'add_batch') {
            $spId = (int)($_POST['san_pham_id'] ?? 0);
            $maLo = trim((string)($_POST['ma_lo'] ?? ''));
            $noiTrong = trim((string)($_POST['noi_trong'] ?? ''));
            $ngayThuHoach = trim((string)($_POST['ngay_thu_hoach'] ?? ''));
            $ngayHetHan = trim((string)($_POST['ngay_het_han'] ?? ''));
            $soLuongNhap = (float)($_POST['so_luong_nhap'] ?? 0);
            $giaVon = (float)($_POST['gia_von'] ?? 0);

            if ($spId <= 0 || $maLo === '' || $soLuongNhap <= 0 || $giaVon < 0) {
                throw new RuntimeException('Thông tin lô hàng chưa hợp lệ.');
            }
            if ($ngayThuHoach !== '' && $ngayHetHan !== '' && $ngayHetHan < $ngayThuHoach) {
                throw new RuntimeException('Ngày hết hạn phải lớn hơn hoặc bằng ngày thu hoạch.');
            }

            $pdo->prepare(
                'INSERT INTO LO_HANG (SAN_PHAM_ID, MA_LO, NOI_TRONG, NGAY_THU_HOACH, NGAY_HET_HAN, SO_LUONG_NHAP, SO_LUONG_CON, GIA_VON)
                 VALUES (:sp, :malo, :noitrong, :thuhoach, :hethan, :slnhap, :slcon, :giavon)'
            )->execute([
                ':sp' => $spId,
                ':malo' => $maLo,
                ':noitrong' => $noiTrong !== '' ? $noiTrong : null,
                ':thuhoach' => $ngayThuHoach !== '' ? $ngayThuHoach : null,
                ':hethan' => $ngayHetHan !== '' ? $ngayHetHan : null,
                ':slnhap' => $soLuongNhap,
                ':slcon' => $soLuongNhap,
                ':giavon' => $giaVon,
            ]);

            set_flash('success', "Đã nhập lô hàng {$maLo} thành công.");
            redirect('admin.php?tab=batches');
        }
    } catch (Throwable $e) {
        set_flash('danger', $e->getMessage());
        redirect('admin.php?tab=' . urlencode($tab));
    }
}

$stats = [
    'revenue' => (float)$pdo->query("SELECT NVL(SUM(TONG_TIEN), 0) FROM DON_HANG WHERE TRANG_THAI != 'DA_HUY'")->fetchColumn(),
    'orders'  => (int)$pdo->query('SELECT COUNT(*) FROM DON_HANG')->fetchColumn(),
    'pending' => (int)$pdo->query("SELECT COUNT(*) FROM DON_HANG WHERE TRANG_THAI = 'CHO_XAC_NHAN'")->fetchColumn(),
    'products'=> (int)$pdo->query("SELECT COUNT(*) FROM SAN_PHAM WHERE TRANG_THAI = 'DANG_BAN'")->fetchColumn(),
    'stock'   => (float)$pdo->query('SELECT NVL(SUM(SO_LUONG_CON), 0) FROM LO_HANG WHERE SO_LUONG_CON > 0')->fetchColumn(),
];

$categories = $pdo->query('SELECT ID, TEN FROM DANH_MUC ORDER BY TEN')->fetchAll();
$suppliers = $pdo->query("SELECT ID, TEN FROM NHA_CUNG_CAP WHERE TRANG_THAI = 'HOAT_DONG' ORDER BY TEN")->fetchAll();

$orders = $pdo->query(
    "SELECT dh.*, nd.EMAIL,
            tt.PHUONG_THUC, tt.TRANG_THAI AS TT_TRANG_THAI,
            vc.DON_VI_VAN_CHUYEN, vc.MA_VAN_DON, vc.TRANG_THAI AS VC_TRANG_THAI
     FROM DON_HANG dh
     JOIN NGUOI_DUNG nd ON nd.ID = dh.NGUOI_DUNG_ID
     LEFT JOIN THANH_TOAN tt ON tt.DON_HANG_ID = dh.ID
     LEFT JOIN VAN_CHUYEN vc ON vc.DON_HANG_ID = dh.ID
     ORDER BY dh.NGAY_DAT DESC, dh.ID DESC"
)->fetchAll();

$products = $pdo->query(
    "SELECT sp.*, dm.TEN AS TEN_DANH_MUC, ncc.TEN AS TEN_NCC,
            (SELECT NVL(SUM(lh.SO_LUONG_CON), 0) FROM LO_HANG lh WHERE lh.SAN_PHAM_ID = sp.ID AND lh.SO_LUONG_CON > 0) AS TON_KHO
     FROM SAN_PHAM sp
     JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
     JOIN NHA_CUNG_CAP ncc ON ncc.ID = sp.NHA_CUNG_CAP_ID
     ORDER BY sp.ID DESC"
)->fetchAll();

$batches = $pdo->query(
    "SELECT lh.*, sp.TEN AS TEN_SAN_PHAM, sp.DON_VI
     FROM LO_HANG lh
     JOIN SAN_PHAM sp ON sp.ID = lh.SAN_PHAM_ID
     ORDER BY lh.ID DESC"
)->fetchAll();

$pageTitle = 'Quản trị hệ thống — Nông Sản Xanh';
$activeNav = 'admin';
require __DIR__ . '/includes/header.php';
?>

<div class="container section">
    <div class="page-head">
        <div>
            <h1>🌿 Bảng điều khiển quản trị</h1>
            <p class="muted">Quản lý đơn hàng, sản phẩm và lô thu hoạch trên Oracle FREEPDB1</p>
        </div>
        <a href="index.php" class="btn btn-outline">Xem cửa hàng</a>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <span class="kpi-label">Doanh thu (không tính đơn hủy)</span>
            <strong class="kpi-val"><?= format_vnd($stats['revenue']) ?></strong>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Tổng đơn hàng</span>
            <strong class="kpi-val"><?= $stats['orders'] ?> <small>(<?= $stats['pending'] ?> chờ duyệt)</small></strong>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Sản phẩm đang bán</span>
            <strong class="kpi-val"><?= $stats['products'] ?></strong>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Tổng tồn kho các lô</span>
            <strong class="kpi-val"><?= format_qty($stats['stock']) ?> đơn vị</strong>
        </div>
    </div>

    <div class="admin-tabs">
        <a href="admin.php?tab=orders" class="pill <?= $tab === 'orders' ? 'active' : '' ?>">Đơn hàng (<?= count($orders) ?>)</a>
        <a href="admin.php?tab=products" class="pill <?= $tab === 'products' ? 'active' : '' ?>">Sản phẩm (<?= count($products) ?>)</a>
        <a href="admin.php?tab=batches" class="pill <?= $tab === 'batches' ? 'active' : '' ?>">Lô thu hoạch (<?= count($batches) ?>)</a>
    </div>

    <?php if ($tab === 'orders'): ?>
        <div class="card">
            <h2>Quản lý đơn hàng</h2>
            <?php if (empty($orders)): ?>
                <p class="muted">Chưa có đơn hàng nào.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Mã</th>
                                <th>Khách hàng</th>
                                <th>Tổng tiền</th>
                                <th>Cập nhật trạng thái (Đơn / Thanh toán / Vận chuyển)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $o): ?>
                                <tr>
                                    <td>
                                        <strong>#<?= (int)$o['ID'] ?></strong>
                                        <div class="muted small"><?= format_oracle_date($o['NGAY_DAT'], 'd/m H:i') ?></div>
                                    </td>
                                    <td>
                                        <strong><?= e($o['TEN_NGUOI_NHAN']) ?></strong><br>
                                        <span class="muted small"><?= e($o['SO_DIEN_THOAI_NHAN']) ?> • <?= e($o['EMAIL']) ?></span>
                                        <div class="muted small"><?= e($o['DIA_CHI_GIAO']) ?></div>
                                    </td>
                                    <td>
                                        <strong><?= format_vnd($o['TONG_TIEN']) ?></strong>
                                        <div class="muted small"><?= e($o['PHUONG_THUC']) ?></div>
                                    </td>
                                    <td>
                                        <form method="post" class="admin-inline-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="update_order">
                                            <input type="hidden" name="order_id" value="<?= (int)$o['ID'] ?>">
                                            <select name="order_status" title="Trạng thái đơn">
                                                <?php foreach (['CHO_XAC_NHAN', 'DA_XAC_NHAN', 'DANG_GIAO', 'DA_GIAO', 'DA_HUY'] as $st): ?>
                                                    <option value="<?= $st ?>" <?= $o['TRANG_THAI'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <select name="payment_status" title="Thanh toán">
                                                <?php foreach (['CHO_THANH_TOAN', 'DA_THANH_TOAN', 'THAT_BAI'] as $pst): ?>
                                                    <option value="<?= $pst ?>" <?= ($o['TT_TRANG_THAI'] ?? '') === $pst ? 'selected' : '' ?>>TT: <?= $pst ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <select name="shipping_status" title="Vận chuyển">
                                                <?php foreach (['CHO_LAY_HANG', 'DANG_GIAO', 'DA_GIAO', 'THAT_BAI'] as $sst): ?>
                                                    <option value="<?= $sst ?>" <?= ($o['VC_TRANG_THAI'] ?? '') === $sst ? 'selected' : '' ?>>VC: <?= $sst ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <input type="text" name="carrier" value="<?= e($o['DON_VI_VAN_CHUYEN']) ?>" placeholder="Đơn vị VC">
                                            <input type="text" name="waybill" value="<?= e($o['MA_VAN_DON']) ?>" placeholder="Mã vận đơn">
                                            <button type="submit" class="btn btn-sm btn-primary">Lưu</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    <?php elseif ($tab === 'products'): ?>
        <div class="admin-split">
            <div class="card">
                <h2>Thêm sản phẩm mới</h2>
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add_product">
                    <div class="form-group">
                        <label>Tên nông sản</label>
                        <input type="text" name="ten" required placeholder="VD: Bưởi da xanh Bến Tre">
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Danh mục</label>
                            <select name="danh_muc_id" required>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?= (int)$c['ID'] ?>"><?= e($c['TEN']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nhà cung cấp</label>
                            <select name="nha_cung_cap_id" required>
                                <?php foreach ($suppliers as $s): ?>
                                    <option value="<?= (int)$s['ID'] ?>"><?= e($s['TEN']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Đơn vị tính</label>
                            <input type="text" name="don_vi" value="kg" required>
                        </div>
                        <div class="form-group">
                            <label>Giá bán (VNĐ)</label>
                            <input type="number" name="gia_ban" min="1000" step="500" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>URL ảnh đại diện</label>
                        <input type="url" name="anh_url" placeholder="https://images.unsplash.com/...">
                    </div>
                    <div class="form-group">
                        <label>Mô tả chi tiết</label>
                        <textarea name="mo_ta" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
                </form>
            </div>

            <div class="card">
                <h2>Danh sách sản phẩm</h2>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tên sản phẩm</th>
                                <th>Tồn kho</th>
                                <th>Giá &amp; Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td>
                                        <a href="product.php?id=<?= (int)$p['ID'] ?>"><strong><?= e($p['TEN']) ?></strong></a>
                                        <div class="muted small"><?= e($p['TEN_DANH_MUC']) ?> • <?= e($p['TEN_NCC']) ?></div>
                                    </td>
                                    <td><strong><?= format_qty($p['TON_KHO']) ?></strong> <?= e($p['DON_VI']) ?></td>
                                    <td>
                                        <form method="post" class="admin-inline-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="toggle_product">
                                            <input type="hidden" name="product_id" value="<?= (int)$p['ID'] ?>">
                                            <input type="number" name="gia_ban" value="<?= (int)$p['GIA_BAN'] ?>" min="1000" step="500" style="width:110px">
                                            <select name="trang_thai">
                                                <option value="DANG_BAN" <?= $p['TRANG_THAI'] === 'DANG_BAN' ? 'selected' : '' ?>>DANG_BAN</option>
                                                <option value="NGUNG_BAN" <?= $p['TRANG_THAI'] === 'NGUNG_BAN' ? 'selected' : '' ?>>NGUNG_BAN</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-outline">Lưu</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php elseif ($tab === 'batches'): ?>
        <div class="admin-split">
            <div class="card">
                <h2>Nhập lô thu hoạch mới</h2>
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add_batch">
                    <div class="form-group">
                        <label>Sản phẩm</label>
                        <select name="san_pham_id" required>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= (int)$p['ID'] ?>"><?= e($p['TEN']) ?> (<?= e($p['DON_VI']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Mã lô (duy nhất)</label>
                            <input type="text" name="ma_lo" required placeholder="VD: LO-NEW-261202">
                        </div>
                        <div class="form-group">
                            <label>Nơi trồng</label>
                            <input type="text" name="noi_trong" placeholder="VD: Đà Lạt, Lâm Đồng">
                        </div>
                        <div class="form-group">
                            <label>Ngày thu hoạch</label>
                            <input type="date" name="ngay_thu_hoach" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="form-group">
                            <label>Ngày hết hạn</label>
                            <input type="date" name="ngay_het_han" value="<?= date('Y-m-d', strtotime('+7 days')) ?>">
                        </div>
                        <div class="form-group">
                            <label>Số lượng nhập</label>
                            <input type="number" name="so_luong_nhap" min="1" step="0.5" required>
                        </div>
                        <div class="form-group">
                            <label>Giá vốn (VNĐ)</label>
                            <input type="number" name="gia_von" min="0" step="500" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Nhập lô vào kho</button>
                </form>
            </div>

            <div class="card">
                <h2>Danh sách lô hàng</h2>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Mã lô</th>
                                <th>Sản phẩm</th>
                                <th>Nơi trồng</th>
                                <th>Thu hoạch / HSD</th>
                                <th>Còn / Nhập</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($batches as $b): ?>
                                <tr>
                                    <td><code><?= e($b['MA_LO']) ?></code></td>
                                    <td><?= e($b['TEN_SAN_PHAM']) ?></td>
                                    <td><?= e($b['NOI_TRONG'] ?: '—') ?></td>
                                    <td class="small">
                                        <?= format_oracle_date($b['NGAY_THU_HOACH']) ?> → <?= format_oracle_date($b['NGAY_HET_HAN']) ?>
                                    </td>
                                    <td><strong><?= format_qty($b['SO_LUONG_CON']) ?></strong> / <?= format_qty($b['SO_LUONG_NHAP']) ?> <?= e($b['DON_VI']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
