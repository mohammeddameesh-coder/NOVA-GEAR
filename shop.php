<?php
require_once 'db.php';
require_once 'functions.php';

$selected = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$search = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
$dealsOnly = !empty($_GET['deals']);
$sort = isset($_GET['sort']) ? (string)$_GET['sort'] : 'default';

$sortMap = [
    'default'    => 'is_featured DESC, id ASC',
    'price_asc'  => 'price ASC, id ASC',
    'price_desc' => 'price DESC, id ASC',
    'rating'     => 'rating DESC, id ASC',
    'newest'     => 'id DESC',
];
if (!isset($sortMap[$sort])) {
    $sort = 'default';
}
$orderBySql = $sortMap[$sort];

// Fetch categories with counts
$categoriesRes = mysqli_query(
    $conn,
    "SELECT c.id, c.name, COUNT(p.id) AS total
     FROM categories c
     LEFT JOIN products p ON p.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY c.id"
);
$categoriesList = [];
$activeCategoryName = '';
$allProductsCount = 0;
while ($row = mysqli_fetch_assoc($categoriesRes)) {
    $categoriesList[] = $row;
    $allProductsCount += (int)$row['total'];
    if ((int)$row['id'] === $selected) {
        $activeCategoryName = $row['name'];
    }
}

// Build dynamic prepared query safely
$where = [];
$types = '';
$params = [];

if ($selected > 0) {
    $where[] = 'category_id = ?';
    $types .= 'i';
    $params[] = $selected;
}
if ($dealsOnly) {
    $where[] = 'old_price IS NOT NULL AND old_price > price';
}
if ($search !== '') {
    $where[] = '(name LIKE ? OR brand LIKE ? OR description LIKE ? OR specs LIKE ?)';
    $like = '%' . $search . '%';
    $types .= 'ssss';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql = 'SELECT * FROM products';
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY ' . $orderBySql;

$stmt = mysqli_prepare($conn, $sql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$products = mysqli_stmt_get_result($stmt);
$resultCount = $products ? mysqli_num_rows($products) : 0;

if ($dealsOnly) {
    $pageTitle = 'العروض والخصومات';
} elseif ($activeCategoryName !== '') {
    $pageTitle = $activeCategoryName;
} else {
    $pageTitle = 'المتجر';
}

function shop_url(array $overrides = []) {
    $base = [
        'cat'   => isset($_GET['cat']) && (int)$_GET['cat'] > 0 ? (int)$_GET['cat'] : null,
        'q'     => isset($_GET['q']) && trim((string)$_GET['q']) !== '' ? trim((string)$_GET['q']) : null,
        'deals' => !empty($_GET['deals']) ? '1' : null,
        'sort'  => isset($_GET['sort']) && $_GET['sort'] !== 'default' ? (string)$_GET['sort'] : null,
    ];
    foreach ($overrides as $k => $v) {
        $base[$k] = $v;
    }
    $clean = array_filter($base, static function ($v) {
        return $v !== null && $v !== '';
    });
    return 'shop.php' . (!empty($clean) ? '?' . http_build_query($clean) : '');
}

require 'header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">NOVA GEAR CATALOG</p>
        <h1>
            <?php
            if ($dealsOnly) {
                echo 'العروض والخصومات الحصرية';
            } elseif ($activeCategoryName !== '') {
                echo e($activeCategoryName);
            } else {
                echo 'جميع منتجات المتجر';
            }
            ?>
        </h1>
        <p class="page-hero-sub">
            <?php if ($search !== '') { ?>
                نتائج البحث عن: <strong>"<?php echo e($search); ?>"</strong> — تم العثور على <?php echo $resultCount; ?> منتج
            <?php } else { ?>
                تصفح أحدث معدات الألعاب وتجهيزات الـ PC والـ PlayStation بأسعار محدثة والدفع عند الاستلام.
            <?php } ?>
        </p>
    </div>
</section>

<div class="shop-controls">
    <nav class="filter-pills" aria-label="تصفية حسب القسم">
        <a class="<?php echo ($selected === 0 && !$dealsOnly) ? 'active' : ''; ?>" href="<?php echo e(shop_url(['cat' => null, 'deals' => null])); ?>">
            الكل <span><?php echo $allProductsCount; ?></span>
        </a>
        <?php foreach ($categoriesList as $cat) { ?>
            <a class="<?php echo $selected === (int)$cat['id'] ? 'active' : ''; ?>" href="<?php echo e(shop_url(['cat' => (int)$cat['id']])); ?>">
                <?php echo e($cat['name']); ?> <span><?php echo (int)$cat['total']; ?></span>
            </a>
        <?php } ?>
        <a class="pill-deals <?php echo $dealsOnly ? 'active' : ''; ?>" href="<?php echo e(shop_url(['deals' => $dealsOnly ? null : '1'])); ?>">
            🔥 العروض فقط
        </a>
    </nav>

    <div class="shop-toolbar">
        <div class="results-meta">
            <span>عرض <strong><?php echo $resultCount; ?></strong> منتج</span>
            <?php if ($selected > 0 || $search !== '' || $dealsOnly || $sort !== 'default') { ?>
                <a class="reset-link" href="shop.php">إعادة تعيين الفلاتر ✕</a>
            <?php } ?>
        </div>

        <form class="sort-form" method="get" action="shop.php">
            <?php if ($selected > 0) { ?><input type="hidden" name="cat" value="<?php echo $selected; ?>"><?php } ?>
            <?php if ($search !== '') { ?><input type="hidden" name="q" value="<?php echo e($search); ?>"><?php } ?>
            <?php if ($dealsOnly) { ?><input type="hidden" name="deals" value="1"><?php } ?>
            <label for="sortSelect">ترتيب حسب:</label>
            <select id="sortSelect" name="sort" onchange="this.form.submit()">
                <option value="default" <?php echo $sort === 'default' ? 'selected' : ''; ?>>المميز أولاً</option>
                <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>السعر: الأقل للأعلى</option>
                <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>السعر: الأعلى للأقل</option>
                <option value="rating" <?php echo $sort === 'rating' ? 'selected' : ''; ?>>الأعلى تقييماً</option>
                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>الأحدث إضافة</option>
            </select>
        </form>
    </div>
</div>

<div class="product-grid shop-grid">
    <?php if ($products && $resultCount > 0) {
        while ($product = mysqli_fetch_assoc($products)) {
            product_card($product);
        }
    } else { ?>
        <div class="empty-state">
            <div class="empty-icon">🔍</div>
            <h2>لم نجد منتجات مطابقة لبحثك</h2>
            <p>جرّب كلمة بحث أخرى أو استعرض جميع أقسام المتجر.</p>
            <a class="btn btn-primary" href="shop.php">عرض كل المنتجات</a>
        </div>
    <?php } ?>
</div>

<?php require 'footer.php'; ?>
