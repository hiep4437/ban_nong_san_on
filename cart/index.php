<?php
/**
 * Shopping cart page synced with GIO_HANG / CHI_TIET_GIO_HANG (or guest session).
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$items = cart_get_items();
$subtotal = 0.0;
foreach ($items as $it) {
    $subtotal += (float)$it['THANH_TIEN'];
}
$shipping = compute_shipping_fee($subtotal);
$total = $subtotal + $shipping;

$pageTitle = 'Giỏ hàng — Nông Sản Xanh';
$activeNav = 'cart';
require __DIR__ . '/../includes/header.php';
?>

<div class="container section">
    <div class="page-head">
        <h1><i class="fa-solid fa-cart-shopping"></i> Giỏ hàng của bạn</h1>
        <a href="<?= e(app_url('/catalog/index.php')) ?>" class="btn btn-outline">← Tiếp tục mua sắm</a>
    </div>

    <?php if (empty($items)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-basket-shopping"></i></div>
            <h3>Giỏ hàng đang trống</h3>
            <p>Hãy chọn những loại rau củ, trái cây tươi ngon cho gia đình bạn.</p>
            <a href="<?= e(app_url('/catalog/index.php')) ?>" class="btn btn-primary">Khám phá nông sản ngay</a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <div class="card">
                <div class="table-responsive">
                    <table class="table cart-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $it): ?>
                                <?php $img = public_asset_path($it['ANH_URL'] ?: 'uploads/products/product-05.jpg'); ?>
                                <tr>
                                    <td>
                                        <div class="cart-prod">
                                            <img src="<?= e($img) ?>" alt="<?= e($it['TEN']) ?>">
                                            <div>
                                                <a href="<?= e(app_url('/catalog/product.php')) ?>?id=<?= (int)$it['ID'] ?>"><strong><?= e($it['TEN']) ?></strong></a>
                                                <div class="muted small"><?= e($it['TEN_DANH_MUC']) ?> • Còn <?= format_qty($it['TON_KHO']) ?> <?= e($it['DON_VI']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= format_vnd($it['GIA_BAN']) ?><div class="muted small">/ <?= e($it['DON_VI']) ?></div></td>
                                    <td>
                                        <form method="post" action="<?= e(app_url('/cart/action.php')) ?>" class="inline-qty-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="product_id" value="<?= (int)$it['ID'] ?>">
                                            <input type="hidden" name="return_url" value="/cart/index.php">
                                            <input type="number" name="quantity" value="<?= e(format_qty($it['SO_LUONG'])) ?>" min="1" max="<?= max(1, (int)$it['TON_KHO']) ?>" step="1">
                                            <button type="submit" class="btn btn-sm btn-outline">Cập nhật</button>
                                        </form>
                                    </td>
                                    <td><strong><?= format_vnd($it['THANH_TIEN']) ?></strong></td>
                                    <td>
                                        <form method="post" action="<?= e(app_url('/cart/action.php')) ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="product_id" value="<?= (int)$it['ID'] ?>">
                                            <input type="hidden" name="return_url" value="/cart/index.php">
                                            <button type="submit" class="btn btn-sm btn-danger-ghost" title="Xóa"><i class="fa-solid fa-xmark"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <aside class="card summary-card">
                <h3>Tóm tắt đơn hàng</h3>
                <div class="summary-row">
                    <span>Tạm tính</span>
                    <span><?= format_vnd($subtotal) ?></span>
                </div>
                <div class="summary-row">
                    <span>Phí vận chuyển</span>
                    <span><?= $shipping == 0.0 ? '<strong class="text-success">Miễn phí</strong>' : format_vnd($shipping) ?></span>
                </div>
                <?php if ($subtotal < 300000): ?>
                    <div class="shipping-tip">
                        Mua thêm <strong><?= format_vnd(300000 - $subtotal) ?></strong> để được miễn phí vận chuyển!
                    </div>
                <?php endif; ?>
                <hr>
                <div class="summary-row summary-total">
                    <span>Tổng thanh toán</span>
                    <strong><?= format_vnd($total) ?></strong>
                </div>

                <?php if (is_logged_in()): ?>
                    <a href="<?= e(app_url('/checkout/index.php')) ?>" class="btn btn-primary btn-block btn-lg">Tiến hành đặt hàng</a>
                <?php else: ?>
                    <a href="<?= e(app_url('/auth/login.php?next=/checkout/index.php')) ?>" class="btn btn-primary btn-block btn-lg">Đăng nhập để đặt hàng</a>
                    <p class="muted small text-center mt-2">Giỏ hàng của bạn sẽ được giữ nguyên sau khi đăng nhập.</p>
                <?php endif; ?>
            </aside>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
