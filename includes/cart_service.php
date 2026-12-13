<?php
/**
 * Cart & Inventory service backed by Oracle GIO_HANG / CHI_TIET_GIO_HANG and SAN_PHAM.TON_KHO.
 * Guests use $_SESSION['guest_cart'], seamlessly merged into Oracle on login.
 */

declare(strict_types=1);

function get_product_available_stock(int $productId): float
{
    $stmt = db()->prepare(
        'SELECT NVL(TON_KHO, 0) FROM SAN_PHAM WHERE ID = :sp_id'
    );
    $stmt->execute([':sp_id' => $productId]);
    return (float)$stmt->fetchColumn();
}

function get_or_create_user_cart_id(int $userId): int
{
    $pdo = db();
    $stmt = $pdo->prepare('SELECT ID FROM GIO_HANG WHERE NGUOI_DUNG_ID = :uid');
    $stmt->execute([':uid' => $userId]);
    $cartId = $stmt->fetchColumn();
    if ($cartId) {
        return (int)$cartId;
    }

    // The user/cart relationship is unique. If two requests create the cart
    // concurrently, the losing request should reuse the cart created by the
    // winner instead of failing with ORA-00001 on NGUOI_DUNG_ID.
    try {
        $ins = $pdo->prepare('INSERT INTO GIO_HANG (NGUOI_DUNG_ID) VALUES (:uid)');
        $ins->execute([':uid' => $userId]);
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') {
            throw $e;
        }

        $stmt->execute([':uid' => $userId]);
        $cartId = $stmt->fetchColumn();
        if ($cartId === false) {
            throw $e;
        }
        return (int)$cartId;
    }
    return db_last_insert_id($pdo, 'GIO_HANG');
}

function merge_guest_cart_into_db(int $userId): void
{
    $guest = $_SESSION['guest_cart'] ?? [];
    if (empty($guest)) {
        return;
    }

    db_transaction(function (PDO $pdo) use ($userId, $guest): void {
        $cartId = get_or_create_user_cart_id($userId);
        foreach ($guest as $spId => $qty) {
            $spId = (int)$spId;
            $qty = (float)$qty;
            if ($spId <= 0 || $qty <= 0) {
                continue;
            }
            $stock = get_product_available_stock($spId);
            if ($stock <= 0) {
                continue;
            }
            $sel = $pdo->prepare(
                'SELECT SO_LUONG FROM CHI_TIET_GIO_HANG WHERE GIO_HANG_ID = :gid AND SAN_PHAM_ID = :spid'
            );
            $sel->execute([':gid' => $cartId, ':spid' => $spId]);
            $existing = $sel->fetchColumn();
            if ($existing !== false) {
                $newQty = min($stock, (float)$existing + $qty);
                $upd = $pdo->prepare(
                    'UPDATE CHI_TIET_GIO_HANG SET SO_LUONG = :qty WHERE GIO_HANG_ID = :gid AND SAN_PHAM_ID = :spid'
                );
                $upd->execute([':qty' => $newQty, ':gid' => $cartId, ':spid' => $spId]);
            } else {
                $newQty = min($stock, $qty);
                $ins = $pdo->prepare(
                    'INSERT INTO CHI_TIET_GIO_HANG (GIO_HANG_ID, SAN_PHAM_ID, SO_LUONG) VALUES (:gid, :spid, :qty)'
                );
                $ins->execute([':gid' => $cartId, ':spid' => $spId, ':qty' => $newQty]);
            }
        }
        $pdo->prepare('UPDATE GIO_HANG SET NGAY_CAP_NHAT = SYSTIMESTAMP WHERE ID = :gid')
            ->execute([':gid' => $cartId]);
    });

    unset($_SESSION['guest_cart']);
}

function cart_add_item(int $productId, float $qty): array
{
    if ($qty <= 0) {
        return ['ok' => false, 'message' => 'Số lượng phải lớn hơn 0.'];
    }

    $pdo = db();
    $pStmt = $pdo->prepare(
        "SELECT ID, TEN, TRANG_THAI FROM SAN_PHAM WHERE ID = :id"
    );
    $pStmt->execute([':id' => $productId]);
    $product = $pStmt->fetch();
    if (!$product || $product['TRANG_THAI'] !== 'DANG_BAN') {
        return ['ok' => false, 'message' => 'Sản phẩm không tồn tại hoặc đã ngừng bán.'];
    }

    $stock = get_product_available_stock($productId);
    if ($stock <= 0) {
        return ['ok' => false, 'message' => 'Sản phẩm hiện đã hết hàng trong kho.'];
    }

    $user = current_user();
    if (!$user) {
        $current = (float)($_SESSION['guest_cart'][$productId] ?? 0);
        $target = min($stock, $current + $qty);
        $_SESSION['guest_cart'][$productId] = $target;
        return ['ok' => true, 'message' => "Đã thêm \"{$product['TEN']}\" vào giỏ hàng."];
    }

    $userId = (int)$user['ID'];
    db_transaction(function (PDO $pdo) use ($userId, $productId, $qty, $stock): void {
        $cartId = get_or_create_user_cart_id($userId);
        $sel = $pdo->prepare(
            'SELECT SO_LUONG FROM CHI_TIET_GIO_HANG WHERE GIO_HANG_ID = :gid AND SAN_PHAM_ID = :spid'
        );
        $sel->execute([':gid' => $cartId, ':spid' => $productId]);
        $existing = $sel->fetchColumn();
        if ($existing !== false) {
            $newQty = min($stock, (float)$existing + $qty);
            $pdo->prepare(
                'UPDATE CHI_TIET_GIO_HANG SET SO_LUONG = :qty WHERE GIO_HANG_ID = :gid AND SAN_PHAM_ID = :spid'
            )->execute([':qty' => $newQty, ':gid' => $cartId, ':spid' => $productId]);
        } else {
            $newQty = min($stock, $qty);
            $pdo->prepare(
                'INSERT INTO CHI_TIET_GIO_HANG (GIO_HANG_ID, SAN_PHAM_ID, SO_LUONG) VALUES (:gid, :spid, :qty)'
            )->execute([':gid' => $cartId, ':spid' => $productId, ':qty' => $newQty]);
        }
        $pdo->prepare('UPDATE GIO_HANG SET NGAY_CAP_NHAT = SYSTIMESTAMP WHERE ID = :gid')
            ->execute([':gid' => $cartId]);
    });

    return ['ok' => true, 'message' => "Đã thêm \"{$product['TEN']}\" vào giỏ hàng."];
}

function cart_update_item(int $productId, float $qty): array
{
    if ($qty <= 0) {
        return cart_remove_item($productId);
    }
    $stock = get_product_available_stock($productId);
    if ($stock <= 0) {
        cart_remove_item($productId);
        return ['ok' => false, 'message' => 'Sản phẩm đã hết hàng nên đã được xóa khỏi giỏ.'];
    }
    $capped = min($stock, $qty);
    $clipped = $qty > $stock;

    $user = current_user();
    if (!$user) {
        if (isset($_SESSION['guest_cart'][$productId])) {
            $_SESSION['guest_cart'][$productId] = $capped;
        }
    } else {
        $cartId = get_or_create_user_cart_id((int)$user['ID']);
        $pdo = db();
        $pdo->prepare(
            'UPDATE CHI_TIET_GIO_HANG SET SO_LUONG = :qty WHERE GIO_HANG_ID = :gid AND SAN_PHAM_ID = :spid'
        )->execute([':qty' => $capped, ':gid' => $cartId, ':spid' => $productId]);
        $pdo->prepare('UPDATE GIO_HANG SET NGAY_CAP_NHAT = SYSTIMESTAMP WHERE ID = :gid')
            ->execute([':gid' => $cartId]);
    }

    if ($clipped) {
        return ['ok' => true, 'message' => 'Đã điều chỉnh số lượng theo tồn kho còn lại (' . format_qty($stock) . ').'];
    }
    return ['ok' => true, 'message' => 'Đã cập nhật giỏ hàng.'];
}

function cart_remove_item(int $productId): array
{
    $user = current_user();
    if (!$user) {
        unset($_SESSION['guest_cart'][$productId]);
    } else {
        $cartId = get_or_create_user_cart_id((int)$user['ID']);
        $pdo = db();
        $pdo->prepare(
            'DELETE FROM CHI_TIET_GIO_HANG WHERE GIO_HANG_ID = :gid AND SAN_PHAM_ID = :spid'
        )->execute([':gid' => $cartId, ':spid' => $productId]);
        $pdo->prepare('UPDATE GIO_HANG SET NGAY_CAP_NHAT = SYSTIMESTAMP WHERE ID = :gid')
            ->execute([':gid' => $cartId]);
    }
    return ['ok' => true, 'message' => 'Đã xóa sản phẩm khỏi giỏ hàng.'];
}

/** Restore canceled-order quantities to the product stock. */
function restore_order_stock(PDO $pdo, int $orderId): void
{
    $itemsStmt = $pdo->prepare(
        'SELECT SAN_PHAM_ID, SO_LUONG
         FROM CHI_TIET_DON_HANG
         WHERE DON_HANG_ID = :order_id
         ORDER BY ID'
    );
    $itemsStmt->execute([':order_id' => $orderId]);

    $stockStmt = $pdo->prepare('SELECT TON_KHO FROM SAN_PHAM WHERE ID = :product_id FOR UPDATE');
    $updateStock = $pdo->prepare('UPDATE SAN_PHAM SET TON_KHO = TON_KHO + :qty WHERE ID = :product_id');

    foreach ($itemsStmt->fetchAll() as $item) {
        $remaining = (float)$item['SO_LUONG'];
        $stockStmt->execute([':product_id' => (int)$item['SAN_PHAM_ID']]);
        if ($stockStmt->fetchColumn() === false) throw new RuntimeException('Không tìm thấy sản phẩm để hoàn tồn kho.');
        $updateStock->execute([':qty' => $remaining, ':product_id' => (int)$item['SAN_PHAM_ID']]);
    }
}

function cart_get_items(): array
{
    $pdo = db();
    $user = current_user();

    if (!$user) {
        $guest = $_SESSION['guest_cart'] ?? [];
        if (empty($guest)) {
            return [];
        }
        $ids = array_values(array_filter(array_map('intval', array_keys($guest)), fn($v) => $v > 0));
        if (empty($ids)) {
            return [];
        }
        $placeholders = [];
        $params = [];
        foreach ($ids as $idx => $id) {
            $ph = ':id' . $idx;
            $placeholders[] = $ph;
            $params[$ph] = $id;
        }
        $sql = "SELECT sp.ID, sp.TEN, sp.DON_VI, sp.GIA_BAN, sp.TRANG_THAI,
                       dm.TEN AS TEN_DANH_MUC,
                       (SELECT MAX(a.DUONG_DAN) FROM ANH_SAN_PHAM a WHERE a.SAN_PHAM_ID = sp.ID AND a.LA_ANH_DAI_DIEN = 'Y') AS ANH_URL,
                        NVL(sp.TON_KHO, 0) AS TON_KHO
                FROM SAN_PHAM sp
                JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
                WHERE sp.ID IN (" . implode(',', $placeholders) . ")";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $qty = (float)($guest[(int)$row['ID']] ?? 0);
            if ($qty <= 0) {
                continue;
            }
            $row['SO_LUONG'] = $qty;
            $row['THANH_TIEN'] = $qty * (float)$row['GIA_BAN'];
            $items[] = $row;
        }
        return $items;
    }

    $sql = "SELECT sp.ID, sp.TEN, sp.DON_VI, sp.GIA_BAN, sp.TRANG_THAI,
                   ct.SO_LUONG,
                   (ct.SO_LUONG * sp.GIA_BAN) AS THANH_TIEN,
                   dm.TEN AS TEN_DANH_MUC,
                   (SELECT MAX(a.DUONG_DAN) FROM ANH_SAN_PHAM a WHERE a.SAN_PHAM_ID = sp.ID AND a.LA_ANH_DAI_DIEN = 'Y') AS ANH_URL,
                    NVL(sp.TON_KHO, 0) AS TON_KHO
            FROM GIO_HANG gh
            JOIN CHI_TIET_GIO_HANG ct ON ct.GIO_HANG_ID = gh.ID
            JOIN SAN_PHAM sp ON sp.ID = ct.SAN_PHAM_ID
            JOIN DANH_MUC dm ON dm.ID = sp.DANH_MUC_ID
            WHERE gh.NGUOI_DUNG_ID = :uid
            ORDER BY sp.TEN";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':uid' => (int)$user['ID']]);
    return $stmt->fetchAll();
}

function cart_count(): int
{
    $user = current_user();
    if (!$user) {
        return count($_SESSION['guest_cart'] ?? []);
    }
    $stmt = db()->prepare(
        'SELECT COUNT(*) FROM GIO_HANG gh JOIN CHI_TIET_GIO_HANG ct ON ct.GIO_HANG_ID = gh.ID WHERE gh.NGUOI_DUNG_ID = :uid'
    );
    $stmt->execute([':uid' => (int)$user['ID']]);
    return (int)$stmt->fetchColumn();
}
