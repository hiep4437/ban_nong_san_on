<?php
/**
 * Login page with demo credentials hint and guest cart merge.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if (is_logged_in()) {
    redirect('/index.php');
}

$next = (string)($_GET['next'] ?? $_POST['next'] ?? '/index.php');
if (str_contains($next, '://') || str_starts_with($next, '//')) {
    $next = '/index.php';
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Vui lòng nhập đầy đủ email và mật khẩu.';
    } else {
        $stmt = db()->prepare(
            'SELECT ID, HO_TEN, MAT_KHAU_HASH, TRANG_THAI FROM NGUOI_DUNG WHERE LOWER(EMAIL) = LOWER(:email)'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        $storedPassword = (string)($user['MAT_KHAU_HASH'] ?? '');
        $validPassword = $user
            && (password_verify($password, $storedPassword)
                // Backward compatibility for old seed data saved before bcrypt was enabled.
                || hash_equals($storedPassword, $password));

        if (!$validPassword) {
            $error = 'Email hoặc mật khẩu không chính xác.';
        } elseif ($user['TRANG_THAI'] !== 'HOAT_DONG') {
            $error = 'Tài khoản này đang bị khóa. Vui lòng liên hệ quản trị viên.';
        } else {
            if (!password_get_info($storedPassword)['algo']) {
                db()->prepare('UPDATE NGUOI_DUNG SET MAT_KHAU_HASH = :hash WHERE ID = :id')
                    ->execute([
                        ':hash' => password_hash($password, PASSWORD_DEFAULT),
                        ':id' => (int)$user['ID'],
                    ]);
            }
            login_user((int)$user['ID']);
            set_flash('success', "Chào mừng {$user['HO_TEN']} quay trở lại!");
            redirect($next);
        }
    }
}

$pageTitle = 'Đăng nhập — Nông Sản Xanh';
$activeNav = 'login';
require __DIR__ . '/../includes/header.php';
?>

<div class="container section auth-wrap">
    <div class="card auth-card">
        <h1>Đăng nhập</h1>
        <p class="muted">Đăng nhập để đặt hàng, theo dõi đơn và lưu sổ địa chỉ.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><span><?= e($error) ?></span></div>
        <?php endif; ?>

        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e($next) ?>">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Đăng nhập</button>
        </form>

        <p class="auth-switch">Chưa có tài khoản? <a href="<?= e(app_url('/auth/register.php')) ?>">Đăng ký ngay</a></p>

        <div class="demo-box">
            <strong>Tài khoản trải nghiệm sẵn trong Oracle:</strong>
            <ul>
                <li>Khách hàng: <code>khachhang@nongsanxanh.vn</code> / <code>Khach@123</code></li>
                <li>Quản trị viên: <code>admin@nongsanxanh.vn</code> / <code>Admin@123</code></li>
            </ul>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
