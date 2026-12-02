<?php
$pageTitle = $pageTitle ?? 'Nông Sản Xanh — Nông sản sạch từ nông trại';
$activeNav = $activeNav ?? 'home';
$user = current_user();
$cartCount = cart_count();
$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="topbar">
        <div class="container topbar-inner">
            <span>🌿 Nông sản chuẩn VietGAP &amp; Hữu cơ — Truy xuất lô thu hoạch minh bạch</span>
            <span>🚚 Miễn phí giao hàng cho đơn từ 300.000đ</span>
        </div>
    </div>
    <nav class="navbar">
        <div class="container nav-inner">
            <a href="index.php" class="brand">
                <span class="brand-logo">🌱</span>
                <span>
                    <strong>Nông Sản Xanh</strong>
                    <small>Từ nông trại đến bàn ăn</small>
                </span>
            </a>

            <button class="nav-toggle" type="button" aria-label="Mở menu" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>

            <div class="nav-links">
                <a href="index.php" class="<?= $activeNav === 'home' ? 'active' : '' ?>">Sản phẩm</a>
                <?php if ($user): ?>
                    <a href="orders.php" class="<?= $activeNav === 'orders' ? 'active' : '' ?>">Đơn hàng</a>
                    <a href="profile.php" class="<?= $activeNav === 'profile' ? 'active' : '' ?>">Tài khoản</a>
                    <?php if (is_admin_or_supplier($user)): ?>
                        <a href="admin.php" class="<?= $activeNav === 'admin' ? 'active' : '' ?>">Quản lý</a>
                    <?php endif; ?>
                <?php endif; ?>
                <a href="cart.php" class="cart-link <?= $activeNav === 'cart' ? 'active' : '' ?>">
                    🛒 Giỏ hàng
                    <span class="cart-badge" id="nav-cart-count"><?= $cartCount ?></span>
                </a>
                <?php if ($user): ?>
                    <div class="user-pill">
                        <span>Xin chào, <strong><?= e($user['HO_TEN']) ?></strong></span>
                        <a href="logout.php" class="btn btn-sm btn-outline">Đăng xuất</a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-outline <?= $activeNav === 'login' ? 'active' : '' ?>">Đăng nhập</a>
                    <a href="register.php" class="btn btn-sm btn-primary">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<main class="main-content">
    <?php if (!empty($flashes)): ?>
        <div class="container flash-stack">
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?>">
                    <span><?= e($f['message']) ?></span>
                    <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
