<?php
/**
 * Product detail page: images, stock, add to cart, and reviews (DANH_GIA).
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$pdo = db();
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('/catalog/index.php');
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

$user = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_review') {
    verify_csrf();
    if (!$user) {
        set_flash('warning', 'Vui lòng đăng nhập để đánh giá sản phẩm.');
        redirect('/auth/login.php?next=' . rawurlencode('/catalog/product.php?id=' . $id . '#reviews'));
    }

    $rating = filter_var($_POST['so_sao'] ?? null, FILTER_VALIDATE_INT);
    $content = trim((string)($_POST['noi_dung'] ?? ''));
    if ($rating === false || $rating < 1 || $rating > 5) {
        set_flash('danger', 'Vui lòng chọn số sao từ 1 đến 5.');
    } elseif (strlen($content) > 1000) {
        set_flash('danger', 'Nội dung đánh giá không được vượt quá 1000 byte.');
    } else {
        try {
            $userId = (int)$user['ID'];
            $reviewContent = $content !== '' ? $content : null;
            $updated = db_transaction(function (PDO $pdo) use ($id, $userId, $rating, $reviewContent): bool {
                $existingStmt = $pdo->prepare(
                    'SELECT ID FROM DANH_GIA WHERE NGUOI_DUNG_ID = :uid AND SAN_PHAM_ID = :product_id'
                );
                $existingStmt->execute([':uid' => $userId, ':product_id' => $id]);
                $reviewId = $existingStmt->fetchColumn();

                if ($reviewId === false) {
                    $eligibleStmt = $pdo->prepare(
                        "SELECT COUNT(*)
                         FROM DON_HANG dh
                         JOIN CHI_TIET_DON_HANG ct ON ct.DON_HANG_ID = dh.ID
                         WHERE dh.NGUOI_DUNG_ID = :uid
                           AND dh.TRANG_THAI = 'DA_GIAO'
                           AND ct.SAN_PHAM_ID = :product_id"
                    );
                    $eligibleStmt->execute([':uid' => $userId, ':product_id' => $id]);
                    if ((int)$eligibleStmt->fetchColumn() === 0) {
                        throw new RuntimeException('Bạn chỉ có thể đánh giá sau khi đơn hàng có sản phẩm này được giao thành công.');
                    }

                    $pdo->prepare(
                        'INSERT INTO DANH_GIA (NGUOI_DUNG_ID, SAN_PHAM_ID, SO_SAO, NOI_DUNG)
                         VALUES (:uid, :product_id, :rating, :content)'
                    )->execute([
                        ':uid' => $userId,
                        ':product_id' => $id,
                        ':rating' => $rating,
                        ':content' => $reviewContent,
                    ]);
                    return false;
                }

                $pdo->prepare(
                    'UPDATE DANH_GIA
                     SET SO_SAO = :rating, NOI_DUNG = :content, NGAY_TAO = SYSTIMESTAMP
                     WHERE ID = :id AND NGUOI_DUNG_ID = :uid'
                )->execute([
                    ':rating' => $rating,
                    ':content' => $reviewContent,
                    ':id' => (int)$reviewId,
                    ':uid' => $userId,
                ]);
                return true;
            });
            set_flash('success', $updated ? 'Đã cập nhật đánh giá.' : 'Cảm ơn bạn đã đánh giá sản phẩm!');
        } catch (Throwable $e) {
            set_flash('danger', $e->getMessage());
        }
    }
    redirect('/catalog/product.php?id=' . $id . '#reviews');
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

$myReview = null;
$canReview = false;
if ($user) {
    $myReviewStmt = $pdo->prepare(
        'SELECT SO_SAO, NOI_DUNG FROM DANH_GIA WHERE NGUOI_DUNG_ID = :uid AND SAN_PHAM_ID = :product_id'
    );
    $myReviewStmt->execute([':uid' => (int)$user['ID'], ':product_id' => $id]);
    $myReview = $myReviewStmt->fetch() ?: null;

    if ($myReview) {
        $canReview = true;
    } else {
        $eligibleStmt = $pdo->prepare(
            "SELECT COUNT(*)
             FROM DON_HANG dh
             JOIN CHI_TIET_DON_HANG ct ON ct.DON_HANG_ID = dh.ID
             WHERE dh.NGUOI_DUNG_ID = :uid
               AND dh.TRANG_THAI = 'DA_GIAO'
               AND ct.SAN_PHAM_ID = :product_id"
        );
        $eligibleStmt->execute([':uid' => (int)$user['ID'], ':product_id' => $id]);
        $canReview = (int)$eligibleStmt->fetchColumn() > 0;
    }
}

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

        <div class="review-form">
            <?php if (!$user): ?>
                <p class="muted">Đăng nhập để đánh giá sản phẩm sau khi đơn hàng được giao thành công.</p>
                <a class="btn btn-outline" href="<?= e(app_url('/auth/login.php?next=' . rawurlencode('/catalog/product.php?id=' . $id . '#reviews'))) ?>">Đăng nhập để đánh giá</a>
            <?php elseif (!$canReview): ?>
                <p class="muted">Bạn có thể đánh giá sau khi đơn hàng có sản phẩm này được giao thành công.</p>
            <?php else: ?>
                <h3><?= $myReview ? 'Sửa đánh giá của bạn' : 'Viết đánh giá' ?></h3>
                <form method="post" action="<?= e(app_url('/catalog/product.php?id=' . $id . '#reviews')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="save_review">
                    <label for="review-stars">Số sao</label>
                    <select id="review-stars" name="so_sao" required>
                        <?php for ($star = 5; $star >= 1; $star--): ?>
                            <option value="<?= $star ?>" <?= $myReview && (int)$myReview['SO_SAO'] === $star ? 'selected' : '' ?>><?= $star ?> sao</option>
                        <?php endfor; ?>
                    </select>
                    <label for="review-content">Nhận xét</label>
                    <textarea id="review-content" name="noi_dung" rows="3" maxlength="1000" placeholder="Chia sẻ cảm nhận của bạn"><?= e($myReview['NOI_DUNG'] ?? '') ?></textarea>
                    <button type="submit" class="btn btn-primary"><?= $myReview ? 'Cập nhật đánh giá' : 'Gửi đánh giá' ?></button>
                </form>
            <?php endif; ?>
        </div>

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
