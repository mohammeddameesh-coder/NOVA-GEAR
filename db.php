<?php
require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

if (!$conn) {
    http_response_code(500);
    exit(
        '<div dir="rtl" style="font-family:Cairo,Tahoma,Arial,sans-serif;padding:28px;max-width:680px;margin:60px auto;background:#110f24;color:#f5f3ff;border:1px solid #4c3685;border-radius:18px;box-shadow:0 24px 60px rgba(0,0,0,.45)">' .
        '<h2 style="margin-top:0;color:#a78bfa">تعذر الاتصال بقاعدة البيانات</h2>' .
        '<p style="color:#c4bfd8;line-height:1.8">تأكد من تشغيل خدمة MariaDB / MySQL في WAMP، وأنك قمت باستيراد ملف <code>database.sql</code>، وأن رقم المنفذ <code>DB_PORT</code> في <code>config.php</code> يطابق إعدادات WAMP (3307 أو 3306).</p>' .
        '<p style="color:#7dd3fc;font-size:13px;background:#090816;padding:12px;border-radius:10px">تفاصيل الاتصال: ' . htmlspecialchars(mysqli_connect_error(), ENT_QUOTES, 'UTF-8') . '</p>' .
        '</div>'
    );
}
mysqli_set_charset($conn, 'utf8mb4');

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function format_egp($price) {
    return number_format((float)$price, 0, '.', ',');
}

function image_src($image) {
    $image = trim((string)$image);
    if (preg_match('~^https?://~i', $image)) {
        return $image;
    }
    return 'images/' . basename($image);
}

function image_path($image, $fallback = 'product-1.svg', $alt = '') {
    $src = image_src($image);
    $fallbackSrc = 'images/' . basename((string)$fallback);
    return '<img src="' . e($src) . '" alt="' . e($alt) . '" loading="lazy" onerror="this.onerror=null;this.src=\'' . e($fallbackSrc) . '\'">';
}

function media_style_class($style) {
    if ($style === 'light') {
        return 'media-light';
    }
    if ($style === 'cover') {
        return 'media-cover';
    }
    return 'media-dark';
}
