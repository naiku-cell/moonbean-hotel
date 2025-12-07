<?php
header("Content-Type: application/json");
include "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["error" => "Invalid request method"]);
    exit;
}

$id = $_POST["id"] ?? null;
$guest_name = $_POST["guest_name"] ?? null;
$room_type = $_POST["room_type"] ?? null;
$check_in = $_POST["check_in"] ?? null;
$check_out = $_POST["check_out"] ?? null;
$guests_count = $_POST["guests_count"] ?? null;
$price = $_POST["price"] ?? null;
$status = $_POST["status"] ?? null;

if (!$id) {
    echo json_encode(["error" => "Booking ID is required"]);
    exit;
}

$sql = "UPDATE bookings SET guest_name=?, room_type=?, check_in=?, check_out=?, guests_count=?, price=?, status=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssidsi", $guest_name, $room_type, $check_in, $check_out, $guests_count, $price, $status, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Booking updated successfully"]);
} else {
    echo json_encode(["error" => "Failed to update booking"]);
}
?>
