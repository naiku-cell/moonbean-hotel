<?php
include "config.php"; // connects to your DB

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $guest_name   = $_POST['guest_name'];
    $room_type    = $_POST['room_type'];
    $check_in     = $_POST['check_in'];
    $check_out    = $_POST['check_out'];
    $guests_count = $_POST['guests_count'];
    $price        = $_POST['price'];

    // Status is automatically set to Pending
    $status = "Pending";

    $sql = "INSERT INTO bookings (guest_name, room_type, check_in, check_out, guests_count, price, status) 
            VALUES ('$guest_name', '$room_type', '$check_in', '$check_out', '$guests_count', '$price', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["message" => "Booking added successfully"]);
    } else {
        echo json_encode(["error" => $conn->error]);
    }

    $conn->close();
} else {
    echo json_encode(["error" => "Invalid request method"]);
}
?>
