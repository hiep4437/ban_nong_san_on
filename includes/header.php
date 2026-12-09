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
    <link rel="preconnect" href="<?= e(app_url('https://fonts.googleapis.com')) ?>">
    <link rel="preconnect" href="<?= e(app_url('https://fonts.gstatic.com')) ?>" crossorigin>
    <link href="<?= e(app_url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap')) ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(app_url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('/assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="topbar">
        <div class="container topbar-inner">
            <span><i class="fa-solid fa-leaf"></i> Nông sản chuẩn VietGAP &amp; Hữu cơ — Truy xuất lô thu hoạch minh bạch</span>
            <span><i class="fa-solid fa-truck-fast"></i> Miễn phí giao hàng cho đơn từ 300.000đ</span>
        </div>
    </div>
    <nav class="navbar">
        <div class="container nav-inner">
            <a href="<?= e(app_url('/index.php')) ?>" class="brand">
                <span class="brand-logo"><i class="fa-solid fa-seedling"></i></span>
                <span>
                    <strong>Nông Sản Xanh</strong>
                    <small>Từ nông trại đến bàn ăn</small>
                </span>
            </a>

            <button class="nav-toggle" type="button" aria-label="Mở menu" onclick="document.querySelector('.nav-links').classList.toggle('open')"><i class="fa-solid fa-bars"></i></button>

            <div class="nav-links">
                <a href="<?= e(app_url('/index.php')) ?>" class="<?= $activeNav === 'home' ? 'active' : '' ?>">Sản phẩm</a>
                <a href="<?= e(app_url('/cart/index.php')) ?>" class="cart-link <?= $activeNav === 'cart' ? 'active' : '' ?>">
                    <i class="fa-solid fa-cart-shopping"></i> Giỏ hàng
                    <span class="cart-badge" id="nav-cart-count"><?= $cartCount ?></span>
                </a>
                <?php if ($user): ?>
                    <div class="user-dropdown">
                        <button type="button" class="user-dropdown-trigger" aria-expanded="false" aria-haspopup="menu">
                            <span class="user-avatar"><i class="fa-solid fa-user"></i></span>
                            <span class="user-dropdown-name">
                                <small>Tài khoản</small>
                                <strong><?= e($user['HO_TEN']) ?></strong>
                            </span>
                            <i class="fa-solid fa-chevron-down user-dropdown-chevron"></i>
                        </button>
                        <div class="user-dropdown-menu" role="menu">
                            <a href="<?= e(app_url('/profile/index.php')) ?>" class="<?= $activeNav === 'profile' ? 'active' : '' ?>" role="menuitem">
                                <i class="fa-regular fa-user"></i>
                                <span>Thông tin tài khoản</span>
                            </a>
                            <a href="<?= e(app_url('/orders/index.php')) ?>" class="<?= $activeNav === 'orders' ? 'active' : '' ?>" role="menuitem">
                                <i class="fa-solid fa-box"></i>
                                <span>Đơn hàng của tôi</span>
                            </a>
                            <?php if (can_access_admin($user)): ?>
                                <a href="<?= e(app_url('/admin/index.php')) ?>" class="<?= $activeNav === 'admin' ? 'active' : '' ?>" role="menuitem">
                                    <i class="fa-solid fa-gauge-high"></i>
                                    <span>Bảng điều khiển</span>
                                </a>
                            <?php endif; ?>
                            <div class="user-dropdown-divider"></div>
                            <a href="<?= e(app_url('/auth/logout.php')) ?>" class="user-dropdown-danger" role="menuitem">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span>Đăng xuất</span>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= e(app_url('/auth/login.php')) ?>" class="btn btn-sm btn-outline <?= $activeNav === 'login' ? 'active' : '' ?>">Đăng nhập</a>
                    <a href="<?= e(app_url('/auth/register.php')) ?>" class="btn btn-sm btn-primary">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var dropdown = document.querySelector('.user-dropdown');
    if (!dropdown) return;

    var trigger = dropdown.querySelector('.user-dropdown-trigger');
    trigger.addEventListener('click', function (event) {
        event.stopPropagation();
        var isOpen = dropdown.classList.toggle('open');
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
        if (!dropdown.contains(event.target)) {
            dropdown.classList.remove('open');
            trigger.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            dropdown.classList.remove('open');
            trigger.setAttribute('aria-expanded', 'false');
            trigger.focus();
        }
    });
});
</script>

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
