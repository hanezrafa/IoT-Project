<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// Koneksi
$koneksi = new mysqli("localhost", "root", "", "iot_ac");

// Cek koneksi error
if ($koneksi->connect_error) {
    echo json_encode([
        "error" => "Koneksi gagal: " . $koneksi->connect_error
    ]);
    exit;
}

// Query — SESUAIKAN nama tabel + kolom kamu
$sql = "SELECT id, current_temp, target_temp, fan_status FROM temperature_log ORDER BY id DESC LIMIT 1";
$result = $koneksi->query($sql);

// Jika query gagal, tampilkan error SQL
if (!$result) {
    echo json_encode([
        "error" => "Query gagal: " . $koneksi->error,
        "sql" => $sql
    ]);
    exit;
}

// Jika ada data
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode([
        "current_temp" => null,
        "target_temp" => null
    ]);
}
?>
