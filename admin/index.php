<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$tabForLogin = (string)($_GET['tab'] ?? 'overview');
$allowedLoginTabs = ['overview','orders','products','batches','users','partners','categories','reports'];
if (!in_array($tabForLogin, $allowedLoginTabs, true)) $tabForLogin='overview';
$adminLoginNext = '/admin/' . $tabForLogin . '/index.php';
if ($tabForLogin === 'overview') $adminLoginNext='/admin/index.php';
$user = require_login('/auth/login.php?next=' . rawurlencode($adminLoginNext));
if (!is_admin_or_supplier($user)) {
    set_flash('danger', 'Bạn không có quyền truy cập khu vực quản trị.');
    redirect('/index.php');
}

$pdo = db();
$role = (string)$user['VAI_TRO'];
$tab = (string)($_GET['tab'] ?? 'overview');
$allowedTabs = ['overview', 'orders', 'products', 'batches', 'reports'];
if ($role === 'QUAN_TRI') {
    $allowedTabs = array_merge($allowedTabs, ['users', 'partners', 'categories']);
}
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'overview';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');

    try {
        if (in_array($action, ['add_user','update_user','delete_user','add_partner','update_partner','delete_partner','add_category','update_category','delete_category'], true)
            && $role !== 'QUAN_TRI') {
            throw new RuntimeException('Bạn không có quyền thực hiện thao tác này.');
        }

        if ($action === 'update_order') {
            $orderId = (int)($_POST['order_id'] ?? 0);
            $orderStatus = (string)($_POST['order_status'] ?? '');
            $paymentStatus = (string)($_POST['payment_status'] ?? '');
            $shippingStatus = (string)($_POST['shipping_status'] ?? '');
            db_transaction(function (PDO $pdo) use ($orderId, $orderStatus, $paymentStatus, $shippingStatus): void {
                $pdo->prepare('UPDATE DON_HANG SET TRANG_THAI = :st WHERE ID = :id')
                    ->execute([':st' => $orderStatus, ':id' => $orderId]);
                $paySql = $paymentStatus === 'DA_THANH_TOAN'
                    ? "UPDATE THANH_TOAN SET TRANG_THAI = :st, NGAY_THANH_TOAN = NVL(NGAY_THANH_TOAN, SYSTIMESTAMP) WHERE DON_HANG_ID = :id"
                    : 'UPDATE THANH_TOAN SET TRANG_THAI = :st WHERE DON_HANG_ID = :id';
                $pdo->prepare($paySql)->execute([':st' => $paymentStatus, ':id' => $orderId]);
                $pdo->prepare('UPDATE VAN_CHUYEN SET TRANG_THAI = :st, DON_VI_VAN_CHUYEN = :carrier, MA_VAN_DON = :waybill WHERE DON_HANG_ID = :id')
                    ->execute([
                        ':st' => $shippingStatus,
                        ':carrier' => trim((string)($_POST['carrier'] ?? '')),
                        ':waybill' => trim((string)($_POST['waybill'] ?? '')),
                        ':id' => $orderId,
                    ]);
            });
            set_flash('success', "Đã cập nhật đơn hàng #{$orderId}.");
            redirect('/admin/orders/index.php');
        }

        if ($action === 'add_user') {
            $name = trim((string)($_POST['ho_ten'] ?? ''));
            $email = mb_strtolower(trim((string)($_POST['email'] ?? '')), 'UTF-8');
            $phone = trim((string)($_POST['so_dien_thoai'] ?? ''));
            $password = (string)($_POST['mat_khau'] ?? '');
            $roleValue = (string)($_POST['vai_tro'] ?? 'KHACH_HANG');
            $status = (string)($_POST['trang_thai'] ?? 'HOAT_DONG');
            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
                throw new RuntimeException('Họ tên, email và mật khẩu chưa hợp lệ.');
            }
            $pdo->prepare("INSERT INTO NGUOI_DUNG (HO_TEN, EMAIL, SO_DIEN_THOAI, MAT_KHAU_HASH, VAI_TRO, TRANG_THAI)
                           VALUES (:name, :email, :phone, :hash, :role, :status)")
                ->execute([':name'=>$name, ':email'=>$email, ':phone'=>$phone ?: null,
                           ':hash'=>password_hash($password, PASSWORD_DEFAULT), ':role'=>$roleValue, ':status'=>$status]);
            set_flash('success', 'Đã thêm tài khoản.');
            redirect('/admin/users/index.php');
        }

        if ($action === 'update_user') {
            $id = (int)($_POST['user_id'] ?? 0);
            $name = trim((string)($_POST['ho_ten'] ?? ''));
            $email = mb_strtolower(trim((string)($_POST['email'] ?? '')), 'UTF-8');
            $phone = trim((string)($_POST['so_dien_thoai'] ?? ''));
            $password = (string)($_POST['mat_khau'] ?? '');
            $roleValue = (string)($_POST['vai_tro'] ?? 'KHACH_HANG');
            $status = (string)($_POST['trang_thai'] ?? 'HOAT_DONG');
            if ($password !== '') {
                $pdo->prepare('UPDATE NGUOI_DUNG SET HO_TEN=:name, EMAIL=:email, SO_DIEN_THOAI=:phone,
                              MAT_KHAU_HASH=:hash, VAI_TRO=:role, TRANG_THAI=:status WHERE ID=:id')
                    ->execute([':name'=>$name, ':email'=>$email, ':phone'=>$phone ?: null,
                               ':hash'=>password_hash($password, PASSWORD_DEFAULT), ':role'=>$roleValue, ':status'=>$status, ':id'=>$id]);
            } else {
                $pdo->prepare('UPDATE NGUOI_DUNG SET HO_TEN=:name, EMAIL=:email, SO_DIEN_THOAI=:phone,
                              VAI_TRO=:role, TRANG_THAI=:status WHERE ID=:id')
                    ->execute([':name'=>$name, ':email'=>$email, ':phone'=>$phone ?: null,
                               ':role'=>$roleValue, ':status'=>$status, ':id'=>$id]);
            }
            set_flash('success', 'Đã cập nhật tài khoản.');
            redirect('/admin/users/index.php');
        }

        if ($action === 'delete_user') {
            $id = (int)($_POST['user_id'] ?? 0);
            if ($id === (int)$user['ID']) throw new RuntimeException('Không thể tự xóa tài khoản đang đăng nhập.');
            $count = (int)$pdo->query("SELECT
                (SELECT COUNT(*) FROM DON_HANG WHERE NGUOI_DUNG_ID={$id}) +
                (SELECT COUNT(*) FROM DIA_CHI WHERE NGUOI_DUNG_ID={$id}) +
                (SELECT COUNT(*) FROM GIO_HANG WHERE NGUOI_DUNG_ID={$id}) +
                (SELECT COUNT(*) FROM NHA_CUNG_CAP WHERE NGUOI_DUNG_ID={$id}) FROM DUAL")->fetchColumn();
            if ($count > 0) throw new RuntimeException('Tài khoản có dữ liệu liên quan; hãy khóa thay vì xóa.');
            $pdo->prepare('DELETE FROM NGUOI_DUNG WHERE ID=:id')->execute([':id'=>$id]);
            set_flash('success', 'Đã xóa tài khoản.');
            redirect('/admin/users/index.php');
        }

        if ($action === 'add_partner' || $action === 'update_partner') {
            $id = (int)($_POST['partner_id'] ?? 0);
            $data = [
                ':uid'=>(int)($_POST['nguoi_dung_id'] ?? 0) ?: null,
                ':name'=>trim((string)($_POST['ten'] ?? '')),
                ':phone'=>trim((string)($_POST['so_dien_thoai'] ?? '')) ?: null,
                ':address'=>trim((string)($_POST['dia_chi'] ?? '')) ?: null,
                ':description'=>trim((string)($_POST['mo_ta'] ?? '')) ?: null,
                ':cert'=>trim((string)($_POST['chung_nhan'] ?? '')) ?: null,
                ':status'=>(string)($_POST['trang_thai'] ?? 'HOAT_DONG'),
            ];
            if ($data[':name'] === '') throw new RuntimeException('Tên đối tác không được để trống.');
            if ($action === 'add_partner') {
                $pdo->prepare("INSERT INTO NHA_CUNG_CAP (NGUOI_DUNG_ID,TEN,SO_DIEN_THOAI,DIA_CHI,MO_TA,CHUNG_NHAN,TRANG_THAI)
                               VALUES (:uid,:name,:phone,:address,:description,:cert,:status)")->execute($data);
            } else {
                $data[':id']=$id;
                $pdo->prepare("UPDATE NHA_CUNG_CAP SET NGUOI_DUNG_ID=:uid,TEN=:name,SO_DIEN_THOAI=:phone,DIA_CHI=:address,
                               MO_TA=:description,CHUNG_NHAN=:cert,TRANG_THAI=:status WHERE ID=:id")->execute($data);
            }
            set_flash('success', 'Đã lưu đối tác.');
            redirect('/admin/partners/index.php');
        }

        if ($action === 'delete_partner') {
            $id=(int)($_POST['partner_id']??0);
            $count=(int)$pdo->query("SELECT COUNT(*) FROM SAN_PHAM WHERE NHA_CUNG_CAP_ID={$id}")->fetchColumn();
            if($count>0) throw new RuntimeException('Đối tác đang có sản phẩm; hãy ngừng hoạt động thay vì xóa.');
            $pdo->prepare('DELETE FROM NHA_CUNG_CAP WHERE ID=:id')->execute([':id'=>$id]);
            set_flash('success','Đã xóa đối tác.');
            redirect('/admin/partners/index.php');
        }

        if ($action === 'add_category' || $action === 'update_category') {
            $id=(int)($_POST['category_id']??0);
            $parent=(int)($_POST['danh_muc_cha_id']??0) ?: null;
            $name=trim((string)($_POST['ten']??''));
            $description=trim((string)($_POST['mo_ta']??'')) ?: null;
            if($name==='') throw new RuntimeException('Tên danh mục không được để trống.');
            if($action==='add_category') {
                $pdo->prepare('INSERT INTO DANH_MUC (DANH_MUC_CHA_ID,TEN,MO_TA) VALUES (:parent,:name,:description)')
                    ->execute([':parent'=>$parent,':name'=>$name,':description'=>$description]);
            } else {
                if($parent === $id) throw new RuntimeException('Danh mục không thể là con của chính nó.');
                $pdo->prepare('UPDATE DANH_MUC SET DANH_MUC_CHA_ID=:parent,TEN=:name,MO_TA=:description WHERE ID=:id')
                    ->execute([':parent'=>$parent,':name'=>$name,':description'=>$description,':id'=>$id]);
            }
            set_flash('success','Đã lưu danh mục.');
            redirect('/admin/categories/index.php');
        }

        if ($action === 'delete_category') {
            $id=(int)($_POST['category_id']??0);
            $count=(int)$pdo->query("SELECT (SELECT COUNT(*) FROM SAN_PHAM WHERE DANH_MUC_ID={$id}) +
                                      (SELECT COUNT(*) FROM DANH_MUC WHERE DANH_MUC_CHA_ID={$id}) FROM DUAL")->fetchColumn();
            if($count>0) throw new RuntimeException('Danh mục còn sản phẩm hoặc danh mục con.');
            $pdo->prepare('DELETE FROM DANH_MUC WHERE ID=:id')->execute([':id'=>$id]);
            set_flash('success','Đã xóa danh mục.');
            redirect('/admin/categories/index.php');
        }

        if ($action === 'add_product') {
            $name=trim((string)($_POST['ten']??''));
            $category=(int)($_POST['danh_muc_id']??0);
            $supplier=(int)($_POST['nha_cung_cap_id']??0);
            $unit=trim((string)($_POST['don_vi']??'kg'));
            $price=(float)($_POST['gia_ban']??0);
            $description=trim((string)($_POST['mo_ta']??'')) ?: null;
            if($name===''||$category<=0||$supplier<=0||$price<=0) throw new RuntimeException('Thông tin sản phẩm chưa hợp lệ.');
            db_transaction(function(PDO $pdo)use($name,$category,$supplier,$unit,$price,$description):void{
                $pdo->prepare("INSERT INTO SAN_PHAM(DANH_MUC_ID,NHA_CUNG_CAP_ID,TEN,MO_TA,DON_VI,GIA_BAN,TRANG_THAI)
                               VALUES(:category,:supplier,:name,:description,:unit,:price,'DANG_BAN')")
                    ->execute([':category'=>$category,':supplier'=>$supplier,':name'=>$name,':description'=>$description,':unit'=>$unit,':price'=>$price]);
                $id=db_last_insert_id($pdo,'SAN_PHAM');
                $path=save_product_upload($_FILES['anh_upload']??[]);
                if($path===null) $path=save_product_image_url(trim((string)($_POST['anh_url']??'')));
                if($path!==null) $pdo->prepare("INSERT INTO ANH_SAN_PHAM(SAN_PHAM_ID,DUONG_DAN,LA_ANH_DAI_DIEN) VALUES(:id,:path,'Y')")
                    ->execute([':id'=>$id,':path'=>$path]);
            });
            set_flash('success','Đã thêm sản phẩm.');
            redirect('/admin/products/index.php');
        }

        if ($action === 'update_product') {
            $id=(int)($_POST['product_id']??0);
            $name=trim((string)($_POST['ten']??''));
            $category=(int)($_POST['danh_muc_id']??0);
            $supplier=(int)($_POST['nha_cung_cap_id']??0);
            $unit=trim((string)($_POST['don_vi']??'kg'));
            $price=(float)($_POST['gia_ban']??0);
            $status=(string)($_POST['trang_thai']??'DANG_BAN');
            $description=trim((string)($_POST['mo_ta']??'')) ?: null;
            $pdo->prepare("UPDATE SAN_PHAM SET DANH_MUC_ID=:category,NHA_CUNG_CAP_ID=:supplier,TEN=:name,MO_TA=:description,
                           DON_VI=:unit,GIA_BAN=:price,TRANG_THAI=:status WHERE ID=:id")
                ->execute([':category'=>$category,':supplier'=>$supplier,':name'=>$name,':description'=>$description,
                           ':unit'=>$unit,':price'=>$price,':status'=>$status,':id'=>$id]);
            $path=save_product_upload($_FILES['anh_upload']??[]);
            if($path===null) $path=save_product_image_url(trim((string)($_POST['anh_url']??'')));
            if($path!==null) db_transaction(function(PDO $pdo)use($id,$path):void{
                $pdo->prepare("UPDATE ANH_SAN_PHAM SET LA_ANH_DAI_DIEN='N' WHERE SAN_PHAM_ID=:id")->execute([':id'=>$id]);
                $pdo->prepare("INSERT INTO ANH_SAN_PHAM(SAN_PHAM_ID,DUONG_DAN,LA_ANH_DAI_DIEN) VALUES(:id,:path,'Y')")
                    ->execute([':id'=>$id,':path'=>$path]);
            });
            set_flash('success','Đã cập nhật sản phẩm.');
            redirect('/admin/products/index.php');
        }

        if ($action === 'delete_product') {
            $id=(int)($_POST['product_id']??0);
            $count=(int)$pdo->query("SELECT (SELECT COUNT(*) FROM CHI_TIET_DON_HANG WHERE SAN_PHAM_ID={$id})+
                                      (SELECT COUNT(*) FROM CHI_TIET_GIO_HANG WHERE SAN_PHAM_ID={$id})+
                                      (SELECT COUNT(*) FROM LO_HANG WHERE SAN_PHAM_ID={$id}) FROM DUAL")->fetchColumn();
            if($count>0) throw new RuntimeException('Sản phẩm đã phát sinh dữ liệu; hãy ngừng bán thay vì xóa.');
            db_transaction(function(PDO $pdo)use($id):void{
                $pdo->prepare('DELETE FROM ANH_SAN_PHAM WHERE SAN_PHAM_ID=:id')->execute([':id'=>$id]);
                $pdo->prepare('DELETE FROM DANH_GIA WHERE SAN_PHAM_ID=:id')->execute([':id'=>$id]);
                $pdo->prepare('DELETE FROM SAN_PHAM WHERE ID=:id')->execute([':id'=>$id]);
            });
            set_flash('success','Đã xóa sản phẩm.');
            redirect('/admin/products/index.php');
        }

        if ($action === 'add_batch') {
            $pdo->prepare("INSERT INTO LO_HANG(SAN_PHAM_ID,MA_LO,NOI_TRONG,NGAY_THU_HOACH,NGAY_HET_HAN,SO_LUONG_NHAP,SO_LUONG_CON,GIA_VON)
                           VALUES(:sp,:code,:place,:harvest,:expiry,:input,:remain,:cost)")
                ->execute([
                    ':sp'=>(int)($_POST['san_pham_id']??0),':code'=>trim((string)($_POST['ma_lo']??'')),
                    ':place'=>trim((string)($_POST['noi_trong']??'')) ?: null,
                    ':harvest'=>trim((string)($_POST['ngay_thu_hoach']??'')) ?: null,
                    ':expiry'=>trim((string)($_POST['ngay_het_han']??'')) ?: null,
                    ':input'=>(float)($_POST['so_luong_nhap']??0),':remain'=>(float)($_POST['so_luong_nhap']??0),
                    ':cost'=>(float)($_POST['gia_von']??0),
                ]);
            set_flash('success','Đã nhập lô.');
            redirect('/admin/batches/index.php');
        }

        if ($action === 'update_batch') {
            $id=(int)($_POST['batch_id']??0);
            $pdo->prepare("UPDATE LO_HANG SET MA_LO=:code,NOI_TRONG=:place,NGAY_THU_HOACH=:harvest,
                           NGAY_HET_HAN=:expiry,SO_LUONG_NHAP=:input,SO_LUONG_CON=:remain,GIA_VON=:cost
                           WHERE ID=:id")->execute([
                ':code'=>trim((string)($_POST['ma_lo']??'')), ':place'=>trim((string)($_POST['noi_trong']??'')) ?: null,
                ':harvest'=>trim((string)($_POST['ngay_thu_hoach']??'')) ?: null,
                ':expiry'=>trim((string)($_POST['ngay_het_han']??'')) ?: null,
                ':input'=>(float)($_POST['so_luong_nhap']??0), ':remain'=>(float)($_POST['so_luong_con']??0),
                ':cost'=>(float)($_POST['gia_von']??0), ':id'=>$id,
            ]);
            set_flash('success','Đã cập nhật lô.');
            redirect('/admin/batches/index.php');
        }

        if ($action === 'delete_batch') {
            $id=(int)($_POST['batch_id']??0);
            $count=(int)$pdo->query("SELECT COUNT(*) FROM CHI_TIET_DON_HANG WHERE LO_HANG_ID={$id}")->fetchColumn();
            if($count>0) throw new RuntimeException('Lô đã phát sinh đơn hàng.');
            $pdo->prepare('DELETE FROM LO_HANG WHERE ID=:id')->execute([':id'=>$id]);
            set_flash('success','Đã xóa lô.');
            redirect('/admin/batches/index.php');
        }

        throw new RuntimeException('Tác vụ không hợp lệ.');
    } catch (Throwable $e) {
        set_flash('danger',$e->getMessage());
        redirect('/admin/' . urlencode($tab) . '/index.php');
    }
}

$stats = [
    'orders'=>(int)$pdo->query('SELECT COUNT(*) FROM DON_HANG')->fetchColumn(),
    'pending'=>(int)$pdo->query("SELECT COUNT(*) FROM DON_HANG WHERE TRANG_THAI='CHO_XAC_NHAN'")->fetchColumn(),
    'pending_payment'=>(int)$pdo->query("SELECT COUNT(*) FROM THANH_TOAN WHERE TRANG_THAI='CHO_THANH_TOAN'")->fetchColumn(),
    'products'=>(int)$pdo->query("SELECT COUNT(*) FROM SAN_PHAM WHERE TRANG_THAI='DANG_BAN'")->fetchColumn(),
    'paid_revenue'=>(float)$pdo->query("SELECT NVL(SUM(dh.TONG_TIEN),0) FROM DON_HANG dh JOIN THANH_TOAN tt ON tt.DON_HANG_ID=dh.ID WHERE tt.TRANG_THAI='DA_THANH_TOAN'")->fetchColumn(),
];

function admin_page_number(): int
{
    return max(1, (int)($_GET['p'] ?? 1));
}

function admin_paginate(array $rows, int $perPage = 10): array
{
    $total = count($rows);
    $pages = max(1, (int)ceil($total / $perPage));
    $page = min(admin_page_number(), $pages);
    return [
        'items' => array_slice($rows, ($page - 1) * $perPage, $perPage),
        'page' => $page,
        'pages' => $pages,
        'total' => $total,
    ];
}

function admin_pagination_links(string $tab, int $page, int $pages): void
{
    if ($pages <= 1) return;
    echo '<nav class="admin-pagination">';
    for ($i = 1; $i <= $pages; $i++) {
        $query = $_GET;
        $query['p'] = $i;
        echo '<a class="' . ($i === $page ? 'active' : '') . '" href="/admin/' . e($tab) . '/index.php?' . e(http_build_query($query)) . '">' . $i . '</a>';
    }
    echo '</nav>';
}

function admin_search_toolbar(string $tab, string $placeholder, array $filters = []): void
{
    echo '<form method="get" action="/admin/' . e($tab) . '/index.php" class="admin-filter-bar">';
    echo '<input type="hidden" name="tab" value="' . e($tab) . '">';
    echo '<input type="search" name="q" value="' . e((string)($_GET['q'] ?? '')) . '" placeholder="' . e($placeholder) . '">';
    foreach ($filters as $name => $options) {
        echo '<select name="' . e($name) . '"><option value="">Tất cả</option>';
        $selected = (string)($_GET[$name] ?? '');
        foreach ($options as $value => $label) {
            echo '<option value="' . e((string)$value) . '"' . ($selected === (string)$value ? ' selected' : '') . '>' . e($label) . '</option>';
        }
        echo '</select>';
    }
    echo '<button class="btn btn-outline" type="submit">Lọc</button>';
    echo '<a class="btn btn-outline" href="/admin/' . e($tab) . '/index.php">Đặt lại</a>';
    echo '</form>';
}

$pageTitle='Quản trị — Nông Sản Xanh';
$activeNav='admin';
require __DIR__ . '/../includes/header.php';

$moduleFile=__DIR__ . '/pages/' . preg_replace('/[^a-z]/','',$tab) . '.php';
if (!is_file($moduleFile)) $moduleFile=__DIR__.'/pages/overview.php';
?>
<div class="container section admin-shell">
    <div class="page-head">
        <div><h1>Quản trị hệ thống</h1><p class="muted">Nông Sản Xanh — Oracle FREEPDB1</p></div>
        <a href="../index.php" class="btn btn-outline">Xem cửa hàng</a>
    </div>
    <div class="admin-layout">
        <aside class="admin-sidebar card">
            <h3>Điều hướng</h3>
            <nav class="admin-nav">
                <a class="<?= $tab==='overview'?'active':'' ?>" href="/admin/overview/index.php"><span>Tổng quan</span></a>
                <a class="<?= $tab==='orders'?'active':'' ?>" href="/admin/orders/index.php"><span>Đơn hàng</span><b><?= $stats['orders'] ?></b></a>
                <a class="<?= $tab==='products'?'active':'' ?>" href="/admin/products/index.php"><span>Sản phẩm</span></a>
                <a class="<?= $tab==='batches'?'active':'' ?>" href="/admin/batches/index.php"><span>Lô thu hoạch</span></a>
                <?php if ($role==='QUAN_TRI'): ?>
                    <a class="<?= $tab==='users'?'active':'' ?>" href="/admin/users/index.php"><span>Tài khoản</span></a>
                    <a class="<?= $tab==='partners'?'active':'' ?>" href="/admin/partners/index.php"><span>HTX & đối tác</span></a>
                    <a class="<?= $tab==='categories'?'active':'' ?>" href="/admin/categories/index.php"><span>Danh mục</span></a>
                <?php endif; ?>
                <a class="<?= $tab==='reports'?'active':'' ?>" href="/admin/reports/index.php"><span>Báo cáo thống kê</span></a>
            </nav>
        </aside>
        <main class="admin-content">
            <?php require $moduleFile; ?>
        </main>
    </div>
</div>
<script>
document.querySelectorAll('[data-modal-open]').forEach(function(button){
  button.addEventListener('click',function(){
    var modal=document.getElementById(button.dataset.modalOpen);
    if(!modal)return;
    modal.classList.add('open');modal.setAttribute('aria-hidden','false');document.body.style.overflow='hidden';
    var field=modal.querySelector('input:not([type="hidden"]),select,textarea');if(field)setTimeout(function(){field.focus();},50);
  });
});
document.querySelectorAll('[data-modal-close]').forEach(function(button){
  button.addEventListener('click',function(){var modal=button.closest('.cms-modal');if(modal){modal.classList.remove('open');modal.setAttribute('aria-hidden','true');document.body.style.overflow='';}});
});
document.querySelectorAll('.cms-modal').forEach(function(modal){
  modal.addEventListener('click',function(event){if(event.target===modal){modal.classList.remove('open');modal.setAttribute('aria-hidden','true');document.body.style.overflow='';}});
});
document.addEventListener('keydown',function(event){if(event.key==='Escape'){var modal=document.querySelector('.cms-modal.open');if(modal){modal.classList.remove('open');modal.setAttribute('aria-hidden','true');document.body.style.overflow='';}}});
</script>
<script>
document.querySelectorAll('[data-modal-open]').forEach(function(button){
  button.addEventListener('click',function(){
    var modal=document.getElementById(button.dataset.modalOpen);
    if(!modal)return;
    modal.classList.add('open');
    modal.setAttribute('aria-hidden','false');
    document.body.style.overflow='hidden';
  });
});
document.querySelectorAll('[data-modal-close]').forEach(function(button){
  button.addEventListener('click',function(){
    var modal=button.closest('.cms-modal');
    if(modal){modal.classList.remove('open');modal.setAttribute('aria-hidden','true');document.body.style.overflow='';}
  });
});
document.querySelectorAll('.cms-modal').forEach(function(modal){
  modal.addEventListener('click',function(event){
    if(event.target===modal){modal.classList.remove('open');modal.setAttribute('aria-hidden','true');document.body.style.overflow='';}
  });
});
document.addEventListener('keydown',function(event){
  if(event.key==='Escape'){
    var modal=document.querySelector('.cms-modal.open');
    if(modal){modal.classList.remove('open');modal.setAttribute('aria-hidden','true');document.body.style.overflow='';}
  }
});
</script>
<?php require __DIR__.'/../includes/footer.php'; ?>
