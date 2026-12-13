<?php
require_once 'db.php';
require_once 'functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare(
    $conn,
    "SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.id = ?"
);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$pageTitle = $product ? $product['name'] : 'المنتج غير موجود';
$statusMsg = '';
$statusType = '';
$createdOrderId = 0;

if ($product && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer = trim($_POST['customer'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

    if ($customer === '' || $phone === '' || $address === '' || $quantity < 1 || $quantity > 99) {
        $statusType = 'error';
        $statusMsg = 'من فضلك راجع جميع الحقول وأدخل كمية صحيحة بين 1 و99.';
    } else {
        $unitPrice = (float)$product['price'];
        $totalPrice = $unitPrice * $quantity;

        mysqli_begin_transaction($conn);
        try {
            // 1. Atomic stock check and deduction
            $stockStmt = mysqli_prepare(
                $conn,
                "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?"
            );
            if (!$stockStmt) {
                throw new RuntimeException('Stock statement preparation failed');
            }
            mysqli_stmt_bind_param($stockStmt, 'iii', $quantity, $id, $quantity);
            if (!mysqli_stmt_execute($stockStmt)) {
                throw new RuntimeException('Stock update failed');
            }
            if (mysqli_affected_rows($conn) === 0) {
                throw new DomainException(
                    'عذرًا، الكمية المطلوبة غير متوفرة في المخزون حاليًا (المتاح: ' . (int)$product['stock'] . ' قطعة).'
                );
            }

            // 2. Insert ONE normalized order header into orders
            $orderStmt = mysqli_prepare(
                $conn,
                "INSERT INTO orders (customer, phone, address, total_price) VALUES (?, ?, ?, ?)"
            );
            if (!$orderStmt) {
                throw new RuntimeException('Order statement preparation failed');
            }
            mysqli_stmt_bind_param($orderStmt, 'sssd', $customer, $phone, $address, $totalPrice);
            if (!mysqli_stmt_execute($orderStmt)) {
                throw new RuntimeException('Order insert failed');
            }
            $createdOrderId = (int)mysqli_insert_id($conn);

            // 3. Insert the ordered item into order_items
            $itemStmt = mysqli_prepare(
                $conn,
                "INSERT INTO order_items (order_id, product_id, quantity, unit_price, line_total) VALUES (?, ?, ?, ?, ?)"
            );
            if (!$itemStmt) {
                throw new RuntimeException('Order item statement preparation failed');
            }
            mysqli_stmt_bind_param($itemStmt, 'iiidd', $createdOrderId, $id, $quantity, $unitPrice, $totalPrice);
            if (!mysqli_stmt_execute($itemStmt)) {
                throw new RuntimeException('Order item insert failed');
            }

            mysqli_commit($conn);
            $product['stock'] = max(0, (int)$product['stock'] - $quantity);
            $statusType = 'success';
            $statusMsg = 'تم تسجيل طلبك بنجاح برقم #' . $createdOrderId . ' بإجمالي ' . format_egp($totalPrice) . ' ج.م. الدفع عند الاستلام.';
        } catch (DomainException $dex) {
            mysqli_rollback($conn);
            $statusType = 'error';
            $statusMsg = $dex->getMessage();
        } catch (Throwable $ex) {
            mysqli_rollback($conn);
            $statusType = 'error';
            $statusMsg = 'تعذر تسجيل الطلب حاليًا. حاول مرة أخرى.';
        }
    }
}

$related = null;
if ($product) {
    $relStmt = mysqli_prepare(
        $conn,
        "SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY is_featured DESC, id ASC LIMIT 4"
    );
    $catId = (int)$product['category_id'];
    mysqli_stmt_bind_param($relStmt, 'ii', $catId, $id);
    mysqli_stmt_execute($relStmt);
    $related = mysqli_stmt_get_result($relStmt);
}

require 'header.php';
?>

<?php if (!$product) { ?>
    <section class="empty-state">
        <div class="empty-icon">📦</div>
        <h1>المنتج غير موجود</h1>
        <p>ربما تم حذف المنتج أو الرابط غير صحيح.</p>
        <a class="btn btn-primary" href="shop.php">العودة للمتجر</a>
    </section>
<?php } else {
    $price = (float)$product['price'];
    $oldPrice = isset($product['old_price']) && $product['old_price'] !== null ? (float)$product['old_price'] : 0;
    $discountPct = ($oldPrice > $price && $oldPrice > 0) ? (int)round((($oldPrice - $price) / $oldPrice) * 100) : 0;
    $mediaClass = media_style_class($product['media_style'] ?? 'dark');
    $imgSrc = image_src($product['image']);
    $specsList = array_values(array_filter(array_map('trim', explode('|', (string)($product['specs'] ?? '')))));
    ?>
    <nav class="breadcrumbs" aria-label="مسار التنقل">
        <a href="index.php">الرئيسية</a>
        <span>/</span>
        <a href="shop.php">المتجر</a>
        <span>/</span>
        <a href="shop.php?cat=<?php echo (int)$product['category_id']; ?>"><?php echo e($product['category_name'] ?? 'القسم'); ?></a>
        <span>/</span>
        <strong><?php echo e($product['name']); ?></strong>
    </nav>

    <section
        class="product-detail"
        data-recent-product="1"
        data-id="<?php echo (int)$product['id']; ?>"
        data-name="<?php echo e($product['name']); ?>"
        data-price="<?php echo $price; ?>"
        data-image="<?php echo e($imgSrc); ?>"
        data-style="<?php echo e($mediaClass); ?>"
    >
        <div class="detail-gallery">
            <div class="detail-stage <?php echo e($mediaClass); ?>">
                <div class="card-badges">
                    <?php if (!empty($product['badge'])) { ?>
                        <span class="badge badge-accent"><?php echo e($product['badge']); ?></span>
                    <?php } ?>
                    <?php if ($discountPct > 0) { ?>
                        <span class="badge badge-sale">وفر <?php echo $discountPct; ?>%</span>
                    <?php } ?>
                </div>
                <?php echo image_path($product['image'], $product['fallback_image'], $product['name']); ?>
            </div>

            <div class="detail-guarantees">
                <div><span>🚚</span> شحن سريع للمحافظات</div>
                <div><span>💵</span> الدفع عند الاستلام</div>
                <div><span>🛡️</span> ضمان أصلي واستبدال</div>
            </div>
        </div>

        <div class="detail-info">
            <div class="detail-top-meta">
                <span class="brand-pill"><?php echo e($product['brand'] ?? 'NOVA GEAR'); ?></span>
                <span class="rating-pill">★ <?php echo number_format((float)($product['rating'] ?? 4.8), 1); ?> / 5</span>
                <span class="stock-pill">● متوفر في المخزون (<?php echo (int)($product['stock'] ?? 10); ?>)</span>
            </div>

            <h1><?php echo e($product['name']); ?></h1>
            <p class="detail-desc"><?php echo e($product['description']); ?></p>

            <?php if (!empty($specsList)) { ?>
                <div class="specs-block">
                    <h3>أبرز المواصفات</h3>
                    <ul class="specs-grid">
                        <?php foreach ($specsList as $spec) { ?>
                            <li><span>✦</span> <?php echo e($spec); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <div class="detail-price-panel">
                <div>
                    <div class="detail-price-row">
                        <strong class="detail-price"><?php echo format_egp($price); ?> <small>جنيه مصري</small></strong>
                        <?php if ($oldPrice > $price) { ?>
                            <span class="detail-old-price"><?php echo format_egp($oldPrice); ?> ج.م</span>
                        <?php } ?>
                    </div>
                    <p class="cod-caption">شامل الضريبة · متاح الدفع نقدًا عند الاستلام</p>
                </div>
                <button
                    type="button"
                    class="btn btn-glass js-add-to-cart"
                    data-id="<?php echo (int)$product['id']; ?>"
                    data-name="<?php echo e($product['name']); ?>"
                    data-price="<?php echo $price; ?>"
                    data-image="<?php echo e($imgSrc); ?>"
                    data-style="<?php echo e($mediaClass); ?>"
                >
                    + أضف إلى السلة
                </button>
            </div>

            <div class="order-card">
                <div class="order-card-head">
                    <h2>طلب سريع مباشر</h2>
                    <span class="cod-badge">الدفع عند الاستلام</span>
                </div>

                <?php if ($statusMsg !== '') { ?>
                    <div class="alert alert-<?php echo e($statusType); ?>"><?php echo e($statusMsg); ?></div>
                <?php } ?>

                <form method="post" class="order-form" data-unit-price="<?php echo $price; ?>">
                    <div class="form-row-2">
                        <label>الاسم بالكامل
                            <input type="text" name="customer" maxlength="120" placeholder="مثال: أحمد محمد" required>
                        </label>
                        <label>رقم الموبايل
                            <input type="tel" name="phone" maxlength="30" placeholder="01xxxxxxxxx" required>
                        </label>
                    </div>
                    <label>العنوان بالتفصيل
                        <textarea name="address" maxlength="300" placeholder="المحافظة، المدينة، الشارع، رقم العمارة..." required></textarea>
                    </label>
                    <div class="qty-total-row">
                        <label>الكمية
                            <input type="number" name="quantity" id="detailQty" value="1" min="1" max="99" required>
                        </label>
                        <div class="live-total-box">
                            <small>الإجمالي المطلوب عند الاستلام</small>
                            <strong id="detailLiveTotal"><?php echo format_egp($price); ?> ج.م</strong>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-block btn-lg" type="submit">تأكيد الطلب الآن <span>←</span></button>
                </form>
            </div>
        </div>
    </section>

    <?php if ($related && mysqli_num_rows($related) > 0) { ?>
        <section class="section">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">SIMILAR GEAR</p>
                    <h2>منتجات مشابهة قد تعجبك</h2>
                </div>
                <a class="text-link" href="shop.php?cat=<?php echo (int)$product['category_id']; ?>">المزيد من القسم ←</a>
            </div>
            <div class="product-grid">
                <?php while ($rel = mysqli_fetch_assoc($related)) {
                    product_card($rel);
                } ?>
            </div>
        </section>
    <?php } ?>
<?php } ?>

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
