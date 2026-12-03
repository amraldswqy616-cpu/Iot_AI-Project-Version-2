<?php
// api/sensor_data.php - استقبال بيانات الحساسات عبر POST (form-urlencoded) وتخزينها في SQL

header("Content-Type: application/json; charset=utf-8");
require_once "db.php";

// السماح فقط بطلبات POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method Not Allowed. Use POST."
    ]);
    $conn->close();
    exit;
}

// التأكد من وصول الحقول المطلوبة
$requiredKeys = ["Wind", "LDR", "Rain", "Temp", "Humidity"];
foreach ($requiredKeys as $key) {
    if (!isset($_POST[$key]) || $_POST[$key] === "") {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Missing field: " . $key
        ]);
        $conn->close();
        exit;
    }
}

$wind = (int)$_POST["Wind"];
$ldr = strtoupper(trim((string)$_POST["LDR"])); // "HIGH" أو "LOW"
$rain = (int)$_POST["Rain"];
$temp = (float)$_POST["Temp"];
$humidity = (float)$_POST["Humidity"];

// تخزين القراءة الجديدة مع وقت التسجيل الحالي في MyTime
$stmt = $conn->prepare(
    "INSERT INTO iotdata(MyTime, Wind, LDR, Rain, Temp, Humidity)
     VALUES (NOW(), ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "SQL Prepare Error: " . $conn->error
    ]);
    $conn->close();
    exit;
}

// i = integer, s = string, d = double/float
$stmt->bind_param("isidd", $wind, $ldr, $rain, $temp, $humidity);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Insert failed: " . $stmt->error
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$stmt->close();
$conn->close();

http_response_code(201);
echo json_encode([
    "success" => true,
    "message" => "Sensor data saved successfully."
]);