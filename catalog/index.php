<?php
/**
 * Storefront homepage: product catalog, search, sorting, and a product transparency showcase.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$pdo = db();

$search = trim((string)($_GET['q'] ?? ''));
$catId = (int)($_GET['cat'] ?? 0);
$sort = (string)($_GET['sort'] ?? 'newest');
$perPage = 9;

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
    $where[] = '(LOWER(sp.TEN) LIKE :kw1 OR LOWER(sp.MO_TA) LIKE :kw2)';
    $params[':kw1'] = $kw;
    $params[':kw2'] = $kw;
}

$orderBy = match ($sort) {
    'price_asc'  => 'sp.GIA_BAN ASC, sp.ID DESC',
    'price_desc' => 'sp.GIA_BAN DESC, sp.ID DESC',
    'rating'     => 'DIEM_TB DESC, sp.ID DESC',
    default      => 'sp.NGAY_TAO DESC, sp.ID DESC',
};

$countStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM SAN_PHAM sp WHERE ' . implode(' AND ', $where)
);
$countStmt->execute($params);
$totalProducts = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalProducts / $perPage));
$currentPage = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
$offset = ($currentPage - 1) * $perPage;

$sql = "SELECT sp.ID, sp.TEN, sp.MO_TA, sp.DON_VI, sp.GIA_BAN,
               dm.ID AS DANH_MUC_ID, dm.TEN AS TEN_DANH_MUC,
               (SELECT MAX(a.DUONG_DAN) FROM ANH_SAN_PHAM a WHERE a.SAN_PHAM_ID = sp.ID AND a.LA_ANH_DAI_DIEN = 'Y') AS ANH_URL,
               NVL(sp.TON_KHO, 0) AS TON_KHO,
               (SELECT NVL(ROUND(AVG(dg.SO_SAO), 1), 0) FROM DANH_GIA dg WHERE dg.SAN_PHAM_ID = sp.ID) AS DIEM_TB,
               (SELECT COUNT(*) FROM DANH_GIA dg WHERE dg.SAN_PHAM_ID = sp.ID) AS SO_DANH_GIA
        FROM SAN_PHAM sp
        JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
        WHERE " . implode(' AND ', $where) . "
        ORDER BY " . $orderBy . "
        OFFSET :row_offset ROWS FETCH NEXT :page_size ROWS ONLY";

$stmt = $pdo->prepare($sql);
$stmt->execute(array_merge($params, [
    ':row_offset' => $offset,
    ':page_size' => $perPage,
]));
$products = $stmt->fetchAll();
$traceProduct = $products[0] ?? null;
$paginationUrl = static function (int $targetPage) use ($search, $catId, $sort): string {
    $query = ['page' => $targetPage];
    if ($search !== '') {
        $query['q'] = $search;
    }
    if ($catId > 0) {
        $query['cat'] = $catId;
    }
    if ($sort !== 'newest') {
        $query['sort'] = $sort;
    }
    return app_url('/index.php') . '?' . http_build_query($query) . '#catalog';
};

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
                Kiểm soát chặt chẽ chất lượng, chứng nhận VietGAP &amp; hữu cơ.
            </p>
            <div class="hero-actions">
                <a href="<?= e(app_url('/#catalog')) ?>" class="btn btn-primary btn-lg">Khám phá nông sản</a>
                <a href="<?= e(app_url('/#farms')) ?>" class="btn btn-outline-light btn-lg">Truy xuất nguồn gốc</a>
            </div>
        </div>
        <div class="hero-stats-card">
            <div class="stat-item">
                <strong><?= $totalProducts ?>+</strong>
                <span>Mặt hàng tươi mới</span>
            </div>
            <div class="stat-item">
                <strong>100%</strong>
                <span>Thông tin sản phẩm minh bạch</span>
            </div>
            <div class="stat-item">
                <strong>100%</strong>
                <span>Nguồn hàng minh bạch</span>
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
                <a href="<?= e(app_url('/index.php')) ?><?= $search !== '' ? '?q=' . urlencode($search) : '' ?>"
                   class="<?= $catId === 0 ? 'active' : '' ?>">
                    <span><i class="fa-solid fa-border-all"></i> Tất cả</span>
                    <b><?= $totalProducts ?></b>
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= e(app_url('/index.php')) ?>?cat=<?= (int)$cat['ID'] ?><?= $search !== '' ? '&q=' . urlencode($search) : '' ?>&sort=<?= urlencode($sort) ?>"
                       class="<?= $catId === (int)$cat['ID'] ? 'active' : '' ?>">
                        <span><?= e($cat['TEN']) ?></span>
                        <b><?= (int)$cat['SO_SP'] ?></b>
                    </a>
                <?php endforeach; ?>
            </nav>
        </aside>

        <div class="catalog-main">
            <div class="catalog-toolbar catalog-toolbar-inline">
                <form method="get" action="<?= e(app_url('/index.php')) ?>" class="search-sort-form">
                    <?php if ($catId > 0): ?>
                        <input type="hidden" name="cat" value="<?= $catId ?>">
                    <?php endif; ?>
                    <div class="search-box">
                        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Tìm rau củ, trái cây, gạo...">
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
                    <a href="<?= e(app_url('/index.php')) ?>" class="btn btn-primary">Xem tất cả sản phẩm</a>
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
                    <a href="<?= e(app_url('/catalog/product.php')) ?>?id=<?= (int)$p['ID'] ?>" class="product-thumb">
                        <img src="<?= e($img) ?>" alt="<?= e($p['TEN']) ?>" loading="lazy">
                        <span class="cat-badge"><?= e($p['TEN_DANH_MUC']) ?></span>
                        <?php if ($stock <= 0): ?>
                            <span class="stock-overlay">Tạm hết hàng</span>
                        <?php endif; ?>
                    </a>
                    <div class="product-body">
                        <div class="product-meta-top">
                            <?php if ($revCount > 0): ?>
                                <span class="rating-tag"><i class="fa-solid fa-star"></i> <?= number_format($rating, 1) ?> (<?= $revCount ?>)</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="product-title">
                            <a href="<?= e(app_url('/catalog/product.php')) ?>?id=<?= (int)$p['ID'] ?>"><?= e($p['TEN']) ?></a>
                        </h3>

                        <div class="product-footer">
                            <div class="price-wrap">
                                <strong class="price"><?= format_vnd($p['GIA_BAN']) ?></strong>
                                <span class="unit">/ <?= e($p['DON_VI']) ?></span>
                            </div>
                            <div class="stock-note">
                                <?= $stock > 0 ? 'Còn ' . format_qty($stock) . ' ' . e($p['DON_VI']) : 'Hết hàng' ?>
                            </div>
                        </div>

                        <form method="post" action="<?= e(app_url('/cart/action.php')) ?>" class="add-cart-form">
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
                <div class="catalog-pagination-wrap">
                    <p class="catalog-pagination-summary">
                        Hiển thị <?= $offset + 1 ?>–<?= $offset + count($products) ?> trong <?= $totalProducts ?> sản phẩm
                    </p>
                    <?php if ($totalPages > 1): ?>
                        <?php
                        $pageWindowStart = max(1, min($currentPage - 2, $totalPages - 4));
                        $pageWindowEnd = min($totalPages, $pageWindowStart + 4);
                        ?>
                        <nav class="catalog-pagination" aria-label="Phân trang sản phẩm">
                            <?php if ($currentPage > 1): ?>
                                <a href="<?= e($paginationUrl($currentPage - 1)) ?>" aria-label="Trang trước">
                                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                                </a>
                            <?php else: ?>
                                <span class="disabled" aria-disabled="true">
                                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                                </span>
                            <?php endif; ?>

                            <?php if ($pageWindowStart > 1): ?>
                                <a href="<?= e($paginationUrl(1)) ?>">1</a>
                                <?php if ($pageWindowStart > 2): ?>
                                    <span class="pagination-ellipsis" aria-hidden="true">…</span>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php for ($pageNumber = $pageWindowStart; $pageNumber <= $pageWindowEnd; $pageNumber++): ?>
                                <a href="<?= e($paginationUrl($pageNumber)) ?>"
                                   class="<?= $pageNumber === $currentPage ? 'active' : '' ?>"
                                   <?= $pageNumber === $currentPage ? 'aria-current="page"' : '' ?>>
                                    <?= $pageNumber ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($pageWindowEnd < $totalPages): ?>
                                <?php if ($pageWindowEnd < $totalPages - 1): ?>
                                    <span class="pagination-ellipsis" aria-hidden="true">…</span>
                                <?php endif; ?>
                                <a href="<?= e($paginationUrl($totalPages)) ?>"><?= $totalPages ?></a>
                            <?php endif; ?>

                            <?php if ($currentPage < $totalPages): ?>
                                <a href="<?= e($paginationUrl($currentPage + 1)) ?>" aria-label="Trang sau">
                                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </a>
                            <?php else: ?>
                                <span class="disabled" aria-disabled="true">
                                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                                </span>
                            <?php endif; ?>
                        </nav>
                    <?php endif; ?>
                </div>
    <?php endif; ?>
        </div>
    </div>
</section>

<section class="farms-section traceability-section" id="farms">
    <div class="container traceability-layout">
        <div class="traceability-copy">
            <span class="traceability-kicker"><i class="fa-solid fa-leaf" aria-hidden="true"></i> MINH BẠCH TRONG TỪNG BƯỚC</span>
            <h2>Truy xuất nguồn gốc <span>An tâm khi chọn mua</span></h2>
            <p class="traceability-intro">
                Xem thông tin sản phẩm, kiểm tra tồn kho trước khi đặt và theo dõi đơn hàng sau khi mua — tất cả đều rõ ràng ngay trên website.
            </p>
            <a class="btn btn-primary traceability-cta" href="#catalog">
                Khám phá nông sản <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>

            <ol class="traceability-steps">
                <li>
                    <span class="trace-step-number">01</span>
                    <div>
                        <strong>Thông tin dễ kiểm tra</strong>
                        <p>Giá bán, đơn vị, danh mục và đánh giá được hiển thị trên trang sản phẩm.</p>
                    </div>
                </li>
                <li>
                    <span class="trace-step-number">02</span>
                    <div>
                        <strong>Tồn kho được xác nhận</strong>
                        <p>Số lượng còn được đối chiếu khi thêm vào giỏ và khi đặt hàng.</p>
                    </div>
                </li>
                <li>
                    <span class="trace-step-number">03</span>
                    <div>
                        <strong>Theo dõi đơn hàng</strong>
                        <p>Cập nhật trạng thái thanh toán và vận chuyển trong tài khoản của bạn.</p>
                    </div>
                </li>
            </ol>
        </div>

        <div class="traceability-visual">
            <div class="traceability-orbit traceability-orbit-one" aria-hidden="true"></div>
            <div class="traceability-orbit traceability-orbit-two" aria-hidden="true"></div>
            <span class="traceability-visual-label"><i class="fa-solid fa-seedling" aria-hidden="true"></i> TỪ SẢN PHẨM ĐẾN ĐƠN HÀNG</span>

            <?php if ($traceProduct): ?>
                <a class="trace-product-card" href="<?= e(app_url('/catalog/product.php?id=' . (int)$traceProduct['ID'])) ?>">
                    <div class="trace-product-heading">
                        <span>THÔNG TIN SẢN PHẨM</span>
                        <span class="trace-product-stock <?= (float)$traceProduct['TON_KHO'] > 0 ? 'available' : 'unavailable' ?>">
                            <i class="fa-solid fa-circle" aria-hidden="true"></i>
                            <?= (float)$traceProduct['TON_KHO'] > 0 ? 'Còn hàng' : 'Tạm hết' ?>
                        </span>
                    </div>
                    <div class="trace-product-main">
                        <img src="<?= e(public_asset_path($traceProduct['ANH_URL'] ?: 'uploads/products/product-05.jpg')) ?>"
                             alt="<?= e($traceProduct['TEN']) ?>">
                        <div class="trace-product-details">
                            <span class="trace-product-category"><?= e($traceProduct['TEN_DANH_MUC']) ?></span>
                            <h3><?= e($traceProduct['TEN']) ?></h3>
                            <strong class="trace-product-price"><?= format_vnd($traceProduct['GIA_BAN']) ?><small> / <?= e($traceProduct['DON_VI']) ?></small></strong>
                        </div>
                    </div>
                    <div class="trace-product-footer">
                        <span><i class="fa-solid fa-box" aria-hidden="true"></i> Còn <?= format_qty($traceProduct['TON_KHO']) ?> <?= e($traceProduct['DON_VI']) ?></span>
                        <?php if ((int)$traceProduct['SO_DANH_GIA'] > 0): ?>
                            <span><i class="fa-solid fa-star" aria-hidden="true"></i> <?= number_format((float)$traceProduct['DIEM_TB'], 1) ?></span>
                        <?php endif; ?>
                    </div>
                </a>
            <?php else: ?>
                <div class="trace-product-card trace-product-empty">
                    <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>
                    <strong>Sản phẩm đang được cập nhật</strong>
                    <span>Thông tin sẽ hiển thị tại đây khi có sản phẩm đang bán.</span>
                </div>
            <?php endif; ?>

            <div class="traceability-stamp">
                <span class="traceability-stamp-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                <span><strong>Rõ ràng từng bước</strong><small>Tồn kho · Đơn hàng · Vận chuyển</small></span>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
