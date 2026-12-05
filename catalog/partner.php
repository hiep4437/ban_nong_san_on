<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$partnerId = (int)($_GET['id'] ?? 0);
$partnerStmt = db()->prepare(
    "SELECT ID, TEN, DIA_CHI, MO_TA, CHUNG_NHAN
     FROM NHA_CUNG_CAP
     WHERE ID = :id AND TRANG_THAI = 'HOAT_DONG'"
);
$partnerStmt->execute([':id' => $partnerId]);
$partner = $partnerStmt->fetch();

if (!$partner) {
    set_flash('danger', 'Không tìm thấy đối tác.');
    redirect('/index.php');
}

$search = trim((string)($_GET['q'] ?? ''));
$sort = (string)($_GET['sort'] ?? 'newest');
$catId = (int)($_GET['cat'] ?? 0);
$where = ["sp.TRANG_THAI = 'DANG_BAN'", 'sp.NHA_CUNG_CAP_ID = :partner_id'];
$params = [':partner_id' => $partnerId];

if ($search !== '') {
    $where[] = '(LOWER(sp.TEN) LIKE :kw1 OR LOWER(sp.MO_TA) LIKE :kw2)';
    $kw = '%' . mb_strtolower($search, 'UTF-8') . '%';
    $params[':kw1'] = $kw;
    $params[':kw2'] = $kw;
}

if ($catId > 0) {
    $where[] = 'sp.DANH_MUC_ID = :cat_id';
    $params[':cat_id'] = $catId;
}

$partnerCategories = db()->query(
    "SELECT dm.ID, dm.TEN,
            (SELECT COUNT(*) FROM SAN_PHAM sp
             WHERE sp.DANH_MUC_ID = dm.ID
               AND sp.NHA_CUNG_CAP_ID = " . (int)$partnerId . "
               AND sp.TRANG_THAI = 'DANG_BAN') AS SO_SP
     FROM DANH_MUC dm
     WHERE EXISTS (
       SELECT 1 FROM SAN_PHAM sp
       WHERE sp.DANH_MUC_ID = dm.ID
         AND sp.NHA_CUNG_CAP_ID = " . (int)$partnerId . "
         AND sp.TRANG_THAI = 'DANG_BAN'
     )
     ORDER BY dm.TEN"
)->fetchAll();

$orderBy = match ($sort) {
    'price_asc' => 'sp.GIA_BAN ASC',
    'price_desc' => 'sp.GIA_BAN DESC',
    'rating' => 'DIEM_TB DESC',
    default => 'sp.NGAY_TAO DESC',
};

$sql = "SELECT sp.ID, sp.TEN, sp.MO_TA, sp.DON_VI, sp.GIA_BAN,
               dm.TEN AS TEN_DANH_MUC,
               (SELECT MAX(a.DUONG_DAN) FROM ANH_SAN_PHAM a
                WHERE a.SAN_PHAM_ID = sp.ID AND a.LA_ANH_DAI_DIEN = 'Y') AS ANH_URL,
               (SELECT NVL(SUM(lh.SO_LUONG_CON), 0) FROM LO_HANG lh
                WHERE lh.SAN_PHAM_ID = sp.ID AND lh.SO_LUONG_CON > 0) AS TON_KHO,
               (SELECT NVL(ROUND(AVG(dg.SO_SAO), 1), 0) FROM DANH_GIA dg
                WHERE dg.SAN_PHAM_ID = sp.ID) AS DIEM_TB,
               (SELECT COUNT(*) FROM DANH_GIA dg WHERE dg.SAN_PHAM_ID = sp.ID) AS SO_DANH_GIA
        FROM SAN_PHAM sp
        JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
        WHERE " . implode(' AND ', $where) . "
        ORDER BY " . $orderBy;

$stmt = db()->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$pageTitle = $partner['TEN'] . ' — Nông Sản Xanh';
$activeNav = 'home';
require __DIR__ . '/../includes/header.php';
?>

<section class="partner-hero">
    <div class="container partner-hero-inner">
        <div>
            <span class="partner-kicker"><i class="fa-solid fa-handshake"></i> Đối tác nông sản</span>
            <h1><?= e($partner['TEN']) ?></h1>
            <?php if ($partner['DIA_CHI']): ?>
                <p><i class="fa-solid fa-location-dot"></i> <?= e($partner['DIA_CHI']) ?></p>
            <?php endif; ?>
            <?php if ($partner['MO_TA']): ?>
                <p><?= e($partner['MO_TA']) ?></p>
            <?php endif; ?>
            <?php if ($partner['CHUNG_NHAN']): ?>
                <span class="badge badge-success"><i class="fa-solid fa-certificate"></i> <?= e($partner['CHUNG_NHAN']) ?></span>
            <?php endif; ?>
        </div>
        <a href="/index.php" class="btn btn-outline-light"><i class="fa-solid fa-arrow-left"></i> Tất cả sản phẩm</a>
    </div>
</section>

<section class="container section catalog-section">
    <div class="catalog-layout">
        <aside class="category-sidebar card">
            <div class="category-sidebar-head">
                <h2><i class="fa-solid fa-list"></i> Danh mục</h2>
            </div>
            <nav class="category-list" aria-label="Danh mục sản phẩm của đối tác">
                <a href="/catalog/partner.php?id=<?= $partnerId ?>" class="<?= $catId === 0 ? 'active' : '' ?>">
                    <span><i class="fa-solid fa-border-all"></i> Tất cả</span>
                    <b><?= count($products) ?></b>
                </a>
                <?php foreach ($partnerCategories as $category): ?>
                    <a href="/catalog/partner.php?id=<?= $partnerId ?>&cat=<?= (int)$category['ID'] ?>&q=<?= urlencode($search) ?>&sort=<?= urlencode($sort) ?>"
                       class="<?= $catId === (int)$category['ID'] ? 'active' : '' ?>">
                        <span><?= e($category['TEN']) ?></span>
                        <b><?= (int)$category['SO_SP'] ?></b>
                    </a>
                <?php endforeach; ?>
            </nav>
        </aside>

        <div class="catalog-main">
            <div class="catalog-toolbar catalog-toolbar-inline">
                <div class="catalog-result-head">
                    <h2>Sản phẩm của đối tác</h2>
                    <p class="muted"><?= count($products) ?> mặt hàng đang bán</p>
                </div>
                <form method="get" action="/catalog/partner.php" class="search-sort-form">
                    <input type="hidden" name="id" value="<?= $partnerId ?>">
                    <?php if ($catId > 0): ?>
                        <input type="hidden" name="cat" value="<?= $catId ?>">
                    <?php endif; ?>
                    <div class="search-box">
                        <input type="search" name="q" value="<?= e($search) ?>" placeholder="Tìm sản phẩm của đối tác">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Tìm</button>
                    </div>
                    <select name="sort" onchange="this.form.submit()">
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
                        <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Đánh giá cao</option>
                    </select>
                </form>
            </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-box-open"></i></div>
            <h3>Đối tác chưa có sản phẩm phù hợp</h3>
            <a href="/catalog/partner.php?id=<?= $partnerId ?>" class="btn btn-primary">Xem tất cả</a>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $p): ?>
                <?php
                $img = public_asset_path($p['ANH_URL'] ?: 'uploads/products/product-05.jpg');
                $rating = (float)$p['DIEM_TB'];
                ?>
                <article class="product-card">
                    <a href="/catalog/product.php?id=<?= (int)$p['ID'] ?>" class="product-thumb">
                        <img src="<?= e($img) ?>" alt="<?= e($p['TEN']) ?>" loading="lazy">
                        <span class="cat-badge"><?= e($p['TEN_DANH_MUC']) ?></span>
                    </a>
                    <div class="product-body">
                        <div class="rating-row">
                            <span><i class="fa-solid fa-star"></i> <?= number_format($rating, 1) ?></span>
                            <span><i class="fa-solid fa-comments"></i> <?= (int)$p['SO_DANH_GIA'] ?></span>
                        </div>
                        <h3><a href="/catalog/product.php?id=<?= (int)$p['ID'] ?>"><?= e($p['TEN']) ?></a></h3>
                        <div class="product-footer">
                            <strong><?= format_vnd($p['GIA_BAN']) ?></strong>
                            <span>/ <?= e($p['DON_VI']) ?></span>
                        </div>
                        <form method="post" action="/cart/action.php" class="add-cart-form js-ajax-cart">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?= (int)$p['ID'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="return_url" value="/catalog/partner.php?id=<?= $partnerId ?>">
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
