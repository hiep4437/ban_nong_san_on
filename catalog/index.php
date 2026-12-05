<?php
/**
 * Storefront homepage: product catalog, category filters, search, sorting, and featured farms.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$pdo = db();

$search = trim((string)($_GET['q'] ?? ''));
$catId = (int)($_GET['cat'] ?? 0);
$sort = (string)($_GET['sort'] ?? 'newest');

$categories = $pdo->query(
    "SELECT dm.ID, dm.TEN, dm.MO_TA,
            (SELECT COUNT(*) FROM SAN_PHAM sp WHERE sp.DANH_MUC_ID = dm.ID AND sp.TRANG_THAI = 'DANG_BAN') AS SO_SP
     FROM DANH_MUC dm
     ORDER BY dm.ID"
)->fetchAll();

$where = ["sp.TRANG_THAI = 'DANG_BAN'"];
$params = [];

if ($catId > 0) {
    $where[] = 'sp.DANH_MUC_ID = :cat_id';
    $params[':cat_id'] = $catId;
}

if ($search !== '') {
    $kw = '%' . mb_strtolower($search, 'UTF-8') . '%';
    $where[] = '(LOWER(sp.TEN) LIKE :kw1 OR LOWER(sp.MO_TA) LIKE :kw2 OR LOWER(ncc.TEN) LIKE :kw3)';
    $params[':kw1'] = $kw;
    $params[':kw2'] = $kw;
    $params[':kw3'] = $kw;
}

$orderBy = match ($sort) {
    'price_asc'  => 'sp.GIA_BAN ASC, sp.ID DESC',
    'price_desc' => 'sp.GIA_BAN DESC, sp.ID DESC',
    'rating'     => 'DIEM_TB DESC, sp.ID DESC',
    default      => 'sp.NGAY_TAO DESC, sp.ID DESC',
};

$sql = "SELECT sp.ID, sp.TEN, sp.MO_TA, sp.DON_VI, sp.GIA_BAN,
               dm.ID AS DANH_MUC_ID, dm.TEN AS TEN_DANH_MUC,
               ncc.TEN AS TEN_NHA_CUNG_CAP, ncc.CHUNG_NHAN,
               (SELECT MAX(a.DUONG_DAN) FROM ANH_SAN_PHAM a WHERE a.SAN_PHAM_ID = sp.ID AND a.LA_ANH_DAI_DIEN = 'Y') AS ANH_URL,
               (SELECT NVL(SUM(lh.SO_LUONG_CON), 0)
                FROM LO_HANG lh
                WHERE lh.SAN_PHAM_ID = sp.ID AND lh.SO_LUONG_CON > 0
                  AND (lh.NGAY_HET_HAN IS NULL OR lh.NGAY_HET_HAN >= TRUNC(SYSDATE))) AS TON_KHO,
               (SELECT MAX(lh.NOI_TRONG)
                FROM LO_HANG lh
                WHERE lh.SAN_PHAM_ID = sp.ID AND lh.SO_LUONG_CON > 0) AS NOI_TRONG,
               (SELECT NVL(ROUND(AVG(dg.SO_SAO), 1), 0) FROM DANH_GIA dg WHERE dg.SAN_PHAM_ID = sp.ID) AS DIEM_TB,
               (SELECT COUNT(*) FROM DANH_GIA dg WHERE dg.SAN_PHAM_ID = sp.ID) AS SO_DANH_GIA
        FROM SAN_PHAM sp
        JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
        JOIN NHA_CUNG_CAP ncc ON ncc.ID = sp.NHA_CUNG_CAP_ID
        WHERE " . implode(' AND ', $where) . "
        ORDER BY " . $orderBy;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$suppliers = $pdo->query(
    "SELECT ID, TEN, DIA_CHI, MO_TA, CHUNG_NHAN
     FROM NHA_CUNG_CAP
     WHERE TRANG_THAI = 'HOAT_DONG'
     ORDER BY ID"
)->fetchAll();

$pageTitle = 'Nông Sản Xanh — Chợ Nông Sản Sạch Trực Tuyến';
$activeNav = 'home';
require __DIR__ . '/../includes/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="hero-pill"><i class="fa-solid fa-wheat-awn"></i> Thu hoạch mỗi sáng • Truy xuất tận lô trồng</span>
            <h1>Nông sản tươi sạch<br>từ nông trại Việt</h1>
            <p>
                Kết nối trực tiếp các hợp tác xã Đà Lạt, Tây Nguyên và Đồng bằng sông Cửu Long.
                Kiểm soát chặt chẽ từng lô thu hoạch, chứng nhận VietGAP &amp; hữu cơ.
            </p>
            <div class="hero-actions">
                <a href="#catalog" class="btn btn-primary btn-lg">Khám phá nông sản</a>
                <a href="#farms" class="btn btn-outline-light btn-lg">Nhà vườn đối tác</a>
            </div>
        </div>
        <div class="hero-stats-card">
            <div class="stat-item">
                <strong><?= count($products) ?>+</strong>
                <span>Mặt hàng tươi mới</span>
            </div>
            <div class="stat-item">
                <strong><?= count($suppliers) ?> HTX</strong>
                <span>Đạt chuẩn VietGAP / OCOP</span>
            </div>
            <div class="stat-item">
                <strong>100%</strong>
                <span>Minh bạch lô thu hoạch</span>
            </div>
            <div class="stat-item">
                <strong>2H – 24H</strong>
                <span>Giao nhanh từ kho lạnh</span>
            </div>
        </div>
    </div>
</section>

<section class="container section catalog-section" id="catalog">
    <div class="catalog-layout">
        <aside class="category-sidebar card">
            <div class="category-sidebar-head">
                <h2><i class="fa-solid fa-list"></i> Danh mục</h2>
            </div>
            <nav class="category-list" aria-label="Danh mục nông sản">
                <a href="/index.php<?= $search !== '' ? '?q=' . urlencode($search) : '' ?>"
                   class="<?= $catId === 0 ? 'active' : '' ?>">
                    <span><i class="fa-solid fa-border-all"></i> Tất cả</span>
                    <b><?= count($products) ?></b>
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="/index.php?cat=<?= (int)$cat['ID'] ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>&sort=<?= urlencode($sort) ?>"
                       class="<?= $catId === (int)$cat['ID'] ? 'active' : '' ?>">
                        <span><?= e($cat['TEN']) ?></span>
                        <b><?= (int)$cat['SO_SP'] ?></b>
                    </a>
                <?php endforeach; ?>
            </nav>
        </aside>

        <div class="catalog-main">
            <div class="catalog-toolbar catalog-toolbar-inline">
                <form method="get" action="/index.php" class="search-sort-form">
                    <?php if ($catId > 0): ?>
                        <input type="hidden" name="cat" value="<?= $catId ?>">
                    <?php endif; ?>
                    <div class="search-box">
                        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Tìm rau củ, trái cây, gạo, nhà vườn...">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Tìm</button>
                    </div>
                    <select name="sort" onchange="this.form.submit()" aria-label="Sắp xếp">
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
                        <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Đánh giá cao</option>
                    </select>
                </form>
            </div>

            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <div class="empty-icon"><i class="fa-solid fa-seedling"></i></div>
                    <h3>Không tìm thấy nông sản phù hợp</h3>
                    <p>Thử thay đổi từ khóa hoặc chọn danh mục khác.</p>
                    <a href="/index.php" class="btn btn-primary">Xem tất cả sản phẩm</a>
                </div>
            <?php else: ?>
                <div class="product-grid">
            <?php foreach ($products as $p): ?>
                <?php
                $stock = (float)$p['TON_KHO'];
                $img = public_asset_path($p['ANH_URL'] ?: 'uploads/products/product-05.jpg');
                $rating = (float)$p['DIEM_TB'];
                $revCount = (int)$p['SO_DANH_GIA'];
                ?>
                <article class="product-card">
                    <a href="/catalog/product.php?id=<?= (int)$p['ID'] ?>" class="product-thumb">
                        <img src="<?= e($img) ?>" alt="<?= e($p['TEN']) ?>" loading="lazy">
                        <span class="cat-badge"><?= e($p['TEN_DANH_MUC']) ?></span>
                        <?php if ($stock <= 0): ?>
                            <span class="stock-overlay">Tạm hết hàng</span>
                        <?php endif; ?>
                    </a>
                    <div class="product-body">
                        <div class="product-meta-top">
                            <span class="origin-tag"><i class="fa-solid fa-location-dot"></i> <?= e($p['NOI_TRONG'] ?: $p['TEN_NHA_CUNG_CAP']) ?></span>
                            <?php if ($revCount > 0): ?>
                                <span class="rating-tag"><i class="fa-solid fa-star"></i> <?= number_format($rating, 1) ?> (<?= $revCount ?>)</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="product-title">
                            <a href="/catalog/product.php?id=<?= (int)$p['ID'] ?>"><?= e($p['TEN']) ?></a>
                        </h3>
                        <p class="product-supplier"><?= e($p['TEN_NHA_CUNG_CAP']) ?></p>

                        <div class="product-footer">
                            <div class="price-wrap">
                                <strong class="price"><?= format_vnd($p['GIA_BAN']) ?></strong>
                                <span class="unit">/ <?= e($p['DON_VI']) ?></span>
                            </div>
                            <div class="stock-note">
                                <?= $stock > 0 ? 'Còn ' . format_qty($stock) . ' ' . e($p['DON_VI']) : 'Hết hàng' ?>
                            </div>
                        </div>

                        <form method="post" action="/cart/action.php" class="add-cart-form js-ajax-cart">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?= (int)$p['ID'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="return_url" value="<?= e($_SERVER['REQUEST_URI'] ?? 'index.php') ?>">
                            <button type="submit" class="btn btn-primary btn-block" <?= $stock <= 0 ? 'disabled' : '' ?>>
                                <?= $stock > 0 ? '+ Thêm vào giỏ' : 'Tạm hết hàng' ?>
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
        </div>
    </div>
</section>

<section class="farms-section" id="farms">
    <div class="container">
        <div class="section-head">
            <h2>Hợp tác xã &amp; Nhà vườn đối tác</h2>
            <p>Mỗi lô hàng đều gắn nguồn gốc vùng trồng, ngày thu hoạch và hạn sử dụng rõ ràng.</p>
        </div>
        <div class="farm-grid">
            <?php foreach ($suppliers as $s): ?>
                <a class="farm-card" href="/catalog/partner.php?id=<?= (int)$s['ID'] ?>">
                    <div class="farm-badge"><i class="fa-solid fa-leaf"></i> <?= e($s['CHUNG_NHAN'] ?: 'Nông sản sạch') ?></div>
                    <h3><?= e($s['TEN']) ?></h3>
                    <p class="farm-loc"><i class="fa-solid fa-location-dot"></i> <?= e($s['DIA_CHI']) ?></p>
                    <p class="farm-desc"><?= e($s['MO_TA']) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
