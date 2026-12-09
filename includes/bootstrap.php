<?php
/**
 * Application bootstrap: session, CSRF protection, formatting, auth, and flash helpers.
 */

declare(strict_types=1);

ini_set('default_charset', 'UTF-8');
header('Content-Type: text/html; charset=UTF-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/seed.php';
require_once __DIR__ . '/cart_service.php';

ensure_seeded_database();

function e(?string $val): string
{
    return htmlspecialchars((string)$val, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function public_asset_path(?string $path): string
{
    $path = trim((string)$path);
    if ($path === '') return '';
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) return $path;
    return app_url('/' . ltrim($path, '/'));
}

function app_base_path(): string
{
    static $basePath = null;
    if ($basePath !== null) return $basePath;

    $projectRoot = realpath(dirname(__DIR__));
    $documentRoot = realpath((string)($_SERVER['DOCUMENT_ROOT'] ?? ''));
    if ($projectRoot !== false && $documentRoot !== false) {
        $rootPrefix = rtrim($documentRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (str_starts_with(strtolower($projectRoot . DIRECTORY_SEPARATOR), strtolower($rootPrefix))) {
            $relative = substr($projectRoot, strlen(rtrim($documentRoot, DIRECTORY_SEPARATOR)));
            $basePath = '/' . trim(str_replace('\\', '/', $relative), '/');
            if ($basePath === '/') $basePath = '';
            return $basePath;
        }
    }

    $basePath = '';
    return $basePath;
}

function app_url(string $path = ''): string
{
    if ($path === '' || $path === '/') return app_base_path() . '/';
    if (preg_match('/^(?:https?:)?\\/\\//i', $path) || preg_match('/^(?:mailto|tel):/i', $path) || str_starts_with($path, '#')) {
        return $path;
    }

    $basePath = app_base_path();
    $path = '/' . ltrim($path, '/');
    if ($basePath !== '' && ($path === $basePath || str_starts_with($path, $basePath . '/'))) {
        return $path;
    }
    return $basePath . $path;
}

function format_vnd(float|int|string|null $amount): string
{
    return number_format((float)$amount, 0, ',', '.') . ' đ';
}

function product_image_extension(string $mimeType): ?string
{
    return match ($mimeType) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        default => null,
    };
}

function save_product_upload(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_PARTIAL) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Tải ảnh thất bại. Vui lòng chọn lại file.');
    }
    if ((int)($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new RuntimeException('Ảnh đại diện không được vượt quá 5 MB.');
    }

    $tmp = (string)($file['tmp_name'] ?? '');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $tmp !== '' ? $finfo->file($tmp) : false;
    $extension = is_string($mime) ? product_image_extension($mime) : null;
    if (!$extension) {
        throw new RuntimeException('Chỉ hỗ trợ ảnh JPG, PNG, WEBP hoặc GIF.');
    }

    $uploadDir = dirname(__DIR__) . '/uploads/products';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
        throw new RuntimeException('Không thể tạo thư mục lưu ảnh sản phẩm.');
    }

    $fileName = 'product-' . bin2hex(random_bytes(12)) . '.' . $extension;
    if (!move_uploaded_file($tmp, $uploadDir . '/' . $fileName)) {
        throw new RuntimeException('Không thể lưu ảnh sản phẩm.');
    }
    return 'uploads/products/' . $fileName;
}

function save_product_image_url(string $url): ?string
{
    $url = trim($url);
    if ($url === '') {
        return null;
    }
    if (str_starts_with($url, 'uploads/products/')) {
        $localPath = dirname(__DIR__) . '/' . $url;
        return is_file($localPath) ? $url : null;
    }
    if (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('/^https?:\/\//i', $url)) {
        throw new RuntimeException('Đường dẫn ảnh phải là URL http/https hoặc ảnh đã tải lên.');
    }

    $context = stream_context_create([
        'http' => ['timeout' => 20, 'user_agent' => 'NongSanXanh/1.0'],
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);
    $contents = @file_get_contents($url, false, $context);
    if ($contents === false) {
        throw new RuntimeException('Không thể tải ảnh từ URL này.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->buffer($contents);
    $extension = is_string($mime) ? product_image_extension($mime) : null;
    if (!$extension) {
        throw new RuntimeException('URL không trỏ đến ảnh JPG, PNG, WEBP hoặc GIF.');
    }

    $uploadDir = dirname(__DIR__) . '/uploads/products';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
        throw new RuntimeException('Không thể tạo thư mục lưu ảnh sản phẩm.');
    }
    $fileName = 'product-' . bin2hex(random_bytes(12)) . '.' . $extension;
    if (!file_put_contents($uploadDir . '/' . $fileName, $contents)) {
        throw new RuntimeException('Không thể lưu ảnh sản phẩm.');
    }
    return 'uploads/products/' . $fileName;
}

function format_qty(float|int|string|null $qty): string
{
    $num = (float)$qty;
    if (abs($num - round($num)) < 0.0001) {
        return (string)(int)round($num);
    }
    return rtrim(rtrim(number_format($num, 3, '.', ''), '0'), '.');
}

function format_oracle_date(?string $dateStr, string $outFormat = 'd/m/Y'): string
{
    if (!$dateStr) {
        return '—';
    }
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return e($dateStr);
    }
    return date($outFormat, $ts);
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(403);
        die('Phiên làm việc không hợp lệ (CSRF). Vui lòng tải lại trang và thử lại.');
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['_flashes'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['_flashes'] ?? [];
    unset($_SESSION['_flashes']);
    return $flashes;
}

function redirect(string $url): never
{
    if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
        $url = app_url($url);
    }
    header('Location: ' . $url);
    exit;
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $cached = null;
    if ($cached !== null && (int)$cached['ID'] === (int)$_SESSION['user_id']) {
        return $cached;
    }

    $stmt = db()->prepare(
        "SELECT ID, HO_TEN, EMAIL, SO_DIEN_THOAI, VAI_TRO, TRANG_THAI, NGAY_TAO
         FROM NGUOI_DUNG WHERE ID = :id"
    );
    $stmt->execute([':id' => (int)$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user || $user['TRANG_THAI'] !== 'HOAT_DONG') {
        unset($_SESSION['user_id']);
        return null;
    }
    $cached = $user;
    return $cached;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function can_access_admin(?array $user = null): bool
{
    $user = $user ?? current_user();
    return $user !== null && in_array($user['VAI_TRO'], ['QUAN_TRI', 'NHAN_VIEN'], true);
}

function require_login(string $redirectTo = '/auth/login.php'): array
{
    $user = current_user();
    if (!$user) {
        set_flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
        redirect($redirectTo);
    }
    return $user;
}

function login_user(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    merge_guest_cart_into_db($userId);
}

function logout_user(): void
{
    unset($_SESSION['user_id']);
    session_regenerate_id(true);
}

function db_value_label(string $value): string
{
    $value = trim($value);
    if ($value === '') {
        return 'Chưa cập nhật';
    }

    return match ($value) {
        'QUAN_TRI' => 'Quản trị viên',
        'NHAN_VIEN' => 'Nhân viên',
        'KHACH_HANG' => 'Khách hàng',
        'HOAT_DONG' => 'Hoạt động',
        'KHOA' => 'Đã khóa',
        'NGUNG_HOAT_DONG' => 'Ngừng hoạt động',
        'DANG_BAN' => 'Đang bán',
        'NGUNG_BAN' => 'Ngừng bán',
        'CHO_XAC_NHAN' => 'Chờ xác nhận',
        'DA_XAC_NHAN' => 'Đã xác nhận',
        'DANG_GIAO' => 'Đang giao hàng',
        'DA_GIAO' => 'Đã giao hàng',
        'DA_HUY' => 'Đã hủy',
        'CHO_THANH_TOAN' => 'Chờ thanh toán',
        'DA_THANH_TOAN' => 'Đã thanh toán',
        'CHO_LAY_HANG' => 'Chờ lấy hàng',
        'THAT_BAI' => 'Thất bại',
        'TIEN_MAT' => 'Thanh toán khi nhận hàng (COD)',
        'CHUYEN_KHOAN', 'ONLINE' => 'Chuyển khoản ngân hàng / QR',
        default => mb_convert_case(
            str_replace('_', ' ', mb_strtolower($value, 'UTF-8')),
            MB_CASE_TITLE,
            'UTF-8'
        ),
    };
}

function order_status_meta(string $status): array
{
    return match ($status) {
        'CHO_XAC_NHAN' => ['label' => 'Chờ xác nhận', 'class' => 'badge-warning'],
        'DA_XAC_NHAN'  => ['label' => 'Đã xác nhận', 'class' => 'badge-info'],
        'DANG_GIAO'    => ['label' => 'Đang giao hàng', 'class' => 'badge-primary'],
        'DA_GIAO'      => ['label' => 'Đã giao thành công', 'class' => 'badge-success'],
        'DA_HUY'       => ['label' => 'Đã hủy', 'class' => 'badge-danger'],
        default        => ['label' => db_value_label($status), 'class' => 'badge-secondary'],
    };
}

function payment_method_label(string $method): string
{
    return match ($method) {
        'TIEN_MAT'     => 'Thanh toán khi nhận hàng (COD)',
        'CHUYEN_KHOAN', 'ONLINE'
                       => 'Chuyển khoản ngân hàng / QR',
        default        => db_value_label($method),
    };
}

function payment_status_meta(string $status): array
{
    return match ($status) {
        'CHO_THANH_TOAN' => ['label' => 'Chờ thanh toán', 'class' => 'badge-warning'],
        'DA_THANH_TOAN'  => ['label' => 'Đã thanh toán', 'class' => 'badge-success'],
        'THAT_BAI'       => ['label' => 'Thất bại', 'class' => 'badge-danger'],
        default          => ['label' => db_value_label($status), 'class' => 'badge-secondary'],
    };
}

function shipping_status_meta(string $status): array
{
    return match ($status) {
        'CHO_LAY_HANG' => ['label' => 'Chờ lấy hàng', 'class' => 'badge-warning'],
        'DANG_GIAO'    => ['label' => 'Đang vận chuyển', 'class' => 'badge-primary'],
        'DA_GIAO'      => ['label' => 'Đã giao tận nơi', 'class' => 'badge-success'],
        'THAT_BAI'     => ['label' => 'Giao thất bại', 'class' => 'badge-danger'],
        default        => ['label' => db_value_label($status), 'class' => 'badge-secondary'],
    };
}

function compute_shipping_fee(float $subtotal): float
{
    if ($subtotal <= 0) {
        return 0.0;
    }
    return $subtotal >= 300000 ? 0.0 : 25000.0;
}
