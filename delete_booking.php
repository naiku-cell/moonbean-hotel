<?php
header("Content-Type: application/json");
include "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["error" => "Invalid request method"]);
    exit;
}

$id = $_POST["id"] ?? null;

if (!$id) {
    echo json_encode(["error" => "Booking ID is required"]);
    exit;
}

$sql = "DELETE FROM bookings WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Booking deleted"]);
} else {
    echo json_encode(["error" => "Failed to delete booking"]);
}
?>
