<?php
session_start();

// رابط الواتساب الخاص بكِ (عدلي الرقم لرقمك)
function waLink($msg) {
    return "https://wa.me/201234567890?text=" . urlencode($msg);
}

// دالة للتأكد من تسجيل الدخول
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}
?>