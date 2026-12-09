<?php
/**
 * Product detail page: images, supplier details, stock, add to cart, and reviews (DANH_GIA).
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$pdo = db();
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('/catalog/index.php');
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'review') {
    verify_csrf();
    $user = require_login('/auth/login.php');
    $rating = max(1, min(5, (int)($_POST['so_sao'] ?? 5)));
    $content = trim((string)($_POST['noi_dung'] ?? ''));

    $existsStmt = $pdo->prepare('SELECT ID FROM DANH_GIA WHERE NGUOI_DUNG_ID = :uid AND SAN_PHAM_ID = :spid');
    $existsStmt->execute([':uid' => (int)$user['ID'], ':spid' => $id]);
    $revId = $existsStmt->fetchColumn();

    if ($revId) {
        $pdo->prepare('UPDATE DANH_GIA SET SO_SAO = :sao, NOI_DUNG = :nd, NGAY_TAO = SYSTIMESTAMP WHERE ID = :id')
            ->execute([':sao' => $rating, ':nd' => $content, ':id' => (int)$revId]);
        set_flash('success', 'Đã cập nhật đánh giá của bạn.');
    } else {
        $pdo->prepare('INSERT INTO DANH_GIA (NGUOI_DUNG_ID, SAN_PHAM_ID, SO_SAO, NOI_DUNG) VALUES (:uid, :spid, :sao, :nd)')
            ->execute([':uid' => (int)$user['ID'], ':spid' => $id, ':sao' => $rating, ':nd' => $content]);
        set_flash('success', 'Cảm ơn bạn đã gửi đánh giá sản phẩm!');
    }
    redirect('/catalog/product.php?id=' . $id . '#reviews');
}

$stmt = $pdo->prepare(
    "SELECT sp.*, dm.TEN AS TEN_DANH_MUC
     FROM SAN_PHAM sp
     JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
     WHERE sp.ID = :id"
);
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('danger', 'Không tìm thấy sản phẩm.');
    redirect('/catalog/index.php');
}

$imgStmt = $pdo->prepare(
    "SELECT DUONG_DAN, LA_ANH_DAI_DIEN FROM ANH_SAN_PHAM WHERE SAN_PHAM_ID = :id ORDER BY LA_ANH_DAI_DIEN DESC, ID ASC"
);
$imgStmt->execute([':id' => $id]);
$images = $imgStmt->fetchAll();
$mainImg = public_asset_path($images[0]['DUONG_DAN'] ?? 'uploads/products/product-05.jpg');

$totalStock = (float)($product['TON_KHO'] ?? 0);

$revStmt = $pdo->prepare(
    "SELECT dg.SO_SAO, dg.NOI_DUNG, dg.NGAY_TAO, nd.HO_TEN
     FROM DANH_GIA dg
     JOIN NGUOI_DUNG nd ON nd.ID = dg.NGUOI_DUNG_ID
     WHERE dg.SAN_PHAM_ID = :id
     ORDER BY dg.NGAY_TAO DESC"
);
$revStmt->execute([':id' => $id]);
$reviews = $revStmt->fetchAll();

$avgRating = 0.0;
if (!empty($reviews)) {
    $avgRating = array_sum(array_map(fn($r) => (int)$r['SO_SAO'], $reviews)) / count($reviews);
}

$pageTitle = $product['TEN'] . ' — Nông Sản Xanh';
$activeNav = 'home';
require __DIR__ . '/../includes/header.php';
?>

<div class="container section">
    <nav class="breadcrumb">
        <a href="<?= e(app_url('/catalog/index.php')) ?>">Trang chủ</a> /
        <a href="<?= e(app_url('/catalog/index.php')) ?>?cat=<?= (int)$product['DANH_MUC_ID'] ?>"><?= e($product['TEN_DANH_MUC']) ?></a> /
        <span><?= e($product['TEN']) ?></span>
    </nav>

    <div class="product-detail-grid">
        <div class="detail-gallery">
            <div class="detail-main-img">
                <img src="<?= e($mainImg) ?>" alt="<?= e($product['TEN']) ?>" id="main-product-img">
            </div>
            <?php if (count($images) > 1): ?>
                <div class="detail-thumbs">
                    <?php foreach ($images as $im): ?>
                        <img src="<?= e(public_asset_path($im['DUONG_DAN'])) ?>" alt="" onclick="document.getElementById('main-product-img').src=this.src">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="detail-info">
            <div class="detail-badges">
                <span class="badge badge-success"><?= e($product['TEN_DANH_MUC']) ?></span>

            </div>

            <h1><?= e($product['TEN']) ?></h1>

            <div class="detail-rating-row">
                <?php if (!empty($reviews)): ?>
                    <span class="stars">
                        <?php for ($star = 1; $star <= 5; $star++): ?>
                            <i class="fa-star <?= $star <= (int)round($avgRating) ? 'fa-solid' : 'fa-regular' ?>"></i>
                        <?php endfor; ?>
                    </span>
                    <span><?= number_format($avgRating, 1) ?> / 5 (<?= count($reviews) ?> đánh giá)</span>
                <?php else: ?>
                    <span>Chưa có đánh giá</span>
                <?php endif; ?>
            </div>

            <div class="detail-price-box">
                <span class="detail-price"><?= format_vnd($product['GIA_BAN']) ?></span>
                <span class="detail-unit">/ <?= e($product['DON_VI']) ?></span>
                <div class="detail-stock <?= $totalStock > 0 ? 'in-stock' : 'out-stock' ?>">
                    <?= $totalStock > 0 ? 'Còn sẵn ' . format_qty($totalStock) . ' ' . e($product['DON_VI']) . ' trong kho' : 'Tạm hết hàng' ?>
                </div>
            </div>

            <p class="detail-desc"><?= nl2br(e($product['MO_TA'])) ?></p>

            <form method="post" action="<?= e(app_url('/cart/action.php')) ?>" class="detail-buy-form">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= (int)$product['ID'] ?>">
                <input type="hidden" name="return_url" value="/catalog/product.php?id=<?= (int)$product['ID'] ?>">
                <div class="qty-control">
                    <label for="qty">Số lượng:</label>
                    <input type="number" id="qty" name="quantity" value="1" min="1" max="<?= max(1, (int)$totalStock) ?>" step="1">
                </div>
                <button type="submit" class="btn btn-primary btn-lg" <?= ($totalStock <= 0 || $product['TRANG_THAI'] !== 'DANG_BAN') ? 'disabled' : '' ?>>
                    <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ hàng
                </button>
            </form>
</div>
    </div>

    <div class="card section-gap" id="reviews">
        <div class="card-header">
            <h2>⭐ Đánh giá từ khách hàng (<?= count($reviews) ?>)</h2>
        </div>

        <?php if (is_logged_in()): ?>
            <form method="post" class="review-form">
                <?= csrf_field() ?>
                <input type="hidden" name="form_type" value="review">
                <div class="form-row">
                    <div class="form-group">
                        <label for="so_sao">Số sao</label>
                        <select name="so_sao" id="so_sao">
                            <option value="5">5 sao — Tuyệt vời</option>
                            <option value="4">4 sao — Rất ngon</option>
                            <option value="3">3 sao — Khá ổn</option>
                            <option value="2">2 sao — Chưa hài lòng</option>
                            <option value="1">1 sao — Kém</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="noi_dung">Nhận xét của bạn</label>
                    <textarea name="noi_dung" id="noi_dung" rows="3" placeholder="Chia sẻ cảm nhận về độ tươi, đóng gói và hương vị..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
            </form>
        <?php else: ?>
            <p class="muted"><a href="<?= e(app_url('/auth/login.php')) ?>">Đăng nhập</a> để gửi đánh giá sản phẩm này.</p>
        <?php endif; ?>

        <div class="review-list">
            <?php if (empty($reviews)): ?>
                <p class="muted">Hãy là người đầu tiên đánh giá sản phẩm này!</p>
            <?php else: ?>
                <?php foreach ($reviews as $rv): ?>
                    <div class="review-item">
                        <div class="review-top">
                            <strong><?= e($rv['HO_TEN']) ?></strong>
                            <span class="stars">
                                <?php for ($star = 1; $star <= 5; $star++): ?>
                                    <i class="fa-star <?= $star <= (int)$rv['SO_SAO'] ? 'fa-solid' : 'fa-regular' ?>"></i>
                                <?php endfor; ?>
                            </span>
                            <small class="muted"><?= format_oracle_date($rv['NGAY_TAO'], 'd/m/Y H:i') ?></small>
                        </div>
                        <p><?= nl2br(e($rv['NOI_DUNG'])) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
