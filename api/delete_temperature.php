<?php
header("Content-Type: application/json");
require_once("../includes/db.php");

$data = json_decode(file_get_contents("php://input"), true);

$id = $data["id"];

$sql = "DELETE FROM temperature_log WHERE id = '$id'";

if ($conn->query($sql)) {
    echo json_encode(["message" => "Data deleted"]);
} else {
    echo json_encode(["error" => $conn->error]);
}
?>
