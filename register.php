<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set("display_errors", 1);

include "db.php";

// تأكيد أن الاتصال ناجح
if (!isset($conn) || $conn === null) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

if (!isset($_POST['name'], $_POST['email'], $_POST['password'])) {
    echo json_encode(["status" => "error", "message" => "POST data missing"]);
    exit;
}

$name     = trim($_POST['name']);
$email    = trim($_POST['email']);
$password = trim($_POST['password']);

$hash = password_hash($password, PASSWORD_DEFAULT);

// check email exists
$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "الإيميل مستخدم مسبقًا"
    ]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hash);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "تم إنشاء الحساب بنجاح"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "فشل التسجيل"
    ]);
}



