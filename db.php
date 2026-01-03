<?php
// تشغيل السيشن لكل الصفحات التي تستخدم db.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "certificate_system";

$conn = new mysqli($host, $user, $pass, $db);

// فحص الاتصال
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>


