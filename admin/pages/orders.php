<?php
$rows = $pdo->query(
"SELECT dh.*, nd.EMAIL, tt.PHUONG_THUC, tt.TRANG_THAI TT_TRANG_THAI,
        vc.DON_VI_VAN_CHUYEN, vc.MA_VAN_DON, vc.TRANG_THAI VC_TRANG_THAI
 FROM DON_HANG dh JOIN NGUOI_DUNG nd ON nd.ID=dh.NGUOI_DUNG_ID
 LEFT JOIN THANH_TOAN tt ON tt.DON_HANG_ID=dh.ID
 LEFT JOIN VAN_CHUYEN vc ON vc.DON_HANG_ID=dh.ID
 ORDER BY dh.NGAY_DAT DESC,dh.ID DESC")->fetchAll();
$itemsByOrder=[];
if($rows){
    $orderIds=array_map(static fn($row)=>(int)$row['ID'],$rows);
    $params=[];$holders=[];
    foreach($orderIds as$i=>$orderId){$key=':o'.$i;$holders[]=$key;$params[$key]=$orderId;}
    $detailStmt=$pdo->prepare('SELECT DON_HANG_ID,TEN_SAN_PHAM,DON_VI,DON_GIA,SO_LUONG,THANH_TIEN FROM CHI_TIET_DON_HANG WHERE DON_HANG_ID IN ('.implode(',',$holders).') ORDER BY ID');
    $detailStmt->execute($params);
    foreach($detailStmt->fetchAll() as$item){$itemsByOrder[(int)$item['DON_HANG_ID']][]=$item;}
}
$q=mb_strtolower(trim((string)($_GET['q']??'')),'UTF-8');
$filter=(string)($_GET['filter']??'');
$payment=(string)($_GET['payment']??'');
$shipping=(string)($_GET['shipping']??'');
$rows=array_values(array_filter($rows,function($o)use($q,$filter,$payment,$shipping){
    $hay=mb_strtolower((string)$o['ID'].' '.$o['TEN_NGUOI_NHAN'].' '.$o['SO_DIEN_THOAI_NHAN'].' '.$o['EMAIL'],'UTF-8');
    return ($q===''||str_contains($hay,$q))
        && ($filter===''||$o['TRANG_THAI']===$filter)
        && ($payment===''||($o['TT_TRANG_THAI']??'')==$payment)
        && ($shipping===''||($o['VC_TRANG_THAI']??'')==$shipping);
}));
$paging=admin_paginate($rows);
?>
<div class="card cms-card">
    <div class="cms-toolbar"><div><h2>Quản lý đơn hàng</h2><p class="muted"><?= $paging['total'] ?> kết quả</p></div></div>
    <?php admin_search_toolbar('orders','Tìm mã, khách hàng, email hoặc SĐT',[
        'filter'=>['CHO_XAC_NHAN'=>'Chờ xác nhận','DA_XAC_NHAN'=>'Đã xác nhận','DANG_GIAO'=>'Đang giao','DA_GIAO'=>'Đã giao','DA_HUY'=>'Đã hủy'],
        'payment'=>['CHO_THANH_TOAN'=>'Chờ thanh toán','DA_THANH_TOAN'=>'Đã thanh toán','THAT_BAI'=>'Thất bại'],
        'shipping'=>['CHO_LAY_HANG'=>'Chờ lấy hàng','DANG_GIAO'=>'Đang giao','DA_GIAO'=>'Đã giao','THAT_BAI'=>'Thất bại'],
    ]); ?>
    <div class="table-responsive"><table class="table cms-table">
        <thead><tr><th>Mã</th><th>Khách hàng</th><th>Tổng tiền</th><th>Trạng thái</th><th class="text-right">Thao tác</th></tr></thead>
        <tbody>
        <?php foreach($paging['items'] as $o): ?>
            <tr>
                <td><strong>#<?= (int)$o['ID'] ?></strong><div class="muted small"><?= format_oracle_date($o['NGAY_DAT'],'d/m/Y H:i') ?></div></td>
                <td><strong><?= e($o['TEN_NGUOI_NHAN']) ?></strong><div class="muted small"><?= e($o['EMAIL']) ?></div></td>
                <td><strong><?= format_vnd($o['TONG_TIEN']) ?></strong><div class="muted small"><?= e(payment_method_label((string)$o['PHUONG_THUC'])) ?></div></td>
                <td>
                    <?php $orderMeta = order_status_meta((string)$o['TRANG_THAI']); ?>
                    <?php $paymentMeta = payment_status_meta((string)($o['TT_TRANG_THAI'] ?? '')); ?>
                    <span class="badge <?= e($orderMeta['class']) ?>"><?= e($orderMeta['label']) ?></span>
                    <div class="muted small">Thanh toán: <?= e($paymentMeta['label']) ?></div>
                </td>
                <td class="text-right"><button type="button" class="btn btn-sm btn-outline" data-modal-open="view-order-<?= (int)$o['ID'] ?>">Xem</button>
                    <?php if (!$isEmployee): ?><button type="button" class="btn btn-sm btn-primary" data-modal-open="edit-order-<?= (int)$o['ID'] ?>">Cập nhật</button><?php endif; ?>
                </td>
            </tr>
        <?php endforeach;?>
        <?php if(!$paging['items']):?><tr><td colspan="5" class="muted">Không có dữ liệu phù hợp.</td></tr><?php endif;?>
        </tbody>
    </table></div>
    <?php admin_pagination_links('orders',$paging['page'],$paging['pages']); ?>
</div>
<?php foreach($paging['items'] as $o): ?>
<div class="cms-modal" id="view-order-<?= (int)$o['ID'] ?>" aria-hidden="true">
 <div class="cms-modal-dialog"><div class="cms-modal-header"><div><span class="cms-modal-kicker">Đơn hàng #<?= (int)$o['ID'] ?></span><h2>Thông tin đơn hàng</h2></div><button type="button" class="cms-modal-close" data-modal-close>&times;</button></div>
  <div class="cms-modal-body">
   <div class="order-info-grid">
    <div><strong>Người nhận:</strong> <?= e($o['TEN_NGUOI_NHAN']) ?><br><strong>Số điện thoại:</strong> <?= e($o['SO_DIEN_THOAI_NHAN']) ?><br><strong>Email:</strong> <?= e($o['EMAIL']) ?><br><strong>Địa chỉ:</strong> <?= e($o['DIA_CHI_GIAO']) ?></div>
    <div><strong>Ngày đặt:</strong> <?= format_oracle_date($o['NGAY_DAT'],'d/m/Y H:i') ?><br><strong>Đơn hàng:</strong> <?= e(order_status_meta((string)$o['TRANG_THAI'])['label']) ?><br><strong>Thanh toán:</strong> <?= e(payment_status_meta((string)($o['TT_TRANG_THAI']??''))['label']) ?><br><strong>Vận chuyển:</strong> <?= e(shipping_status_meta((string)($o['VC_TRANG_THAI']??''))['label']) ?><?php if(!empty($o['MA_VAN_DON'])): ?> · <?= e($o['MA_VAN_DON']) ?><?php endif; ?></div>
   </div>
   <div class="table-responsive"><table class="table table-compact"><thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th></tr></thead><tbody>
   <?php foreach($itemsByOrder[(int)$o['ID']]??[] as$item): ?><tr><td><?= e($item['TEN_SAN_PHAM']) ?></td><td><?= format_vnd($item['DON_GIA']) ?> / <?= e($item['DON_VI']) ?></td><td><?= format_qty($item['SO_LUONG']) ?></td><td><?= format_vnd($item['THANH_TIEN']) ?></td></tr><?php endforeach; ?>
   <?php if(empty($itemsByOrder[(int)$o['ID']])): ?><tr><td colspan="4" class="muted">Không có sản phẩm trong đơn.</td></tr><?php endif; ?>
   </tbody></table></div>
   <div class="cms-modal-footer"><strong>Tổng tiền: <?= format_vnd($o['TONG_TIEN']) ?></strong><button type="button" class="btn btn-outline" data-modal-close>Đóng</button></div>
  </div>
 </div>
</div>
<?php if (!$isEmployee): ?>
<div class="cms-modal" id="edit-order-<?= (int)$o['ID'] ?>" aria-hidden="true">
 <div class="cms-modal-dialog"><div class="cms-modal-header"><div><span class="cms-modal-kicker">Đơn hàng #<?= (int)$o['ID'] ?></span><h2>Cập nhật trạng thái</h2></div><button type="button" class="cms-modal-close" data-modal-close>&times;</button></div>
 <form method="post" class="cms-modal-body"><?= csrf_field()?><input type="hidden" name="action" value="update_order"><input type="hidden" name="order_id" value="<?= (int)$o['ID'] ?>">
  <div class="form-grid-2">
   <div class="form-group"><label>Trạng thái đơn</label><select name="order_status"><?php foreach(['CHO_XAC_NHAN'=>'Chờ xác nhận','DA_XAC_NHAN'=>'Đã xác nhận','DANG_GIAO'=>'Đang giao','DA_GIAO'=>'Đã giao','DA_HUY'=>'Đã hủy'] as $v=>$l):?><option value="<?= $v?>" <?= $o['TRANG_THAI']===$v?'selected':''?>><?= $l?></option><?php endforeach;?></select></div>
   <div class="form-group"><label>Thanh toán</label><select name="payment_status"><?php foreach(['CHO_THANH_TOAN'=>'Chờ thanh toán','DA_THANH_TOAN'=>'Đã thanh toán','THAT_BAI'=>'Thất bại'] as $v=>$l):?><option value="<?= $v?>" <?= ($o['TT_TRANG_THAI']??'')==$v?'selected':''?>><?= $l?></option><?php endforeach;?></select></div>
   <div class="form-group"><label>Vận chuyển</label><select name="shipping_status"><?php foreach(['CHO_LAY_HANG'=>'Chờ lấy hàng','DANG_GIAO'=>'Đang giao','DA_GIAO'=>'Đã giao','THAT_BAI'=>'Thất bại'] as $v=>$l):?><option value="<?= $v?>" <?= ($o['VC_TRANG_THAI']??'')==$v?'selected':''?>><?= $l?></option><?php endforeach;?></select></div>
   <div class="form-group"><label>Đơn vị vận chuyển</label><input type="text" name="carrier" value="<?= e($o['DON_VI_VAN_CHUYEN']) ?>"></div>
   <div class="form-group form-full"><label>Mã vận đơn</label><input type="text" name="waybill" value="<?= e($o['MA_VAN_DON']) ?>"></div>
  </div>
  <div class="cms-modal-footer"><button type="button" class="btn btn-outline" data-modal-close>Hủy</button><button type="submit" class="btn btn-primary">Cập nhật</button></div>
 </form>
 </div>
</div>
<?php endif; ?>
<?php endforeach;?>
