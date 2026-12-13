<?php
require_once 'db.php';

$pageTitle = 'سلة المشتريات وإتمام الطلب';
$orderSuccess = false;
$orderError = '';
$createdOrderId = 0;
$receiptItems = [];
$receiptGrandTotal = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer = trim($_POST['customer'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $rawItems = $_POST['cart_payload'] ?? '';
    $decoded = json_decode($rawItems, true);

    if ($customer === '' || $phone === '' || $address === '') {
        $orderError = 'من فضلك أكمل الاسم ورقم الموبايل والعنوان بالتفصيل.';
    } elseif (!is_array($decoded) || count($decoded) === 0) {
        $orderError = 'سلة المشتريات فارغة. أضف منتجات أولاً قبل تأكيد الطلب.';
    } else {
        // Aggregate valid product quantities by product ID
        $requestedItems = [];
        foreach ($decoded as $item) {
            $pid = isset($item['id']) ? (int)$item['id'] : 0;
            $qty = isset($item['qty']) ? (int)$item['qty'] : 0;
            if ($pid < 1 || $qty < 1 || $qty > 99) {
                continue;
            }
            $requestedItems[$pid] = min(99, ($requestedItems[$pid] ?? 0) + $qty);
        }

        if (count($requestedItems) === 0) {
            $orderError = 'لم يتم العثور على منتجات صالحة في السلة.';
        } else {
            mysqli_begin_transaction($conn);
            try {
                $prodStmt = mysqli_prepare($conn, "SELECT id, name, price, stock FROM products WHERE id = ?");
                $stockStmt = mysqli_prepare($conn, "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
                $orderStmt = mysqli_prepare($conn, "INSERT INTO orders (customer, phone, address, total_price) VALUES (?, ?, ?, ?)");
                $itemStmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, unit_price, line_total) VALUES (?, ?, ?, ?, ?)");

                if (!$prodStmt || !$stockStmt || !$orderStmt || !$itemStmt) {
                    throw new RuntimeException('Statement preparation failed');
                }

                // 1. Verify products, deduct stock safely, and compute totals
                foreach ($requestedItems as $pid => $qty) {
                    mysqli_stmt_bind_param($prodStmt, 'i', $pid);
                    if (!mysqli_stmt_execute($prodStmt)) {
                        throw new RuntimeException('Product lookup failed');
                    }
                    $pRow = mysqli_fetch_assoc(mysqli_stmt_get_result($prodStmt));
                    if (!$pRow) {
                        continue;
                    }

                    // Atomic stock check & deduction inside the transaction
                    mysqli_stmt_bind_param($stockStmt, 'iii', $qty, $pid, $qty);
                    if (!mysqli_stmt_execute($stockStmt)) {
                        throw new RuntimeException('Stock update failed');
                    }
                    if (mysqli_affected_rows($conn) === 0) {
                        throw new DomainException(
                            'عذرًا، الكمية المطلوبة من "' . $pRow['name'] . '" غير متوفرة في المخزون حاليًا (المتاح: ' . (int)$pRow['stock'] . ' قطعة).'
                        );
                    }

                    $unitPrice = (float)$pRow['price'];
                    $lineTotal = $unitPrice * $qty;
                    $receiptItems[] = [
                        'product_id' => $pid,
                        'name'       => $pRow['name'],
                        'qty'        => $qty,
                        'unit_price' => $unitPrice,
                        'total'      => $lineTotal,
                    ];
                    $receiptGrandTotal += $lineTotal;
                }

                if (count($receiptItems) === 0) {
                    mysqli_rollback($conn);
                    $orderError = 'لم يتم العثور على منتجات صالحة في السلة.';
                } else {
                    // 2. Insert ONE normalized order header row into orders
                    mysqli_stmt_bind_param($orderStmt, 'sssd', $customer, $phone, $address, $receiptGrandTotal);
                    if (!mysqli_stmt_execute($orderStmt)) {
                        throw new RuntimeException('Order header insert failed');
                    }
                    $createdOrderId = (int)mysqli_insert_id($conn);

                    // 3. Insert each purchased product into order_items
                    foreach ($receiptItems as $ri) {
                        mysqli_stmt_bind_param(
                            $itemStmt,
                            'iiidd',
                            $createdOrderId,
                            $ri['product_id'],
                            $ri['qty'],
                            $ri['unit_price'],
                            $ri['total']
                        );
                        if (!mysqli_stmt_execute($itemStmt)) {
                            throw new RuntimeException('Order item insert failed');
                        }
                    }

                    mysqli_commit($conn);
                    $orderSuccess = true;
                }
            } catch (DomainException $dex) {
                mysqli_rollback($conn);
                $receiptItems = [];
                $receiptGrandTotal = 0;
                $orderError = $dex->getMessage();
            } catch (Throwable $ex) {
                mysqli_rollback($conn);
                $receiptItems = [];
                $receiptGrandTotal = 0;
                $orderError = 'حدث خطأ أثناء تسجيل الطلب. يرجى المحاولة مرة أخرى.';
            }
        }
    }
}

require 'header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">CHECKOUT · CASH ON DELIVERY</p>
        <h1>سلة المشتريات وإتمام الطلب</h1>
        <p class="page-hero-sub">راجع منتجاتك وأكمل بيانات التوصيل — الدفع نقدًا عند الاستلام.</p>
    </div>
</section>

<?php if ($orderSuccess) { ?>
    <section class="receipt-card" data-clear-cart="1">
        <div class="receipt-check">✓</div>
        <h2>تم تسجيل طلبك بنجاح!</h2>
        <p class="receipt-order-badge">رقم الطلب: <strong>#<?php echo (int)$createdOrderId; ?></strong></p>
        <p>شكرًا لتسوقك من <strong>NOVA GEAR</strong>. سيتواصل معك فريقنا قريبًا لتأكيد موعد التوصيل.</p>
        <div class="receipt-list">
            <?php foreach ($receiptItems as $ri) { ?>
                <div class="receipt-row">
                    <span><?php echo e($ri['name']); ?> (×<?php echo (int)$ri['qty']; ?>)</span>
                    <strong><?php echo format_egp($ri['total']); ?> ج.م</strong>
                </div>
            <?php } ?>
            <div class="receipt-row receipt-total">
                <span>الإجمالي عند الاستلام</span>
                <strong><?php echo format_egp($receiptGrandTotal); ?> ج.م</strong>
            </div>
        </div>
        <div class="receipt-actions">
            <a class="btn btn-primary" href="shop.php">مواصلة التسوق ←</a>
            <a class="btn btn-glass" href="index.php">العودة للرئيسية</a>
        </div>
    </section>
<?php } else { ?>
    <?php if ($orderError !== '') { ?>
        <div class="alert alert-error"><?php echo e($orderError); ?></div>
    <?php } ?>

    <section class="cart-page-grid" id="cartPageGrid">
        <div class="cart-panel">
            <div class="cart-panel-head">
                <h2>المنتجات المختارة</h2>
                <button type="button" class="text-danger-btn" id="clearCartPageBtn">إفراغ السلة</button>
            </div>
            <div id="cartPageItems" class="cart-page-list"></div>
        </div>

        <aside class="checkout-panel">
            <h2>بيانات التوصيل</h2>
            <p class="checkout-note">الدفع عند الاستلام (COD) · يمكنك فحص المنتجات قبل الدفع.</p>
            <div class="summary-box">
                <div class="summary-row"><span>عدد القطع</span><strong id="checkoutCount">0</strong></div>
                <div class="summary-row"><span>الشحن</span><strong class="text-cyan">مجاني للطلبات فوق 5,000 ج.م</strong></div>
                <div class="summary-row summary-grand"><span>الإجمالي</span><strong id="checkoutGrandTotal">0 ج.م</strong></div>
            </div>

            <form method="post" id="cartCheckoutForm" class="order-form">
                <input type="hidden" name="cart_payload" id="cartPayloadInput" value="[]">
                <label>الاسم بالكامل
                    <input type="text" name="customer" maxlength="120" placeholder="اكتب اسمك الثلاثي" required>
                </label>
                <label>رقم الموبايل
                    <input type="tel" name="phone" maxlength="30" placeholder="01xxxxxxxxx" required>
                </label>
                <label>العنوان بالتفصيل
                    <textarea name="address" maxlength="300" placeholder="المحافظة، المنطقة، الشارع، علامة مميزة..." required></textarea>
                </label>
                <button type="submit" class="btn btn-primary btn-block btn-lg" id="checkoutSubmitBtn">تأكيد الطلب بالكامل ←</button>
            </form>
        </aside>
    </section>
<?php } ?>

<?php require 'footer.php'; ?>
