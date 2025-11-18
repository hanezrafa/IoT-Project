<?php
header("Content-Type: application/json");
require_once("../includes/db.php");

// 1. TERIMA DATA DARI SENSOR
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["current_temp"])) {
    echo json_encode(["status" => "error", "message" => "No current_temp data"]);
    exit;
}

$current_temp = floatval($data["current_temp"]);
$input_target = isset($data["target_temp"]) ? floatval($data["target_temp"]) : null;

// 2. CEK TARGET TERAKHIR DARI DATABASE (Agar tidak reset)
// Jika sensor tidak kirim target, kita ambil dari database
if ($input_target === null) {
    $sql_check = "SELECT target_temp FROM temperature_log 
                  WHERE target_temp IS NOT NULL 
                  ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql_check);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $final_target = floatval($row['target_temp']);
    } else {
        $final_target = 25.0; // Default
    }
} else {
    $final_target = $input_target;
}

// 3. HITUNG LOGIKA FAN
// Fan ON jika Suhu Sekarang > Target
$final_fan_status = ($current_temp > $final_target) ? "ON" : "OFF";

// 4. INSERT DATA BARU
$sql = "INSERT INTO temperature_log (current_temp, target_temp, fan_status)
        VALUES ('$current_temp', '$final_target', '$final_fan_status')";

if ($conn->query($sql)) {
    
    /* ============================================================
       BAGIAN CLEANUP (PEMBERSIH OTOMATIS)
       Ditaruh di sini agar dijalankan setelah data baru masuk
    ============================================================ */
    // Hapus data yang umurnya lebih dari 2 hari
    $sql_cleanup = "DELETE FROM temperature_log WHERE created_at < NOW() - INTERVAL 2 DAY";
    $conn->query($sql_cleanup);
    /* ============================================================ */

    echo json_encode([
        "status" => "success",
        "fan_status" => $final_fan_status,
        "target_used" => $final_target,
        "cleanup" => "Old data deleted"
    ]);

} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}

$conn->close();
?>