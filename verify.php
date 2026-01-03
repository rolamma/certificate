<?php
header("Content-Type: application/json");
include "db.php";

$cert_number = $_POST['cert_number'];

// البحث عن الشهادة في قاعدة البيانات
$sql = "SELECT * FROM certificates WHERE certificate_number='$cert_number' LIMIT 1";
$result = $conn->query($sql);

// لو غير موجودة
if ($result->num_rows == 0) {
    echo json_encode([
        "status" => "not_found",
        "message" => "الشهادة غير موجودة"
    ]);
    exit;
}

// لو موجودة
$row = $result->fetch_assoc();

echo json_encode([
    "status" => "success",
    "trainee_name" => $row['trainee_name'],
    "course_name" => $row['course_name'],
    "issue_date" => $row['issue_date'],
    "certificate_number" => $row['certificate_number']
]);
?>
