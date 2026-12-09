<?php
/**
 * Handles cart add/update/remove actions for both normal form POST and AJAX JSON requests.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/cart/index.php');
}

verify_csrf();

$action = $_POST['action'] ?? 'add';
$productId = (int)($_POST['product_id'] ?? 0);
$qty = (float)($_POST['quantity'] ?? 1);
$returnUrl = $_POST['return_url'] ?? '/cart/index.php';
if (!is_string($returnUrl) || str_contains($returnUrl, '://') || str_starts_with($returnUrl, '//')) {
    $returnUrl = '/cart/index.php';
}
if (!str_starts_with($returnUrl, '/')) {
    $returnUrl = '/cart/index.php';
} else {
    $returnUrl = app_url($returnUrl);
}

try {
    $result = match ($action) {
    'add'    => cart_add_item($productId, $qty),
    'update' => cart_update_item($productId, $qty),
    'remove' => cart_remove_item($productId),
    default  => ['ok' => false, 'message' => 'Hành động không hợp lệ.'],
    };
} catch (Throwable $error) {
    error_log('Cart action failed: ' . $error->getMessage());
    $result = ['ok' => false, 'message' => 'Khong the cap nhat gio hang. Vui long thu lai.'];
}

set_flash($result['ok'] ? 'success' : 'danger', $result['message']);
redirect($returnUrl);
