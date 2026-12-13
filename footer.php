</main>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-col footer-brand-col">
            <a class="brand-logo" href="index.php">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                </span>
                <span class="brand-text">NOVA <span>GEAR</span></span>
            </a>
            <p>وجهتك الحديثة لمعدات الألعاب، تجميعات الكمبيوتر، أجهزة PlayStation، وتجهيزات البث الاحترافي — بجودة أصلية وتوصيل سريع والدفع عند الاستلام.</p>
        </div>

        <div class="footer-col">
            <h4>روابط سريعة</h4>
            <ul>
                <li><a href="index.php">الرئيسية</a></li>
                <li><a href="shop.php">كل المنتجات</a></li>
                <li><a href="shop.php?deals=1">العروض والخصومات</a></li>
                <li><a href="cart.php">سلة المشتريات</a></li>
                <li><a href="contact.php">اتصل بنا</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>أقسام المتجر</h4>
            <ul>
                <li><a href="shop.php?cat=1">سماعات الألعاب</a></li>
                <li><a href="shop.php?cat=2">كيبوردات ميكانيكية</a></li>
                <li><a href="shop.php?cat=3">قطع الكمبيوتر</a></li>
                <li><a href="shop.php?cat=4">بلايستيشن 5</a></li>
                <li><a href="shop.php?cat=5">ألعاب PS5 وPS4</a></li>
                <li><a href="shop.php?cat=6">تجهيزات الست أب والبث</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>خدمة العملاء</h4>
            <ul class="footer-info-list">
                <li>الدفع عند الاستلام (COD) في جميع المحافظات</li>
                <li>فحص المنتج عند الاستلام وضمان استبدال</li>
                <li>ساعات العمل: يوميًا 10 ص – 11 م</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <small>© 2026 NOVA GEAR · مشروع جامعي لمتجر إلكتروني متكامل (PHP &amp; MySQL)</small>
    </div>
</footer>

<!-- Slide-Over Shopping Cart Drawer -->
<div class="cart-backdrop" id="cartBackdrop" hidden></div>
<aside class="cart-drawer" id="cartDrawer" aria-hidden="true" aria-label="سلة المشتريات">
    <div class="cart-drawer-head">
        <h3>سلة المشتريات <span id="drawerCountLabel">(0)</span></h3>
        <button type="button" class="drawer-close" id="closeCartBtn" aria-label="إغلاق">✕</button>
    </div>
    <div class="cart-drawer-items" id="cartDrawerItems"></div>
    <div class="cart-drawer-foot">
        <div class="cart-subtotal-row">
            <span>الإجمالي المتوقع</span>
            <strong id="cartDrawerSubtotal">0 ج.م</strong>
        </div>
        <a href="cart.php" class="btn btn-primary btn-block" id="drawerCheckoutLink">إتمام الطلب (الدفع عند الاستلام) <span>←</span></a>
    </div>
</aside>

<!-- Toast Notification -->
<div class="toast-host" id="toastHost" aria-live="polite"></div>

<script src="app.js" defer></script>
</body>
</html>
