<?php
/**
 * Customer profile & address book management (NGUOI_DUNG & DIA_CHI).
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$user = require_login('/auth/login.php?next=/profile/index.php');
$pdo = db();
$uid = (int)$user['ID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'update_profile') {
        $hoTen = trim((string)($_POST['ho_ten'] ?? ''));
        $sdt = trim((string)($_POST['so_dien_thoai'] ?? ''));
        if ($hoTen === '') {
            set_flash('danger', 'Họ tên không được để trống.');
        } else {
            $pdo->prepare('UPDATE NGUOI_DUNG SET HO_TEN = :ten, SO_DIEN_THOAI = :sdt WHERE ID = :id')
                ->execute([':ten' => $hoTen, ':sdt' => $sdt !== '' ? $sdt : null, ':id' => $uid]);
            set_flash('success', 'Đã cập nhật thông tin cá nhân.');
        }
        redirect('/profile/index.php');
    }

    if ($action === 'add_address') {
        $ten = trim((string)($_POST['ten_nguoi_nhan'] ?? ''));
        $sdt = trim((string)($_POST['so_dien_thoai'] ?? ''));
        $tinh = trim((string)($_POST['tinh_thanh'] ?? ''));
        $quan = trim((string)($_POST['quan_huyen'] ?? ''));
        $phuong = trim((string)($_POST['phuong_xa'] ?? ''));
        $ct = trim((string)($_POST['dia_chi_chi_tiet'] ?? ''));
        $isDef = !empty($_POST['mac_dinh']) ? 'Y' : 'N';

        if ($ten === '' || $sdt === '' || $tinh === '' || $quan === '' || $phuong === '' || $ct === '') {
            set_flash('danger', 'Vui lòng nhập đầy đủ thông tin địa chỉ.');
        } else {
            db_transaction(function (PDO $pdo) use ($uid, $ten, $sdt, $tinh, $quan, $phuong, $ct, $isDef): void {
                if ($isDef === 'Y') {
                    $pdo->prepare("UPDATE DIA_CHI SET MAC_DINH = 'N' WHERE NGUOI_DUNG_ID = :uid")->execute([':uid' => $uid]);
                }
                $pdo->prepare(
                    'INSERT INTO DIA_CHI (NGUOI_DUNG_ID, TEN_NGUOI_NHAN, SO_DIEN_THOAI, TINH_THANH, QUAN_HUYEN, PHUONG_XA, DIA_CHI_CHI_TIET, MAC_DINH)
                     VALUES (:uid, :ten, :sdt, :tinh, :quan, :phuong, :ct, :def)'
                )->execute([
                    ':uid' => $uid, ':ten' => $ten, ':sdt' => $sdt,
                    ':tinh' => $tinh, ':quan' => $quan, ':phuong' => $phuong,
                    ':ct' => $ct, ':def' => $isDef,
                ]);
            });
            set_flash('success', 'Đã thêm địa chỉ mới.');
        }
        redirect('/profile/index.php');
    }

    if ($action === 'set_default') {
        $addrId = (int)($_POST['addr_id'] ?? 0);
        db_transaction(function (PDO $pdo) use ($uid, $addrId): void {
            $pdo->prepare("UPDATE DIA_CHI SET MAC_DINH = 'N' WHERE NGUOI_DUNG_ID = :uid")->execute([':uid' => $uid]);
            $pdo->prepare("UPDATE DIA_CHI SET MAC_DINH = 'Y' WHERE ID = :id AND NGUOI_DUNG_ID = :uid")->execute([':id' => $addrId, ':uid' => $uid]);
        });
        set_flash('success', 'Đã đặt địa chỉ mặc định.');
        redirect('/profile/index.php');
    }

    if ($action === 'delete_address') {
        $addrId = (int)($_POST['addr_id'] ?? 0);
        if ($addrId > 0) {
            db_transaction(function (PDO $pdo) use ($uid, $addrId): void {
                $pdo->prepare('UPDATE DON_HANG SET DIA_CHI_ID = NULL WHERE DIA_CHI_ID = :id AND NGUOI_DUNG_ID = :uid')
                    ->execute([':id' => $addrId, ':uid' => $uid]);
                $pdo->prepare('DELETE FROM DIA_CHI WHERE ID = :id AND NGUOI_DUNG_ID = :uid')
                    ->execute([':id' => $addrId, ':uid' => $uid]);
            });
            set_flash('success', 'Đã xóa địa chỉ.');
        }
        redirect('/profile/index.php');
    }
}

$addrStmt = $pdo->prepare('SELECT * FROM DIA_CHI WHERE NGUOI_DUNG_ID = :uid ORDER BY MAC_DINH DESC, ID DESC');
$addrStmt->execute([':uid' => $uid]);
$addresses = $addrStmt->fetchAll();

$pageTitle = 'Tài khoản — Nông Sản Xanh';
$activeNav = 'profile';
require __DIR__ . '/../includes/header.php';
?>

<div class="container section">
    <div class="page-head">
        <h1><i class="fa-solid fa-user"></i> Tài khoản của tôi</h1>
    </div>

    <div class="profile-grid">
        <div class="card">
            <h2>Thông tin cá nhân</h2>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update_profile">
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" value="<?= e($user['EMAIL']) ?>" disabled>
                </div>
                <div class="form-group">
                    <label>Vai trò</label>
                    <input type="text" value="<?= e(db_value_label((string)$user['VAI_TRO'])) ?>" disabled>
                </div>
                <div class="form-group">
                    <label for="ho_ten">Họ và tên</label>
                    <input type="text" id="ho_ten" name="ho_ten" value="<?= e($user['HO_TEN']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="so_dien_thoai">Số điện thoại</label>
                    <input type="text" id="so_dien_thoai" name="so_dien_thoai" value="<?= e($user['SO_DIEN_THOAI']) ?>">
                </div>
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            </form>
        </div>

        <div class="card">
            <h2>Sổ địa chỉ giao hàng</h2>
            <?php if (empty($addresses)): ?>
                <p class="muted">Bạn chưa lưu địa chỉ nào.</p>
            <?php else: ?>
                <div class="address-list">
                    <?php foreach ($addresses as $a): ?>
                        <div class="address-item">
                            <div>
                                <strong><?= e($a['TEN_NGUOI_NHAN']) ?></strong> — <?= e($a['SO_DIEN_THOAI']) ?>
                                <?php if ($a['MAC_DINH'] === 'Y'): ?>
                                    <span class="badge badge-success">Mặc định</span>
                                <?php endif; ?>
                                <div class="muted small"><?= e($a['DIA_CHI_CHI_TIET']) ?>, <?= e($a['PHUONG_XA']) ?>, <?= e($a['QUAN_HUYEN']) ?>, <?= e($a['TINH_THANH']) ?></div>
                            </div>
                            <div style="display:flex;gap:8px;align-items:center;">
                                <?php if ($a['MAC_DINH'] !== 'Y'): ?>
                                    <form method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="set_default">
                                        <input type="hidden" name="addr_id" value="<?= (int)$a['ID'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline">Đặt mặc định</button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" onsubmit="return confirm('Bạn có chắc muốn xóa địa chỉ này?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_address">
                                    <input type="hidden" name="addr_id" value="<?= (int)$a['ID'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <hr>
            <h3>Thêm địa chỉ mới</h3>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_address">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Tên người nhận</label>
                        <input type="text" name="ten_nguoi_nhan" required>
                    </div>
                    <div class="form-group">
                        <label>Số điện thoại</label>
                        <input type="text" name="so_dien_thoai" required>
                    </div>
                    <div class="form-group">
                        <label>Tỉnh / Thành phố</label>
                        <input type="text" name="tinh_thanh" required>
                    </div>
                    <div class="form-group">
                        <label>Quận / Huyện</label>
                        <input type="text" name="quan_huyen" required>
                    </div>
                    <div class="form-group">
                        <label>Phường / Xã</label>
                        <input type="text" name="phuong_xa" required>
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ chi tiết</label>
                        <input type="text" name="dia_chi_chi_tiet" required>
                    </div>
                </div>
                <label class="checkbox-inline">
                    <input type="checkbox" name="mac_dinh" value="1"> Đặt làm địa chỉ mặc định
                </label>
                <button type="submit" class="btn btn-primary mt-2">Thêm địa chỉ</button>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
