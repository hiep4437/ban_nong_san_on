<?php
$rows=$pdo->query("SELECT sp.*,dm.TEN TEN_DANH_MUC,ncc.TEN TEN_NCC,
(SELECT NVL(SUM(SO_LUONG_CON),0) FROM LO_HANG lh WHERE lh.SAN_PHAM_ID=sp.ID) TON_KHO
FROM SAN_PHAM sp JOIN DANH_MUC dm ON dm.ID=sp.DANH_MUC_ID JOIN NHA_CUNG_CAP ncc ON ncc.ID=sp.NHA_CUNG_CAP_ID
ORDER BY sp.ID DESC")->fetchAll();
$q=mb_strtolower(trim((string)($_GET['q']??'')),'UTF-8');
$status=(string)($_GET['status']??'');
$category=(string)($_GET['category']??'');
$rows=array_values(array_filter($rows,function($r)use($q,$status,$category){
$hay=mb_strtolower($r['TEN'].' '.$r['TEN_DANH_MUC'].' '.$r['TEN_NCC'],'UTF-8');
return ($q===''||str_contains($hay,$q))&&($status===''||$r['TRANG_THAI']===$status)&&($category===''||(string)$r['DANH_MUC_ID']===$category);
}));
$paging=admin_paginate($rows);
$categories=$pdo->query('SELECT ID,TEN FROM DANH_MUC ORDER BY TEN')->fetchAll();
$suppliers=$pdo->query("SELECT ID,TEN FROM NHA_CUNG_CAP WHERE TRANG_THAI='HOAT_DONG' ORDER BY TEN")->fetchAll();
?>
<div class="card cms-card">
 <div class="cms-toolbar"><div><h2>Sản phẩm</h2><p class="muted"><?= $paging['total'] ?> kết quả</p></div><button type="button" class="btn btn-primary" data-modal-open="add-product-modal">+ Thêm sản phẩm</button></div>
 <?php
$categoryOptions=[];foreach($categories as$c)$categoryOptions[(string)$c['ID']]=$c['TEN'];
admin_search_toolbar('products','Tìm tên, danh mục hoặc nhà cung cấp',['status'=>['DANG_BAN'=>'Đang bán','NGUNG_BAN'=>'Ngừng bán'],'category'=>$categoryOptions]);
?>
 <div class="table-responsive"><table class="table cms-table"><thead><tr><th>Sản phẩm</th><th>Tồn kho</th><th>Giá</th><th>Trạng thái</th><th class="text-right">Thao tác</th></tr></thead><tbody>
 <?php foreach($paging['items'] as$p):?><tr>
 <td><strong><?= e($p['TEN'])?></strong><div class="muted small"><?= e($p['TEN_DANH_MUC'])?> • <?= e($p['TEN_NCC'])?></div></td>
 <td><?= format_qty($p['TON_KHO'])?> <?= e($p['DON_VI'])?></td><td><strong><?= format_vnd($p['GIA_BAN'])?></strong></td>
 <td><span class="badge <?= $p['TRANG_THAI']==='DANG_BAN'?'badge-success':'badge-secondary'?>"><?= e(db_value_label((string)$p['TRANG_THAI']))?></span></td>
 <td class="text-right"><button type="button" class="btn btn-sm btn-outline" data-modal-open="edit-product-<?= (int)$p['ID']?>">Sửa</button><form method="post" class="inline-delete-form" onsubmit="return confirm('Xóa sản phẩm này?')"><?= csrf_field()?><input type="hidden" name="action" value="delete_product"><input type="hidden" name="product_id" value="<?= (int)$p['ID']?>"><button class="btn btn-sm btn-danger">Xóa</button></form></td>
 </tr><?php endforeach;?>
 <?php if(!$paging['items']):?><tr><td colspan="5" class="muted">Không có dữ liệu phù hợp.</td></tr><?php endif;?>
 </tbody></table></div><?php admin_pagination_links('products',$paging['page'],$paging['pages']);?>
</div>
<div class="cms-modal" id="add-product-modal" aria-hidden="true"><div class="cms-modal-dialog cms-modal-wide"><div class="cms-modal-header"><div><span class="cms-modal-kicker">Sản phẩm</span><h2>Thêm sản phẩm</h2></div><button type="button" class="cms-modal-close" data-modal-close>&times;</button></div>
<form method="post" enctype="multipart/form-data" class="cms-modal-body"><?= csrf_field()?><input type="hidden" name="action" value="add_product"><div class="form-grid-2">
<div class="form-group"><label>Tên sản phẩm</label><input name="ten" required></div><div class="form-group"><label>Danh mục</label><select name="danh_muc_id" required><?php foreach($categories as$c):?><option value="<?= (int)$c['ID']?>"><?= e($c['TEN'])?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Nhà cung cấp</label><select name="nha_cung_cap_id" required><?php foreach($suppliers as$s):?><option value="<?= (int)$s['ID']?>"><?= e($s['TEN'])?></option><?php endforeach;?></select></div><div class="form-group"><label>Đơn vị</label><input name="don_vi" value="kg" required></div>
<div class="form-group"><label>Giá bán</label><input type="number" name="gia_ban" min="1000" step="500" required></div><div class="form-group"><label>URL ảnh</label><input type="url" name="anh_url"></div>
<div class="form-group form-full"><label for="product-upload-add">Tải ảnh</label><div class="file-upload-control"><input id="product-upload-add" class="file-upload-input" type="file" name="anh_upload" accept="image/jpeg,image/png,image/webp,image/gif" onchange="document.getElementById('product-upload-name-add').textContent=this.files.length?this.files[0].name:'Chưa chọn ảnh'"><label for="product-upload-add" class="btn btn-outline file-upload-button"><i class="fa-solid fa-upload"></i> Chọn ảnh</label><span id="product-upload-name-add" class="file-upload-name" aria-live="polite">Chưa chọn ảnh</span></div></div></div><div class="form-group"><label>Mô tả</label><textarea name="mo_ta" rows="3"></textarea></div>
<div class="cms-modal-footer"><button type="button" class="btn btn-outline" data-modal-close>Hủy</button><button class="btn btn-primary">Thêm sản phẩm</button></div></form></div></div>
<?php foreach($paging['items'] as$p):?>
<div class="cms-modal" id="edit-product-<?= (int)$p['ID']?>" aria-hidden="true"><div class="cms-modal-dialog cms-modal-wide"><div class="cms-modal-header"><div><span class="cms-modal-kicker">Sản phẩm #<?= (int)$p['ID']?></span><h2>Sửa sản phẩm</h2></div><button type="button" class="cms-modal-close" data-modal-close>&times;</button></div>
<form method="post" enctype="multipart/form-data" class="cms-modal-body"><?= csrf_field()?><input type="hidden" name="action" value="update_product"><input type="hidden" name="product_id" value="<?= (int)$p['ID']?>">
<div class="form-grid-2">
<div class="form-group"><label>Tên</label><input name="ten" value="<?= e($p['TEN'])?>" required></div>
<div class="form-group"><label>Danh mục</label><select name="danh_muc_id"><?php foreach($categories as$c):?><option value="<?= (int)$c['ID']?>" <?= (int)$p['DANH_MUC_ID']===(int)$c['ID']?'selected':''?>><?= e($c['TEN'])?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Nhà cung cấp</label><select name="nha_cung_cap_id"><?php foreach($suppliers as$s):?><option value="<?= (int)$s['ID']?>" <?= (int)$p['NHA_CUNG_CAP_ID']===(int)$s['ID']?'selected':''?>><?= e($s['TEN'])?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Đơn vị</label><input name="don_vi" value="<?= e($p['DON_VI'])?>" required></div>
<div class="form-group"><label>Giá bán</label><input type="number" name="gia_ban" value="<?= (int)$p['GIA_BAN']?>" required></div>
<div class="form-group"><label>Trạng thái</label><select name="trang_thai"><option value="DANG_BAN" <?= $p['TRANG_THAI']==='DANG_BAN'?'selected':''?>>Đang bán</option><option value="NGUNG_BAN" <?= $p['TRANG_THAI']==='NGUNG_BAN'?'selected':''?>>Ngừng bán</option></select></div>
<div class="form-group"><label>URL ảnh mới</label><input type="url" name="anh_url"></div>
<div class="form-group"><label for="product-upload-<?= (int)$p['ID'] ?>">Tải ảnh mới</label><div class="file-upload-control"><input id="product-upload-<?= (int)$p['ID'] ?>" class="file-upload-input" type="file" name="anh_upload" accept="image/jpeg,image/png,image/webp,image/gif" onchange="document.getElementById('product-upload-name-<?= (int)$p['ID'] ?>').textContent=this.files.length?this.files[0].name:'Chưa chọn ảnh'"><label for="product-upload-<?= (int)$p['ID'] ?>" class="btn btn-outline file-upload-button"><i class="fa-solid fa-upload"></i> Chọn ảnh</label><span id="product-upload-name-<?= (int)$p['ID'] ?>" class="file-upload-name" aria-live="polite">Chưa chọn ảnh</span></div></div>
</div>
<div class="form-group"><label>Mô tả</label><textarea name="mo_ta" rows="3"><?= e($p['MO_TA'])?></textarea></div>
<div class="cms-modal-footer"><button type="button" class="btn btn-outline" data-modal-close>Hủy</button><button class="btn btn-primary">Lưu</button></div></form></div></div>
<?php endforeach;?>
