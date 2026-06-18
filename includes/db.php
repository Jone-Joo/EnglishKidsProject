<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "english_for_kids";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// ضبط الترميز عشان اللغة العربية تظهر صح
mysqli_set_charset($conn, "utf8mb4");
?>