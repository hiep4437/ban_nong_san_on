<?php
/**
 * Customer order history, payment & shipping tracking, and order cancellation (restoring LO_HANG).
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$user = require_login('/auth/login.php?next=/orders/index.php');
$pdo = db();
$uid = (int)$user['ID'];

// Cancel order if still CHO_XAC_NHAN
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {
    verify_csrf();
    $orderId = (int)($_POST['order_id'] ?? 0);

    try {
        db_transaction(function (PDO $pdo) use ($uid, $orderId): void {
            $oStmt = $pdo->prepare('SELECT ID, TRANG_THAI FROM DON_HANG WHERE ID = :id AND NGUOI_DUNG_ID = :uid FOR UPDATE');
            $oStmt->execute([':id' => $orderId, ':uid' => $uid]);
            $order = $oStmt->fetch();
            if (!$order) {
                throw new RuntimeException('Không tìm thấy đơn hàng.');
            }
            if ($order['TRANG_THAI'] !== 'CHO_XAC_NHAN') {
                throw new RuntimeException('Chỉ có thể hủy đơn hàng ở trạng thái Chờ xác nhận.');
            }

            // Restore stock into LO_HANG respecting SO_LUONG_CON <= SO_LUONG_NHAP
            $itemsStmt = $pdo->prepare('SELECT SAN_PHAM_ID, SO_LUONG FROM CHI_TIET_DON_HANG WHERE DON_HANG_ID = :dh');
            $itemsStmt->execute([':dh' => $orderId]);
            $orderItems = $itemsStmt->fetchAll();

            $batchStmt = $pdo->prepare(
                'SELECT ID, SO_LUONG_NHAP, SO_LUONG_CON
                 FROM LO_HANG
                 WHERE SAN_PHAM_ID = :sp AND SO_LUONG_CON < SO_LUONG_NHAP
                 ORDER BY ID DESC
                 FOR UPDATE'
            );
            $updBatch = $pdo->prepare('UPDATE LO_HANG SET SO_LUONG_CON = :con WHERE ID = :id');

            foreach ($orderItems as $oi) {
                $toRestore = (float)$oi['SO_LUONG'];
                $batchStmt->execute([':sp' => (int)$oi['SAN_PHAM_ID']]);
                foreach ($batchStmt->fetchAll() as $b) {
                    if ($toRestore <= 0) {
                        break;
                    }
                    $capacity = (float)$b['SO_LUONG_NHAP'] - (float)$b['SO_LUONG_CON'];
                    $addBack = min($capacity, $toRestore);
                    $updBatch->execute([
                        ':con' => (float)$b['SO_LUONG_CON'] + $addBack,
                        ':id'  => (int)$b['ID'],
                    ]);
                    $toRestore -= $addBack;
                }
            }

            $pdo->prepare("UPDATE DON_HANG SET TRANG_THAI = 'DA_HUY' WHERE ID = :id")->execute([':id' => $orderId]);
            $pdo->prepare("UPDATE THANH_TOAN SET TRANG_THAI = 'THAT_BAI' WHERE DON_HANG_ID = :id AND TRANG_THAI = 'CHO_THANH_TOAN'")
                ->execute([':id' => $orderId]);
            $pdo->prepare("UPDATE VAN_CHUYEN SET TRANG_THAI = 'THAT_BAI' WHERE DON_HANG_ID = :id AND TRANG_THAI = 'CHO_LAY_HANG'")
                ->execute([':id' => $orderId]);
        });
        set_flash('success', "Đã hủy đơn hàng #{$orderId} và hoàn tồn kho.");
    } catch (Throwable $e) {
        set_flash('danger', $e->getMessage());
    }
    redirect('/orders/index.php');
}

$ordersStmt = $pdo->prepare(
    "SELECT dh.*,
            tt.PHUONG_THUC, tt.TRANG_THAI AS TT_TRANG_THAI, tt.MA_GIAO_DICH,
            vc.DON_VI_VAN_CHUYEN, vc.MA_VAN_DON, vc.TRANG_THAI AS VC_TRANG_THAI
     FROM DON_HANG dh
     LEFT JOIN THANH_TOAN tt ON tt.DON_HANG_ID = dh.ID
     LEFT JOIN VAN_CHUYEN vc ON vc.DON_HANG_ID = dh.ID
     WHERE dh.NGUOI_DUNG_ID = :uid
     ORDER BY dh.NGAY_DAT DESC, dh.ID DESC"
);
$ordersStmt->execute([':uid' => $uid]);
$orders = $ordersStmt->fetchAll();

$itemsByOrder = [];
if (!empty($orders)) {
    $ids = array_map(fn($o) => (int)$o['ID'], $orders);
    $phs = [];
    $params = [];
    foreach ($ids as $i => $oid) {
        $ph = ':o' . $i;
        $phs[] = $ph;
        $params[$ph] = $oid;
    }
    $dStmt = $pdo->prepare(
        'SELECT * FROM CHI_TIET_DON_HANG WHERE DON_HANG_ID IN (' . implode(',', $phs) . ') ORDER BY ID'
    );
    $dStmt->execute($params);
    foreach ($dStmt->fetchAll() as $row) {
        $itemsByOrder[(int)$row['DON_HANG_ID']][] = $row;
    }
}

$highlightId = (int)($_GET['highlight'] ?? 0);
$pageTitle = 'Đơn hàng của tôi — Nông Sản Xanh';
$activeNav = 'orders';
require __DIR__ . '/../includes/header.php';
?>

<div class="container section">
    <div class="page-head">
        <h1><i class="fa-solid fa-list-check"></i> Đơn hàng của tôi</h1>
        <a href="/catalog/index.php" class="btn btn-outline">Tiếp tục mua sắm</a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-box-open"></i></div>
            <h3>Bạn chưa có đơn hàng nào</h3>
            <p>Hãy đặt những sản phẩm nông sản sạch đầu tiên ngay hôm nay!</p>
            <a href="/catalog/index.php" class="btn btn-primary">Mua sắm ngay</a>
        </div>
    <?php else: ?>
        <div class="orders-stack">
            <?php foreach ($orders as $o): ?>
                <?php
                $oid = (int)$o['ID'];
                $oMeta = order_status_meta($o['TRANG_THAI']);
                $pMeta = payment_status_meta((string)($o['TT_TRANG_THAI'] ?? 'CHO_THANH_TOAN'));
                $sMeta = shipping_status_meta((string)($o['VC_TRANG_THAI'] ?? 'CHO_LAY_HANG'));
                $oItems = $itemsByOrder[$oid] ?? [];
                ?>
                <div class="card order-card <?= $highlightId === $oid ? 'order-highlight' : '' ?>">
                    <div class="order-head">
                        <div>
                            <h3>Đơn hàng #<?= $oid ?></h3>
                            <span class="muted small">Đặt lúc <?= format_oracle_date($o['NGAY_DAT'], 'd/m/Y H:i') ?></span>
                        </div>
                        <div class="order-badges">
                            <span class="badge <?= e($oMeta['class']) ?>"><?= e($oMeta['label']) ?></span>
                        </div>
                    </div>

                    <div class="order-info-grid">
                        <div>
                            <strong>Người nhận:</strong> <?= e($o['TEN_NGUOI_NHAN']) ?> (<?= e($o['SO_DIEN_THOAI_NHAN']) ?>)<br>
                            <strong>Địa chỉ:</strong> <?= e($o['DIA_CHI_GIAO']) ?>
                        </div>
                        <div>
                            <strong>Thanh toán:</strong> <?= e(payment_method_label((string)$o['PHUONG_THUC'])) ?>
                            <span class="badge <?= e($pMeta['class']) ?>"><?= e($pMeta['label']) ?></span>
                            <?php if (!empty($o['MA_GIAO_DICH'])): ?>
                                <div class="muted small">Mã GD: <code><?= e($o['MA_GIAO_DICH']) ?></code></div>
                            <?php endif; ?>
                            <strong>Vận chuyển:</strong> <?= e($o['DON_VI_VAN_CHUYEN'] ?: '—') ?>
                            <?php if (!empty($o['MA_VAN_DON'])): ?>
                                (<code><?= e($o['MA_VAN_DON']) ?></code>)
                            <?php endif; ?>
                            <span class="badge <?= e($sMeta['class']) ?>"><?= e($sMeta['label']) ?></span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-compact">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Đơn giá</th>
                                    <th>Số lượng</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($oItems as $it): ?>
                                    <tr>
                                        <td><a href="/catalog/product.php?id=<?= (int)$it['SAN_PHAM_ID'] ?>"><?= e($it['TEN_SAN_PHAM']) ?></a></td>
                                        <td><?= format_vnd($it['DON_GIA']) ?> / <?= e($it['DON_VI']) ?></td>
                                        <td><?= format_qty($it['SO_LUONG']) ?></td>
                                        <td><strong><?= format_vnd($it['THANH_TIEN']) ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="order-foot">
                        <div class="order-totals">
                            <span>Tiền hàng: <?= format_vnd($o['TIEN_HANG']) ?></span> •
                            <span>Phí ship: <?= format_vnd($o['PHI_GIAO_HANG']) ?></span> •
                            <strong>Tổng cộng: <span class="price"><?= format_vnd($o['TONG_TIEN']) ?></span></strong>
                        </div>
                        <?php if ($o['TRANG_THAI'] === 'CHO_XAC_NHAN'): ?>
                            <form method="post" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng #<?= $oid ?>?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="cancel">
                                <input type="hidden" name="order_id" value="<?= $oid ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Hủy đơn hàng</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
