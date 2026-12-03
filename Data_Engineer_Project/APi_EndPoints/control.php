<?php
// APi_EndPoints/control.php - قراءة وتحديث جدول iotcontrol (بدون عمود id أو أعمدة إضافية)

header("Content-Type: application/json; charset=utf-8");
require_once "db.php";

$method = $_SERVER["REQUEST_METHOD"];

// ضمان وجود صف واحد فقط إذا كان جدول iotcontrol فارغاً
function ensureSingleControlRow(mysqli $conn): void
{
    $check = $conn->query("SELECT COUNT(*) AS cnt FROM iotcontrol");
    if ($check) {
        $row = $check->fetch_assoc();
        $count = isset($row["cnt"]) ? (int)$row["cnt"] : 0;
        if ($count === 0) {
            $conn->query("INSERT INTO iotcontrol (Control, RGBLED, AIpred) VALUES ('0', NULL, NULL)");
        }
    }
}

// تحويل قراءة الحساسات الخام إلى التصنيفات المطلوبة لنموذج Naive Bayes (نفس قواعد categoryMapper.js)
function mapSensorRowToCategories(array $row): array
{
    $ldr = strtoupper(trim((string)($row["LDR"] ?? "")));
    $rain = isset($row["Rain"]) ? (float)$row["Rain"] : 9999.0;
    $temp = isset($row["Temp"]) ? (float)$row["Temp"] : 0.0;
    $humidity = isset($row["Humidity"]) ? (float)$row["Humidity"] : 0.0;
    $wind = isset($row["Wind"]) ? (float)$row["Wind"] : 0.0;

    if ($ldr === "0" || $ldr === "LOW") {
        $outlook = "Sunny";
    } elseif ($rain < 3000) {
        $outlook = "Rainy";
    } else {
        $outlook = "Overcast";
    }

    if ($temp <= 5) {
        $tempLabel = "Cool";
    } elseif ($temp <= 35) {
        $tempLabel = "Mild";
    } else {
        $tempLabel = "Hot";
    }

    $humidityLabel = ($humidity <= 60) ? "Normal" : "High";
    $windyLabel = ($wind <= 1500) ? "False" : "True";

    return [
        "Outlook" => $outlook,
        "Temp" => $tempLabel,
        "Humidity" => $humidityLabel,
        "Windy" => $windyLabel
    ];
}

// قراءة الحالة الحالية (مفيد لملف Arduino / ESP والداشبورد)
if ($method === "GET") {
    ensureSingleControlRow($conn);

    $sql = "SELECT Control, RGBLED, AIpred FROM iotcontrol LIMIT 1";
    $result = $conn->query($sql);

    if (!$result) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "خطأ في قراءة iotcontrol: " . $conn->error
        ]);
        $conn->close();
        exit;
    }

    $state = $result->fetch_assoc();
    echo json_encode([
        "success" => true,
        "state" => $state
    ]);
    $conn->close();
    exit;
}

// السماح فقط بطلب POST لتحديث الحالة
if ($method !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
    $conn->close();
    exit;
}

$rawInput = file_get_contents("php://input");
$data = json_decode($rawInput, true);
$command = isset($data["command"]) ? strtoupper(trim($data["command"])) : "";

ensureSingleControlRow($conn);

if (in_array($command, ["RED", "GREEN", "BLUE"], true)) {
    // تحكم يدوي من الداشبورد: Control = '0' وتحديد RGBLED
    $control = "0";
    $rgbLed = $command;

    $stmt = $conn->prepare("UPDATE iotcontrol SET Control = ?, RGBLED = ? LIMIT 1");
    $stmt->bind_param("ss", $control, $rgbLed);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "فشل تحديث اللون: " . $stmt->error
        ]);
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();

    echo json_encode([
        "success" => true,
        "command" => $command,
        "state" => [
            "Control" => $control,
            "RGBLED" => $rgbLed,
            "AIpred" => null
        ],
        "message" => "تم تحديث iotcontrol: Control = 0 ، RGBLED = {$rgbLed}"
    ]);
} elseif ($command === "AI_PREDICTION") {
    // 1. جلب أحدث قراءة من جدول الحساسات iotdata
    $sensorSql = "SELECT MyTime, Wind, LDR, Rain, Temp, Humidity FROM iotdata ORDER BY MyTime DESC LIMIT 1";
    $sensorResult = $conn->query($sensorSql);

    if (!$sensorResult || $sensorResult->num_rows === 0) {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "لا توجد قراءات حساسات في جدول iotdata لتشغيل التنبؤ."
        ]);
        $conn->close();
        exit;
    }

    $latestRow = $sensorResult->fetch_assoc();
    $categories = mapSensorRowToCategories($latestRow);

    // 2. تشغيل سكربت بايثون للتنبؤ باستخدام Mymodel.joblib
    $scriptPath = __DIR__ . DIRECTORY_SEPARATOR . "predict_ai.py";
    $cmd = "python " . escapeshellarg($scriptPath)
        . " " . escapeshellarg($categories["Outlook"])
        . " " . escapeshellarg($categories["Temp"])
        . " " . escapeshellarg($categories["Humidity"])
        . " " . escapeshellarg($categories["Windy"])
        . " 2>&1";

    $output = [];
    $exitCode = 0;
    exec($cmd, $output, $exitCode);

    $aiPred = trim(end($output) ?: "");
    if ($exitCode !== 0 || !in_array($aiPred, ["Play", "Not Play"], true)) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "فشل تشغيل نموذج الذكاء الاصطناعي: " . implode("\n", $output)
        ]);
        $conn->close();
        exit;
    }

    // 3. تحديث جدول iotcontrol: Control = '1' و AIpred = Play / Not Play
    $control = "1";
    $stmt = $conn->prepare("UPDATE iotcontrol SET Control = ?, AIpred = ? LIMIT 1");
    $stmt->bind_param("ss", $control, $aiPred);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "فشل تحديث وضع AI: " . $stmt->error
        ]);
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();

    echo json_encode([
        "success" => true,
        "command" => $command,
        "state" => [
            "Control" => $control,
            "RGBLED" => null,
            "AIpred" => $aiPred
        ],
        "features" => $categories,
        "message" => "تم تحديث iotcontrol: Control = 1 ، AIpred = {$aiPred}"
    ]);
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "أمر غير صالح"
    ]);
}

$conn->close();
