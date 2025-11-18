<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type");

include "../includes/db.php";

$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input["id"]) || !isset($input["target_temp"])) {
    echo json_encode(["status" => "error", "message" => "Data incomplete"]);
    exit;
}

$id = intval($input["id"]);
$target = floatval($input["target_temp"]);

// LANGKAH 1: Ambil Current Temp dari baris yang mau diupdate
// Kita butuh data ini untuk memutuskan Fan harus ON atau OFF
$sql_check = "SELECT current_temp FROM temperature_log WHERE id = $id";
$result = $conn->query($sql_check);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $current = floatval($row['current_temp']);
    
    // LANGKAH 2: Hitung Logika Baru (Recalculate)
    // Jika Suhu Sekarang (20) > Target Baru (10) -> Maka ON
    $new_fan_status = ($current > $target) ? "ON" : "OFF";
    
    // LANGKAH 3: Update Target DAN Fan Status ke Database
    $sql_update = "UPDATE temperature_log 
                   SET target_temp = $target, 
                       fan_status = '$new_fan_status' 
                   WHERE id = $id";

    if ($conn->query($sql_update) === TRUE) {
        echo json_encode([
            "status" => "success", 
            "updated_target" => $target,
            "new_fan_status" => $new_fan_status // Kirim balik status baru agar UI bisa tahu
        ]);
    } else {
        echo json_encode(["status" => "db_error", "message" => $conn->error]);
    }

} else {
    echo json_encode(["status" => "error", "message" => "ID not found"]);
}

$conn->close();
?>