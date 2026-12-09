<?php
/** One-time, repeatable migration removing supplier accounts/table/product link. */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$pdo = db();
$pdo->exec("UPDATE NGUOI_DUNG SET VAI_TRO = 'KHACH_HANG' WHERE VAI_TRO = 'NHA_CUNG_CAP'");

$hasProductSupplierColumn = (int)$pdo->query(
    "SELECT COUNT(*) FROM USER_TAB_COLUMNS WHERE TABLE_NAME = 'SAN_PHAM' AND COLUMN_NAME = 'NHA_CUNG_CAP_ID'"
)->fetchColumn() > 0;
if ($hasProductSupplierColumn) {
    $pdo->exec('ALTER TABLE SAN_PHAM DROP COLUMN NHA_CUNG_CAP_ID CASCADE CONSTRAINTS');
}

$hasSupplierTable = (int)$pdo->query(
    "SELECT COUNT(*) FROM USER_TABLES WHERE TABLE_NAME = 'NHA_CUNG_CAP'"
)->fetchColumn() > 0;
if ($hasSupplierTable) {
    $pdo->exec('DROP TABLE NHA_CUNG_CAP CASCADE CONSTRAINTS PURGE');
}

echo "Supplier feature removed.\n";
