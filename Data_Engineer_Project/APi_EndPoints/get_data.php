<?php
// api/get_data.php - إرجاع بيانات الحساسات بصيغة JSON

header("Content-Type: application/json; charset=utf-8");

// استدعاء ملف الاتصال بقاعدة البيانات
require_once "db.php";

// جلب أحدث 20 قراءة من جدول الحساسات
$sql = "SELECT MyTime, Wind, LDR, Rain,Temp,Humidity FROM iotdata ORDER BY MyTime DESC LIMIT 20";
$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "خطأ في استعلام SQL: " . $conn->error
    ]);
    exit;
}

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $rows
]);

$conn->close();