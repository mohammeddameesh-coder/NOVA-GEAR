<?php
require_once 'db.php';
require_once 'functions.php';

$pageTitle = 'الرئيسية';

// Dynamic store statistics
$statsRow = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT
        (SELECT COUNT(*) FROM products) AS total_products,
        (SELECT COUNT(*) FROM categories) AS total_categories,
        (SELECT COUNT(*) FROM products WHERE old_price IS NOT NULL AND old_price > price) AS total_deals"
));
$totalProducts = (int)($statsRow['total_products'] ?? 40);
$totalCategories = (int)($statsRow['total_categories'] ?? 6);
$totalDeals = (int)($statsRow['total_deals'] ?? 0);

// Categories with live product counts
$categories = mysqli_query(
    $conn,
    "SELECT c.id, c.name, c.subtitle, c.image, COUNT(p.id) AS product_count
     FROM categories c
     LEFT JOIN products p ON p.category_id = c.id
     GROUP BY c.id, c.name, c.subtitle, c.image
     ORDER BY c.id"
);

// Curated featured products (8 flagship picks across all categories)
$featured = mysqli_query(
    $conn,
    "SELECT * FROM products WHERE is_featured = 1 ORDER BY id LIMIT 8"
);

// Hot Deals section
$deals = mysqli_query(
    $conn,
    "SELECT * FROM products WHERE old_price IS NOT NULL AND old_price > price ORDER BY (old_price - price) / old_price DESC LIMIT 4"
);

require 'header.php';
?>

<section class="hero-section">
    <div class="hero-copy">
        <div class="hero-pill">
            <span class="pill-dot"></span>
            NOVA GEAR · 2026 PRO COLLECTION
        </div>
        <h1>ارتقِ بـ <span>الست أب</span> الخاص بك<br>لمستوى المحترفين.</h1>
        <p class="hero-desc">
            اكتشف أحدث سماعات الألعاب، الكيبوردات الميكانيكية، قطع الكمبيوتر، أجهزة PlayStation 5، وتجهيزات البث المباشر — تشكيلة منتقاة بعناية والدفع عند الاستلام.
        </p>
        <div class="hero-actions">
            <a class="btn btn-primary btn-lg" href="shop.php">تصفح المتجر <span>←</span></a>
            <a class="btn btn-glass btn-lg" href="shop.php?deals=1">عروض وخصومات (<?php echo $totalDeals; ?>)</a>
        </div>
        <div class="hero-stats">
            <div class="stat-item">
                <strong>+<?php echo $totalProducts; ?></strong>
                <small>منتج أصلي ومتنوع</small>
            </div>
            <div class="stat-item">
                <strong>0<?php echo $totalCategories; ?></strong>
                <small>أقسام متخصصة</small>
            </div>
            <div class="stat-item">
                <strong>COD</strong>
                <small>الدفع عند الاستلام</small>
            </div>
        </div>
    </div>

    <div class="hero-visual">
        <div class="hero-stage">
            <div class="hero-glow-ring" aria-hidden="true"></div>
            <a href="product.php?id=8" class="hero-product-link" aria-label="سماعة NOVA Studio Pro Wireless">
                <img src="images/hero-nova-headset.jpg" alt="سماعة NOVA Studio Pro Wireless">
            </a>
            <div class="floating-chip chip-top">
                <span class="chip-icon">⚡</span>
                <div>
                    <strong>إصدار 2026 الحصري</strong>
                    <small>NOVA Studio Pro Wireless</small>
                </div>
            </div>
            <a href="product.php?id=8" class="floating-chip chip-bottom">
                <div>
                    <small>السعر الخاص</small>
                    <strong>5,200 ج.م</strong>
                </div>
                <span class="chip-arrow">←</span>
            </a>
        </div>
    </div>
</section>

<section class="trust-strip" aria-label="مميزات المتجر">
    <div class="trust-card">
        <span class="trust-icon">🚚</span>
        <div>
            <h3>توصيل لجميع المحافظات</h3>
            <p>شحن سريع وآمن حتى باب منزلك</p>
        </div>
    </div>
    <div class="trust-card">
        <span class="trust-icon">💵</span>
        <div>
            <h3>الدفع عند الاستلام</h3>
            <p>اطلب بكل أمان وادفع وقت الاستلام</p>
        </div>
    </div>
    <div class="trust-card">
        <span class="trust-icon">🛡️</span>
        <div>
            <h3>منتجات أصلية 100%</h3>
            <p>ضمان استبدال وفحص قبل الدفع</p>
        </div>
    </div>
    <div class="trust-card">
        <span class="trust-icon">🎧</span>
        <div>
            <h3>تجهيزات متكاملة</h3>
            <p>من الـ PC للـ PS5 ومعدات البث</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">EXPLORE COLLECTIONS</p>
            <h2>تصفح حسب القسم</h2>
        </div>
        <a class="text-link" href="shop.php">عرض كل المنتجات ←</a>
    </div>
    <div class="category-grid">
        <?php
        $categoryFallbacks = [1 => 'headphones.svg', 2 => 'keyboards.svg', 3 => 'pcparts.svg', 4 => 'playstation.svg', 5 => 'games.svg', 6 => 'setup.svg'];
        $lightCategoryImages = ['product-19-playstation-5-slim-disc.jpg'];
        while ($category = mysqli_fetch_assoc($categories)) {
            $catId = (int)$category['id'];
            $fallback = $categoryFallbacks[$catId] ?? 'headphones.svg';
            $catMediaClass = in_array(basename($category['image']), $lightCategoryImages, true) ? 'media-light' : 'media-dark';
            ?>
            <a class="category-card" href="shop.php?cat=<?php echo $catId; ?>">
                <div class="category-media <?php echo $catMediaClass; ?>">
                    <?php echo image_path($category['image'], $fallback, $category['name']); ?>
                    <span class="category-count-pill"><?php echo (int)$category['product_count']; ?> منتج</span>
                </div>
                <div class="category-info">
                    <h3><?php echo e($category['name']); ?></h3>
                    <p><?php echo e($category['subtitle']); ?></p>
                    <span class="category-go">استكشف القسم ←</span>
                </div>
            </a>
        <?php } ?>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">FLAGSHIP PICKS</p>
            <h2>اختيارات مميزة من المتجر</h2>
        </div>
        <a class="text-link" href="shop.php">تصفح الكل ←</a>
    </div>
    <div class="product-grid">
        <?php while ($product = mysqli_fetch_assoc($featured)) {
            product_card($product);
        } ?>
    </div>
</section>

<?php if ($deals && mysqli_num_rows($deals) > 0) { ?>
<section class="section deals-section">
    <div class="section-heading">
        <div>
            <p class="eyebrow eyebrow-cyan">LIMITED TIME DEALS</p>
            <h2>عروض وخصومات حصرية</h2>
        </div>
        <a class="text-link" href="shop.php?deals=1">كل العروض ←</a>
    </div>
    <div class="product-grid">
        <?php while ($deal = mysqli_fetch_assoc($deals)) {
            product_card($deal);
        } ?>
    </div>
</section>
<?php } ?>

<section class="promo-banner">
    <div class="promo-copy">
        <p class="eyebrow eyebrow-cyan">BUILD YOUR DREAM SETUP</p>
        <h2>جاهز تطوّر جهازك وتجربة اللعب؟</h2>
        <p>أضف أكثر من منتج إلى سلة المشتريات واطلبهم جميعًا بخطوة واحدة مع الدفع عند الاستلام.</p>
    </div>
    <div class="promo-actions">
        <a class="btn btn-primary btn-lg" href="shop.php">ابدأ التسوق الآن ←</a>
        <a class="btn btn-glass btn-lg" href="contact.php">استشارة وتواصل</a>
    </div>
</section>

<section class="section recently-viewed-section" id="recentlyViewedSection" hidden aria-label="شاهدت مؤخرًا">
    <div class="section-heading">
        <div>
            <p class="eyebrow eyebrow-cyan">RECENTLY VIEWED</p>
            <h2>شاهدت مؤخرًا</h2>
        </div>
        <a class="text-link" href="shop.php">تصفح المتجر ←</a>
    </div>
    <div class="recent-grid" id="recentlyViewedGrid"></div>
</section>

<?php require 'footer.php'; ?>
