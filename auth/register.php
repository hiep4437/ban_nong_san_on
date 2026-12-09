<?php
/**
 * Customer registration page inserting into NGUOI_DUNG.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if (is_logged_in()) {
    redirect('/index.php');
}

$error = '';
$hoTen = '';
$email = '';
$sdt = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $hoTen = trim((string)($_POST['ho_ten'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $sdt = trim((string)($_POST['so_dien_thoai'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');
    $pass2 = (string)($_POST['password_confirm'] ?? '');

    if ($hoTen === '' || $email === '' || $pass === '') {
        $error = 'Vui lòng nhập đầy đủ họ tên, email và mật khẩu.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Địa chỉ email không hợp lệ.';
    } elseif ($sdt !== '' && !preg_match('/^[0-9+().\s-]{7,20}$/', $sdt)) {
        $error = 'Số điện thoại không hợp lệ.';
    } elseif (strlen($pass) < 6) {
        $error = 'Mật khẩu cần tối thiểu 6 ký tự.';
    } elseif ($pass !== $pass2) {
        $error = 'Mật khẩu xác nhận không khớp.';
    } else {
        $pdo = db();
        $chk = $pdo->prepare('SELECT COUNT(*) FROM NGUOI_DUNG WHERE LOWER(EMAIL) = LOWER(:email)');
        $chk->execute([':email' => $email]);
        if ((int)$chk->fetchColumn() > 0) {
            $error = 'Email này đã được đăng ký trước đó.';
        } elseif ($sdt !== '') {
            $phoneChk = $pdo->prepare('SELECT COUNT(*) FROM NGUOI_DUNG WHERE SO_DIEN_THOAI = :sdt');
            $phoneChk->execute([':sdt' => $sdt]);
            if ((int)$phoneChk->fetchColumn() > 0) {
                $error = 'Số điện thoại này đã được đăng ký trước đó.';
            }
        }

        if ($error === '') {
            try {
                $ins = $pdo->prepare(
                    "INSERT INTO NGUOI_DUNG (HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI)
                     VALUES (:ten, :email, :sdt, :hash, 'KHACH_HANG', 'HOAT_DONG')"
                );
                $ins->execute([
                    ':ten' => $hoTen,
                    ':email' => $email,
                    ':sdt' => $sdt !== '' ? $sdt : null,
                    ':hash' => password_hash($pass, PASSWORD_DEFAULT),
                ]);
                $newUserId = db_last_insert_id($pdo, 'NGUOI_DUNG');
                login_user($newUserId);
                set_flash('success', 'Đăng ký tài khoản thành công!');
                redirect('/index.php');
            } catch (PDOException $exception) {
                if (str_contains($exception->getMessage(), 'UQ_ND_SDT')) {
                    $error = 'Số điện thoại này đã được đăng ký trước đó.';
                } elseif (str_contains($exception->getMessage(), 'UQ_ND_EMAIL')) {
                    $error = 'Email này đã được đăng ký trước đó.';
                } else {
                    error_log('Registration failed: ' . $exception->getMessage());
                    $error = 'Không thể đăng ký lúc này. Vui lòng thử lại.';
                }
            }
    }
}
}

$pageTitle = 'Đăng ký — Nông Sản Xanh';
$activeNav = 'register';
require __DIR__ . '/../includes/header.php';
?>

<div class="container section auth-wrap">
    <div class="card auth-card">
        <h1>Tạo tài khoản mới</h1>
        <p class="muted">Tham gia Nông Sản Xanh để mua nông sản tươi trực tiếp từ vườn.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><span><?= e($error) ?></span></div>
        <?php endif; ?>

        <form method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="ho_ten">Họ và tên</label>
                <input type="text" id="ho_ten" name="ho_ten" value="<?= e($hoTen) ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
            </div>
            <div class="form-group">
                <label for="so_dien_thoai">Số điện thoại</label>
                <input type="text" id="so_dien_thoai" name="so_dien_thoai" value="<?= e($sdt) ?>">
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu (tối thiểu 6 ký tự)</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirm">Nhập lại mật khẩu</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Đăng ký</button>
        </form>

        <p class="auth-switch">Đã có tài khoản? <a href="<?= e(app_url('/auth/login.php')) ?>">Đăng nhập</a></p>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
