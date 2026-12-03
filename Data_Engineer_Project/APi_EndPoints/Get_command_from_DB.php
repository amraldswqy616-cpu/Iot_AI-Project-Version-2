<?php
// Get_command_from_DB.php
// Returns the current LED/AI command as plain text for the ESP32.

header("Content-Type: text/plain; charset=utf-8");

require_once "db.php";

// Step 1: Read the Control value from the single row.
$result = $conn->query("SELECT Control FROM iotcontrol LIMIT 1");

if (!$result) {
    http_response_code(500);
    $conn->close();
    exit;
}

$row = $result->fetch_assoc();

if (!$row) {
    http_response_code(404);
    $conn->close();
    exit;
}

// Step 2: Choose which column to read based on Control.
$control = (int)$row["Control"];

if ($control === 0) {
    // Manual control: read RGBLED only.
    $result = $conn->query("SELECT RGBLED FROM iotcontrol LIMIT 1");

    if (!$result) {
        http_response_code(500);
        $conn->close();
        exit;
    }

    $commandRow = $result->fetch_assoc();
    $command = strtolower(trim((string)$commandRow["RGBLED"]));

    // Return only one of the allowed LED commands.
    if ($command === "red") {
        echo "RED";
    } elseif ($command === "green") {
        echo "Green";
    } elseif ($command === "blue") {
        echo "Blue";
    } else {
        http_response_code(500);
    }

} elseif ($control === 1) {
    // AI control: read AIpred only.
    $result = $conn->query("SELECT AIpred FROM iotcontrol LIMIT 1");

    if (!$result) {
        http_response_code(500);
        $conn->close();
        exit;
    }

    $commandRow = $result->fetch_assoc();
    $command = strtolower(trim((string)$commandRow["AIpred"]));

    // Return only one of the allowed AI commands.
    if ($command === "play" || $command === "notplay") {
        echo $command;
    } else {
        http_response_code(500);
    }

} else {
    // Control must be either 0 or 1.
    http_response_code(500);
}

$conn->close();
?>
