</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <div class="brand footer-brand">
                <span class="brand-logo"><i class="fa-solid fa-seedling"></i></span>
                <strong>Nông Sản Xanh</strong>
            </div>
            <p class="footer-desc">
                Sàn thương mại nông sản sạch trực tiếp từ các hợp tác xã Đà Lạt, Tây Nguyên và Đồng bằng sông Cửu Long.
                Quản lý tồn kho chính xác &amp; chứng nhận VietGAP/GlobalGAP.
            </p>
        </div>
        <div>
            <h4>Liên kết nhanh</h4>
            <ul>
                <li><a href="<?= e(app_url('/index.php')) ?>">Danh mục nông sản</a></li>
                <li><a href="<?= e(app_url('/cart/index.php')) ?>">Giỏ hàng của bạn</a></li>
                <li><a href="<?= e(app_url('/orders/index.php')) ?>">Tra cứu đơn hàng</a></li>
                <li><a href="<?= e(app_url('/admin/index.php')) ?>">Khu vực quản trị</a></li>
            </ul>
        </div>
        <div>
            <h4>Kết nối Oracle Database</h4>
            <p class="footer-meta">
                Service: <code>FREEPDB1</code><br>
                Schema: <code>RAUCU</code><br>
                Hotline: một chín không không, một không không có (07:00 – 21:00)
            </p>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            © <?= date('Y') ?> Nông Sản Xanh — Hệ thống bán nông sản trực tuyến PHP &amp; Oracle.
        </div>
    </div>
</footer>

<div id="toast-container" class="toast-container"></div>
</body>
</html>
