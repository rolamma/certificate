<?php
header("Content-Type: application/json");
session_start();
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo json_encode([
        "status" => "no_account"
    ]);
    exit;
}

$user = $result->fetch_assoc();

if (password_verify($password, $user['password'])) {

    // نخزن الاسم داخل السيشن
    $_SESSION['username'] = $user['name'];

    echo json_encode([
        "status" => "success"
    ]);

} else {
    echo json_encode([
        "status" => "wrong_password"
    ]);
}
?>




