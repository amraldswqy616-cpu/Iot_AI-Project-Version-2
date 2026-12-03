<?php
// api/db.php - ملف الاتصال بقاعدة البيانات

$host = "localhost";
$user = "root";
$pass = "";
$dbName = "Birds"; // غيّر الاسم إذا كانت قاعدة البيانات باسم مختلف

$conn = new mysqli($host, $user, $pass, $dbName);

// التأكد من نجاح الاتصال
if ($conn->connect_error) {
    http_response_code(500);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode([
        "success" => false,
        "message" => "فشل الاتصال بقاعدة البيانات: " . $conn->connect_error
    ]);
    exit;
}

// ضبط الترميز لدعم العربية والرموز بشكل سليم
$conn->set_charset("utf8mb4");