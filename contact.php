<?php
require_once 'db.php';

$pageTitle = 'اتصل بنا';
$statusMsg = '';
$statusType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $message === '') {
        $statusType = 'error';
        $statusMsg = 'من فضلك اكتب الاسم ونص الرسالة.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $subject, $message);
        if (mysqli_stmt_execute($stmt)) {
            $statusType = 'success';
            $statusMsg = 'تم إرسال رسالتك بنجاح! سنقوم بالرد عليك في أقرب وقت.';
        } else {
            $statusType = 'error';
            $statusMsg = 'تعذر إرسال الرسالة حاليًا. حاول مرة أخرى.';
        }
    }
}

require 'header.php';
?>

<section class="page-hero">
    <div>
        <p class="eyebrow">WE ARE HERE TO HELP</p>
        <h1>تواصل مع فريق NOVA GEAR</h1>
        <p class="page-hero-sub">هل تحتاج مساعدة في اختيار تجميعة PC أو منتج مناسب لـ PS5؟ اكتب لنا رسالتك وسنرد عليك بسرعة.</p>
    </div>
</section>

<section class="contact-layout">
    <div class="contact-info-stack">
        <div class="info-tile">
            <span class="info-icon">📍</span>
            <div>
                <h3>العنوان والتوصيل</h3>
                <p>القاهرة، مصر — توصيل سريع لجميع المحافظات خلال 24–72 ساعة.</p>
            </div>
        </div>
        <div class="info-tile">
            <span class="info-icon">🕒</span>
            <div>
                <h3>مواعيد العمل</h3>
                <p>يوميًا من الساعة 10:00 صباحًا حتى 11:00 مساءً.</p>
            </div>
        </div>
        <div class="info-tile">
            <span class="info-icon">💬</span>
            <div>
                <h3>دعم التجميعات والطلبات</h3>
                <p>نساعدك في التأكد من توافق قطع الكمبيوتر ومتابعة طلبات الدفع عند الاستلام.</p>
            </div>
        </div>
    </div>

    <div class="contact-card">
        <h2>أرسل لنا رسالة</h2>
        <?php if ($statusMsg !== '') { ?>
            <div class="alert alert-<?php echo e($statusType); ?>"><?php echo e($statusMsg); ?></div>
        <?php } ?>
        <form method="post" class="contact-form">
            <div class="form-row-2">
                <label>الاسم بالكامل
                    <input type="text" name="name" maxlength="120" placeholder="اسمك" required>
                </label>
                <label>البريد الإلكتروني (اختياري)
                    <input type="email" name="email" maxlength="150" placeholder="you@example.com">
                </label>
            </div>
            <label>موضوع الاستفسار (اختياري)
                <input type="text" name="subject" maxlength="150" placeholder="مثال: استفسار عن تجميعة ألعاب أو طلب حالي">
            </label>
            <label>رسالتك
                <textarea name="message" maxlength="3000" placeholder="اكتب تفاصيل استفسارك هنا..." required></textarea>
            </label>
            <button class="btn btn-primary btn-block btn-lg" type="submit">إرسال الرسالة ←</button>
        </form>
    </div>
</section>

<?php require 'footer.php'; ?>
