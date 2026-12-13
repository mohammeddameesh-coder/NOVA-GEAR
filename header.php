<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$isDealsView = ($currentPage === 'shop.php' && !empty($_GET['deals']));
$headerSearch = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#070612">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' | ' : ''; ?>NOVA GEAR — متجر معدات الألعاب</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="bg-grid" aria-hidden="true"></div>
<div class="ambient ambient-one" aria-hidden="true"></div>
<div class="ambient ambient-two" aria-hidden="true"></div>

<header class="site-header">
    <div class="header-inner">
        <a class="brand-logo" href="index.php">
            <span class="brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
            </span>
            <span class="brand-text">NOVA <span>GEAR</span></span>
        </a>

        <nav class="main-nav" id="mainNav" aria-label="التنقل الرئيسي">
            <a class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>" href="index.php">الرئيسية</a>
            <a class="<?php echo ($currentPage === 'shop.php' && !$isDealsView) ? 'active' : ''; ?>" href="shop.php">المتجر</a>
            <a class="<?php echo $isDealsView ? 'active' : ''; ?>" href="shop.php?deals=1">العروض</a>
            <a class="<?php echo $currentPage === 'contact.php' ? 'active' : ''; ?>" href="contact.php">اتصل بنا</a>
        </nav>

        <form class="header-search" action="shop.php" method="get" role="search">
            <input type="search" name="q" value="<?php echo e($headerSearch); ?>" placeholder="ابحث عن سماعة، كيبورد، PS5..." aria-label="ابحث في المنتجات">
            <button type="submit" aria-label="بحث">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
        </form>

        <div class="header-tools">
            <button type="button" class="cart-trigger" id="openCartBtn" aria-label="فتح سلة المشتريات">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                <span class="cart-label">السلة</span>
                <span class="cart-count" id="headerCartCount">0</span>
            </button>
            <button type="button" class="menu-toggle" id="menuToggleBtn" aria-label="القائمة" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main class="container">
