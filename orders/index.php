<?php
/**
 * Customer order history, payment & shipping tracking, and order cancellation.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$user = require_login('/auth/login.php?next=/orders/index.php');
$pdo = db();
$uid = (int)$user['ID'];
$hasOrderReviewColumn = (int)$pdo->query(
    "SELECT COUNT(*) FROM USER_TAB_COLUMNS WHERE TABLE_NAME = 'DANH_GIA' AND COLUMN_NAME = 'DON_HANG_ID'"
)->fetchColumn() > 0;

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

            restore_order_stock($pdo, $orderId);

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

// Chỉ khách đã nhận hàng mới được đánh giá sản phẩm trong đơn.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'review') {
    verify_csrf();
    $orderId = (int)($_POST['order_id'] ?? 0);
    $productId = (int)($_POST['product_id'] ?? 0);
    $rating = max(1, min(5, (int)($_POST['so_sao'] ?? 5)));
    $content = trim((string)($_POST['noi_dung'] ?? ''));

    try {
        if (!$hasOrderReviewColumn) {
            throw new RuntimeException('Cơ sở dữ liệu chưa cập nhật chức năng đánh giá đơn hàng. Hãy chạy migration 2026-12-09-order-reviews.sql.');
        }
        if ($orderId <= 0 || $productId <= 0 || $content === '') {
            throw new RuntimeException('Vui lòng chọn số sao và nhập nhận xét.');
        }

        $itemStmt = $pdo->prepare(
            "SELECT 1 FROM DON_HANG dh
             JOIN CHI_TIET_DON_HANG ct ON ct.DON_HANG_ID = dh.ID
             WHERE dh.ID = :order_id AND dh.NGUOI_DUNG_ID = :uid
               AND dh.TRANG_THAI = 'DA_GIAO' AND ct.SAN_PHAM_ID = :product_id"
        );
        $itemStmt->execute([
            ':order_id' => $orderId,
            ':uid' => $uid,
            ':product_id' => $productId,
        ]);
        if (!$itemStmt->fetchColumn()) {
            throw new RuntimeException('Bạn chỉ có thể đánh giá sản phẩm thuộc đơn đã giao thành công.');
        }

        $reviewStmt = $pdo->prepare(
            'SELECT ID FROM DANH_GIA
             WHERE NGUOI_DUNG_ID = :uid AND DON_HANG_ID = :order_id AND SAN_PHAM_ID = :product_id'
        );
        $reviewStmt->execute([':uid' => $uid, ':order_id' => $orderId, ':product_id' => $productId]);
        $reviewId = $reviewStmt->fetchColumn();

        if ($reviewId) {
            $pdo->prepare(
                'UPDATE DANH_GIA SET SO_SAO = :rating, NOI_DUNG = :content,
                 NGAY_TAO = SYSTIMESTAMP WHERE ID = :id'
            )->execute([':rating' => $rating, ':content' => $content, ':id' => (int)$reviewId]);
            set_flash('success', 'Đã cập nhật đánh giá cho sản phẩm.');
        } else {
            $pdo->prepare(
                'INSERT INTO DANH_GIA (NGUOI_DUNG_ID, SAN_PHAM_ID, DON_HANG_ID, SO_SAO, NOI_DUNG)
                 VALUES (:uid, :product_id, :order_id, :rating, :content)'
            )->execute([
                ':uid' => $uid, ':product_id' => $productId, ':order_id' => $orderId,
                ':rating' => $rating, ':content' => $content,
            ]);
            set_flash('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
        }
    } catch (Throwable $e) {
        set_flash('danger', $e->getMessage());
    }
    redirect('/orders/index.php#order-' . $orderId);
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
$reviewsByOrderProduct = [];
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

    if ($hasOrderReviewColumn) {
        $reviewStmt = $pdo->prepare(
            'SELECT DON_HANG_ID, SAN_PHAM_ID, SO_SAO, NOI_DUNG
             FROM DANH_GIA WHERE NGUOI_DUNG_ID = :uid AND DON_HANG_ID IN (' . implode(',', $phs) . ')'
        );
        $reviewStmt->execute(array_merge([':uid' => $uid], $params));
        foreach ($reviewStmt->fetchAll() as $review) {
            $reviewsByOrderProduct[(int)$review['DON_HANG_ID']][(int)$review['SAN_PHAM_ID']] = $review;
        }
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
        <a href="<?= e(app_url('/catalog/index.php')) ?>" class="btn btn-outline">Tiếp tục mua sắm</a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-box-open"></i></div>
            <h3>Bạn chưa có đơn hàng nào</h3>
            <p>Hãy đặt những sản phẩm nông sản sạch đầu tiên ngay hôm nay!</p>
            <a href="<?= e(app_url('/catalog/index.php')) ?>" class="btn btn-primary">Mua sắm ngay</a>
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
                <div class="card order-card <?= $highlightId === $oid ? 'order-highlight' : '' ?>" id="order-<?= $oid ?>">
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
                                    <?php if ($o['TRANG_THAI'] === 'DA_GIAO'): ?><th>Đánh giá</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($oItems as $it): ?>
                                    <tr>
                                        <td><a href="<?= e(app_url('/catalog/product.php')) ?>?id=<?= (int)$it['SAN_PHAM_ID'] ?>"><?= e($it['TEN_SAN_PHAM']) ?></a></td>
                                        <td><?= format_vnd($it['DON_GIA']) ?> / <?= e($it['DON_VI']) ?></td>
                                        <td><?= format_qty($it['SO_LUONG']) ?></td>
                                        <td><strong><?= format_vnd($it['THANH_TIEN']) ?></strong></td>
                                        <?php if ($o['TRANG_THAI'] === 'DA_GIAO' && $hasOrderReviewColumn): ?>
                                            <?php $review = $reviewsByOrderProduct[$oid][(int)$it['SAN_PHAM_ID']] ?? null; ?>
                                            <td>
                                                <form method="post" class="order-review-form">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="action" value="review">
                                                    <input type="hidden" name="order_id" value="<?= $oid ?>">
                                                    <input type="hidden" name="product_id" value="<?= (int)$it['SAN_PHAM_ID'] ?>">
                                                    <select name="so_sao" aria-label="Số sao">
                                                        <?php for ($star = 5; $star >= 1; $star--): ?>
                                                            <option value="<?= $star ?>" <?= $review && (int)$review['SO_SAO'] === $star ? 'selected' : '' ?>><?= $star ?> sao</option>
                                                        <?php endfor; ?>
                                                    </select>
                                                    <textarea name="noi_dung" rows="2" placeholder="Nhận xét của bạn" required><?= e($review['NOI_DUNG'] ?? '') ?></textarea>
                                                    <button type="submit" class="btn btn-sm btn-primary"><?= $review ? 'Cập nhật' : 'Đánh giá' ?></button>
                                                </form>
                                            </td>
                                        <?php endif; ?>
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
