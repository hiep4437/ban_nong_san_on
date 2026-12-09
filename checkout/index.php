<?php
/**
 * Checkout page: select/enter delivery address (DIA_CHI), choose payment (THANH_TOAN),
 * and atomically place order (DON_HANG, CHI_TIET_DON_HANG, VAN_CHUYEN).
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$user = require_login('/auth/login.php?next=/checkout/index.php');
$pdo = db();

$pendingPayment = null;
$pendingPaymentId = (int)($_GET['payment_confirm'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'confirm_payment') {
    verify_csrf();
    $orderId = (int)($_POST['order_id'] ?? 0);

    try {
        db_transaction(function (PDO $pdo) use ($user, $orderId): void {
            $stmt = $pdo->prepare(
                "SELECT tt.ID
                 FROM THANH_TOAN tt
                 JOIN DON_HANG dh ON dh.ID = tt.DON_HANG_ID
                 WHERE tt.DON_HANG_ID = :id
                   AND dh.NGUOI_DUNG_ID = :uid
                   AND tt.PHUONG_THUC IN ('CHUYEN_KHOAN', 'ONLINE')"
            );
            $stmt->execute([':id' => $orderId, ':uid' => (int)$user['ID']]);
            if (!$stmt->fetch()) {
                throw new RuntimeException('Không tìm thấy đơn hàng chờ thanh toán chuyển khoản.');
            }

            $pdo->prepare(
                "UPDATE THANH_TOAN
                 SET TRANG_THAI = 'CHO_THANH_TOAN'
                 WHERE DON_HANG_ID = :id"
            )->execute([':id' => $orderId]);
        });
        unset($_SESSION['_pending_payment']);
        set_flash('info', "Đã ghi nhận bạn đã chuyển khoản cho đơn hàng #{$orderId}. Trạng thái thanh toán đang chờ người có quyền xác nhận.");
        redirect('/orders/index.php?highlight=' . $orderId);
    } catch (Throwable $e) {
        set_flash('danger', $e->getMessage());
        redirect('/checkout/index.php?payment_confirm=' . $orderId);
    }
}

if ($pendingPaymentId > 0) {
    $stmt = $pdo->prepare(
        "SELECT dh.ID, dh.TONG_TIEN, tt.PHUONG_THUC, tt.TRANG_THAI
         FROM DON_HANG dh
         JOIN THANH_TOAN tt ON tt.DON_HANG_ID = dh.ID
         WHERE dh.ID = :id AND dh.NGUOI_DUNG_ID = :uid"
    );
    $stmt->execute([':id' => $pendingPaymentId, ':uid' => (int)$user['ID']]);
    $paymentOrder = $stmt->fetch();
    if ($paymentOrder && in_array((string)$paymentOrder['PHUONG_THUC'], ['CHUYEN_KHOAN', 'ONLINE'], true)) {
        $pendingPayment = $paymentOrder;
    } else {
        redirect('/orders/index.php?highlight=' . $pendingPaymentId);
    }
}

$items = cart_get_items();
if (empty($items) && $pendingPayment === null) {
    set_flash('warning', 'Giỏ hàng đang trống. Vui lòng chọn sản phẩm trước khi thanh toán.');
    redirect('/catalog/index.php');
}

$addrStmt = $pdo->prepare('SELECT * FROM DIA_CHI WHERE NGUOI_DUNG_ID = :uid ORDER BY MAC_DINH DESC, ID DESC');
$addrStmt->execute([':uid' => (int)$user['ID']]);
$addresses = $addrStmt->fetchAll();

$subtotal = 0.0;
foreach ($items as $it) {
    $subtotal += (float)$it['THANH_TIEN'];
}
$shippingFee = compute_shipping_fee($subtotal);
$discount = 0.0;
$grandTotal = $subtotal + $shippingFee - $discount;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $selectedAddrId = (string)($_POST['address_id'] ?? 'new');
    $paymentMethod = (string)($_POST['payment_method'] ?? 'TIEN_MAT');
    if (!in_array($paymentMethod, ['TIEN_MAT', 'CHUYEN_KHOAN', 'ONLINE'], true)) {
        $paymentMethod = 'TIEN_MAT';
    }
    if ($paymentMethod === 'ONLINE') {
        $paymentMethod = 'CHUYEN_KHOAN';
    }

    try {
        $orderId = db_transaction(function (PDO $pdo) use ($user, $selectedAddrId, $paymentMethod): int {
            $uid = (int)$user['ID'];
            $diaChiId = null;
            $tenNguoiNhan = '';
            $sdtNhan = '';
            $diaChiGiao = '';

            // Nếu trình duyệt gửi "new" nhưng người dùng chưa nhập gì,
            // tự dùng địa chỉ mặc định đã lưu để không chặn đặt hàng.
            if ($selectedAddrId === 'new') {
                $newAddressValues = [
                    trim((string)($_POST['ten_nguoi_nhan'] ?? '')),
                    trim((string)($_POST['so_dien_thoai'] ?? '')),
                    trim((string)($_POST['tinh_thanh'] ?? '')),
                    trim((string)($_POST['quan_huyen'] ?? '')),
                    trim((string)($_POST['phuong_xa'] ?? '')),
                    trim((string)($_POST['dia_chi_chi_tiet'] ?? '')),
                ];
                if (count(array_filter($newAddressValues, static fn(string $value): bool => $value !== '')) === 0) {
                    $fallbackStmt = $pdo->prepare(
                        'SELECT ID FROM DIA_CHI WHERE NGUOI_DUNG_ID = :uid ORDER BY MAC_DINH DESC, ID DESC FETCH FIRST 1 ROW ONLY'
                    );
                    $fallbackStmt->execute([':uid' => $uid]);
                    $fallbackId = $fallbackStmt->fetchColumn();
                    if ($fallbackId !== false) {
                        $selectedAddrId = (string)$fallbackId;
                    }
                }
            }

            if ($selectedAddrId !== 'new' && ctype_digit($selectedAddrId)) {
                $aStmt = $pdo->prepare('SELECT * FROM DIA_CHI WHERE ID = :id AND NGUOI_DUNG_ID = :uid');
                $aStmt->execute([':id' => (int)$selectedAddrId, ':uid' => $uid]);
                $addr = $aStmt->fetch();
                if (!$addr) {
                    throw new RuntimeException('Địa chỉ giao hàng đã chọn không hợp lệ.');
                }
                $diaChiId = (int)$addr['ID'];
                $tenNguoiNhan = $addr['TEN_NGUOI_NHAN'];
                $sdtNhan = $addr['SO_DIEN_THOAI'];
                $diaChiGiao = "{$addr['DIA_CHI_CHI_TIET']}, {$addr['PHUONG_XA']}, {$addr['QUAN_HUYEN']}, {$addr['TINH_THANH']}";
            } else {
                $tenNguoiNhan = trim((string)($_POST['ten_nguoi_nhan'] ?? ''));
                $sdtNhan = trim((string)($_POST['so_dien_thoai'] ?? ''));
                $tinh = trim((string)($_POST['tinh_thanh'] ?? ''));
                $quan = trim((string)($_POST['quan_huyen'] ?? ''));
                $phuong = trim((string)($_POST['phuong_xa'] ?? ''));
                $chiTiet = trim((string)($_POST['dia_chi_chi_tiet'] ?? ''));

                if ($tenNguoiNhan === '' || $sdtNhan === '' || $tinh === '' || $quan === '' || $phuong === '' || $chiTiet === '') {
                    throw new RuntimeException('Vui lòng điền đầy đủ thông tin địa chỉ nhận hàng.');
                }

                $diaChiGiao = "{$chiTiet}, {$phuong}, {$quan}, {$tinh}";

                if (!empty($_POST['save_address'])) {
                    $hasAddr = (int)$pdo->query("SELECT COUNT(*) FROM DIA_CHI WHERE NGUOI_DUNG_ID = {$uid}")->fetchColumn();
                    $isDefault = $hasAddr === 0 ? 'Y' : 'N';
                    $pdo->prepare(
                        'INSERT INTO DIA_CHI (NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)
                         VALUES (:uid, :ten, :sdt, :tinh, :quan, :phuong, :ct, :def)'
                    )->execute([
                        ':uid' => $uid,
                        ':ten' => $tenNguoiNhan,
                        ':sdt' => $sdtNhan,
                        ':tinh' => $tinh,
                        ':quan' => $quan,
                        ':phuong' => $phuong,
                        ':ct' => $chiTiet,
                        ':def' => $isDefault,
                    ]);
                    $diaChiId = db_last_insert_id($pdo, 'DIA_CHI');
                }
            }

            // Re-read cart from DB inside transaction
            $cartStmt = $pdo->prepare(
                "SELECT gh.ID AS GIO_HANG_ID, ct.SAN_PHAM_ID, ct.SO_LUONG,
                        sp.TEN, sp.DON_VI, sp.GIA_BAN, sp.TRANG_THAI
                 FROM GIO_HANG gh
                 JOIN CHI_TIET_GIO_HANG ct ON ct.GIO_HANG_ID = gh.ID
                 JOIN SAN_PHAM sp ON sp.ID = ct.SAN_PHAM_ID
                 WHERE gh.NGUOI_DUNG_ID = :uid"
            );
            $cartStmt->execute([':uid' => $uid]);
            $cartRows = $cartStmt->fetchAll();

            if (empty($cartRows)) {
                throw new RuntimeException('Giỏ hàng của bạn đang trống.');
            }

            $tienHang = 0.0;
            $cartId = (int)$cartRows[0]['GIO_HANG_ID'];

            foreach ($cartRows as $row) {
                if ($row['TRANG_THAI'] !== 'DANG_BAN') {
                    throw new RuntimeException("Sản phẩm \"{$row['TEN']}\" đã ngừng bán.");
                }
                $qty = (float)$row['SO_LUONG'];
                $price = (float)$row['GIA_BAN'];
                $tienHang += $qty * $price;
            }

            $phiShip = compute_shipping_fee($tienHang);
            $giamGia = 0.0;
            $tongTien = $tienHang + $phiShip - $giamGia;

            // Insert DON_HANG
            $insOrder = $pdo->prepare(
                "INSERT INTO DON_HANG (NGUOI_DUNG_ID, DIA_CHI_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI_NHAN, DIA_CHI_GIAO, TIEN_HANG, PHI_GIAO_HANG, GIAM_GIA, TONG_TIEN, TRANG_THAI)
                 VALUES (:uid, :dcid, :ten, :sdt, :dcgiao, :tienhang, :phiship, :giamgia, :tong, 'CHO_XAC_NHAN')"
            );
            $insOrder->execute([
                ':uid' => $uid,
                ':dcid' => $diaChiId,
                ':ten' => $tenNguoiNhan,
                ':sdt' => $sdtNhan,
                ':dcgiao' => $diaChiGiao,
                ':tienhang' => $tienHang,
                ':phiship' => $phiShip,
                ':giamgia' => $giamGia,
                ':tong' => $tongTien,
            ]);
            $newOrderId = db_last_insert_id($pdo, 'DON_HANG');

            // Insert order details and deduct product stock.
            $insDetail = $pdo->prepare(
                'INSERT INTO CHI_TIET_DON_HANG (DON_HANG_ID, SAN_PHAM_ID, TEN_SAN_PHAM, DON_VI, DON_GIA, SO_LUONG, THANH_TIEN)
                 VALUES (:dh, :sp, :ten, :dv, :gia, :sl, :tt)'
            );
            $lockStock = $pdo->prepare('SELECT TON_KHO FROM SAN_PHAM WHERE ID = :sp FOR UPDATE');
            $updStock = $pdo->prepare('UPDATE SAN_PHAM SET TON_KHO = TON_KHO - :qty WHERE ID = :sp');

            foreach ($cartRows as $row) {
                $spId = (int)$row['SAN_PHAM_ID'];
                $need = (float)$row['SO_LUONG'];
                $price = (float)$row['GIA_BAN'];
                $lineTotal = $need * $price;

                $lockStock->execute([':sp' => $spId]);
                $available = $lockStock->fetchColumn();
                if ($available === false || (float)$available < $need) {
                    throw new RuntimeException("Sản phẩm \"{$row['TEN']}\" không đủ tồn kho.");
                }
                $updStock->execute([':qty' => $need, ':sp' => $spId]);

                $insDetail->execute([
                    ':dh'  => $newOrderId,
                    ':sp'  => $spId,
                    ':ten' => $row['TEN'],
                    ':dv'  => $row['DON_VI'],
                    ':gia' => $price,
                    ':sl'  => $need,
                    ':tt'  => $lineTotal,
                ]);
            }

            // Insert THANH_TOAN
            $txCode = $paymentMethod === 'TIEN_MAT' ? null : ('NSX-' . $newOrderId . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)));
            $pdo->prepare(
                "INSERT INTO THANH_TOAN (DON_HANG_ID, PHUONG_THUC, SO_TIEN, TRANG_THAI, MA_GIAO_DICH)
                 VALUES (:dh, :pt, :st, 'CHO_THANH_TOAN', :ma)"
            )->execute([
                ':dh' => $newOrderId,
                ':pt' => $paymentMethod,
                ':st' => $tongTien,
                ':ma' => $txCode,
            ]);

            // Insert VAN_CHUYEN
            $waybill = 'VD' . date('ymd') . str_pad((string)$newOrderId, 5, '0', STR_PAD_LEFT);
            $pdo->prepare(
                "INSERT INTO VAN_CHUYEN (DON_HANG_ID, DON_VI_VAN_CHUYEN, MA_VAN_DON, TRANG_THAI)
                 VALUES (:dh, :dv, :mvd, 'CHO_LAY_HANG')"
            )->execute([
                ':dh'  => $newOrderId,
                ':dv'  => 'Giao Hàng Nông Sản Lạnh',
                ':mvd' => $waybill,
            ]);

            // Clear cart
            $pdo->prepare('DELETE FROM CHI_TIET_GIO_HANG WHERE GIO_HANG_ID = :gid')->execute([':gid' => $cartId]);

            return $newOrderId;
        });

        if ($paymentMethod === 'CHUYEN_KHOAN') {
            $_SESSION['_pending_payment'] = $orderId;
            set_flash('success', "Đặt hàng thành công! Mã đơn hàng #{$orderId} đã được ghi nhận.");
            redirect('/checkout/index.php?payment_confirm=' . $orderId);
        }
        set_flash('success', "Đặt hàng thành công! Mã đơn hàng #{$orderId} đã được ghi nhận.");
        redirect('/orders/index.php?highlight=' . $orderId);
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$pageTitle = 'Thanh toán — Nông Sản Xanh';
$activeNav = 'cart';
require __DIR__ . '/../includes/header.php';
?>

<div class="container section">
    <div class="page-head">
        <h1><i class="fa-solid fa-box"></i> Xác nhận &amp; Thanh toán</h1>
        <a href="<?= e(app_url('/cart/index.php')) ?>" class="btn btn-outline">← Quay lại giỏ hàng</a>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><span><?= e($error) ?></span></div>
    <?php endif; ?>

    <form method="post" class="checkout-layout">
        <?= csrf_field() ?>

        <div class="checkout-main">
            <div class="card">
                <h2>1. Địa chỉ nhận hàng</h2>

                <?php if (!empty($addresses)): ?>
                    <div class="address-options">
                        <?php foreach ($addresses as $idx => $addr): ?>
                            <label class="radio-card">
                                <input type="radio" name="address_id" value="<?= (int)$addr['ID'] ?>"
                                    <?= ($idx === 0) ? 'checked' : '' ?>
                                    onchange="toggleNewAddress(false)">
                                <div>
                                    <strong><?= e($addr['TEN_NGUOI_NHAN']) ?></strong> — <?= e($addr['SO_DIEN_THOAI']) ?>
                                    <?php if ($addr['MAC_DINH'] === 'Y'): ?>
                                        <span class="badge badge-success">Mặc định</span>
                                    <?php endif; ?>
                                    <div class="muted"><?= e($addr['DIA_CHI_CHI_TIET']) ?>, <?= e($addr['PHUONG_XA']) ?>, <?= e($addr['QUAN_HUYEN']) ?>, <?= e($addr['TINH_THANH']) ?></div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                        <label class="radio-card">
                            <input type="radio" name="address_id" value="new" onchange="toggleNewAddress(true)">
                            <div><strong>+ Giao tới địa chỉ mới</strong></div>
                        </label>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="address_id" value="new">
                <?php endif; ?>

                <div id="new-address-fields" class="new-address-box <?= empty($addresses) ? '' : 'hidden' ?>">
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="ten_nguoi_nhan">Tên người nhận</label>
                            <input type="text" id="ten_nguoi_nhan" name="ten_nguoi_nhan" value="<?= e($user['HO_TEN']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="so_dien_thoai">Số điện thoại</label>
                            <input type="text" id="so_dien_thoai" name="so_dien_thoai" value="<?= e($user['SO_DIEN_THOAI']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="tinh_thanh">Tỉnh / Thành phố</label>
                            <input type="text" id="tinh_thanh" name="tinh_thanh" placeholder="VD: TP. Hồ Chí Minh">
                        </div>
                        <div class="form-group">
                            <label for="quan_huyen">Quận / Huyện</label>
                            <input type="text" id="quan_huyen" name="quan_huyen" placeholder="VD: Quận 1">
                        </div>
                        <div class="form-group">
                            <label for="phuong_xa">Phường / Xã</label>
                            <input type="text" id="phuong_xa" name="phuong_xa" placeholder="VD: Phường Bến Nghé">
                        </div>
                        <div class="form-group">
                            <label for="dia_chi_chi_tiet">Số nhà, tên đường</label>
                            <input type="text" id="dia_chi_chi_tiet" name="dia_chi_chi_tiet" placeholder="VD: 25 Lê Lợi">
                        </div>
                    </div>
                    <label class="checkbox-inline">
                        <input type="checkbox" name="save_address" value="1" checked>
                        Lưu địa chỉ này vào sổ địa chỉ của tôi
                    </label>
                </div>
            </div>

            <div class="card section-gap">
                <h2>2. Phương thức thanh toán</h2>
                <div class="address-options">
                    <label class="radio-card">
                        <input type="radio" name="payment_method" value="TIEN_MAT" checked>
                        <div>
                            <strong>Thanh toán khi nhận hàng (COD)</strong>
                            <div class="muted">Kiểm tra độ tươi nông sản trước khi thanh toán tiền mặt.</div>
                        </div>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="payment_method" value="CHUYEN_KHOAN">
                        <div>
                            <strong>Chuyển khoản ngân hàng / QR / Ví điện tử</strong>
                            <div class="muted">Quét mã QR VietQR sau khi xác nhận đặt hàng.</div>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <aside class="card summary-card">
            <h3>Đơn hàng (<?= count($items) ?> sản phẩm)</h3>
            <div class="checkout-items">
                <?php foreach ($items as $it): ?>
                    <div class="checkout-item">
                        <div>
                            <strong><?= e($it['TEN']) ?></strong>
                            <div class="muted small"><?= format_qty($it['SO_LUONG']) ?> <?= e($it['DON_VI']) ?> × <?= format_vnd($it['GIA_BAN']) ?></div>
                        </div>
                        <span><?= format_vnd($it['THANH_TIEN']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <hr>
            <div class="summary-row">
                <span>Tiền hàng</span>
                <span><?= format_vnd($subtotal) ?></span>
            </div>
            <div class="summary-row">
                <span>Phí giao hàng</span>
                <span><?= $shippingFee == 0.0 ? '<strong class="text-success">Miễn phí</strong>' : format_vnd($shippingFee) ?></span>
            </div>
            <hr>
            <div class="summary-row summary-total">
                <span>Tổng cộng</span>
                <strong><?= format_vnd($grandTotal) ?></strong>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Xác nhận đặt hàng</button>
        </aside>
    </form>
</div>

<?php if ($pendingPayment !== null): ?>
    <?php
    $qrAmount = (int)round((float)$pendingPayment['TONG_TIEN']);
    $qrDescription = 'Thanh toan don hang #' . (int)$pendingPayment['ID'];
    $qrUrl = 'https://vietqr.app/img'
        . '?acc=66662299999'
        . '&bank=Techcombank'
        . '&amount=' . $qrAmount
        . '&des=' . rawurlencode($qrDescription)
        . '&fullacc=true'
        . '&holder=' . rawurlencode('DAM MINH GIANG')
        . '&template=standee';
    ?>
    <div class="payment-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="payment-modal-title">
        <div class="payment-modal">
            <div class="payment-modal-head">
                <div>
                    <span class="payment-kicker">Thanh toán đơn hàng</span>
                    <h2 id="payment-modal-title">Quét mã QR VietQR</h2>
                </div>
                <strong class="payment-order">#<?= (int)$pendingPayment['ID'] ?></strong>
            </div>
            <div class="payment-modal-body">
                <div class="payment-qr">
                    <img src="<?= e($qrUrl) ?>" alt="Mã QR thanh toán đơn hàng #<?= (int)$pendingPayment['ID'] ?>">
                </div>
                <div class="payment-info">
                    <p>Ngân hàng <strong>Techcombank</strong></p>
                    <p>Số tài khoản <strong>66662299999</strong></p>
                    <p>Chủ tài khoản <strong>DAM MINH GIANG</strong></p>
                    <p>Nội dung <strong><?= e($qrDescription) ?></strong></p>
                    <div class="payment-amount"><?= format_vnd($qrAmount) ?></div>
                </div>
            </div>
            <form method="post" class="payment-modal-actions">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="confirm_payment">
                <input type="hidden" name="order_id" value="<?= (int)$pendingPayment['ID'] ?>">
                <button type="submit" class="btn btn-primary btn-block btn-lg">Xác nhận đã chuyển khoản</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<script>
function toggleNewAddress(show) {
    const el = document.getElementById('new-address-fields');
    if (el) el.classList.toggle('hidden', !show);
}
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
