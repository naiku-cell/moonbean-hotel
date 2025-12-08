<?php
include('config.php'); // your DB connection

$message = ''; // initialize message

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $guest_name = $_POST['guest_name'];

    // Prepare and execute statement safely
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND guest_name = ?");
    $stmt->bind_param("is", $id, $guest_name);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $message = "<span style='color: green; font-weight:bold;'>Booking deleted successfully!</span>";
    } else {
        $message = "<span style='color: red; font-weight:bold;'>No matching booking found.</span>";
    }

    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Booking</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQcns2mjG7NZUY5eoj5i4ANcQLOL8q9otpchA&s') no-repeat center center fixed;
        background-size: cover;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .container {
        background-color: rgba(255, 223, 140, 0.85); /* softer yellow */
        padding: 30px 40px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.3);
        text-align: center;
    }
    input[type="text"], input[type="number"] {
        padding: 10px;
        margin: 10px 0;
        width: 90%;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    input[type="submit"] {
        padding: 10px 20px;
        background-color: #f0c040; /* yellow shade */
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }
    input[type="submit"]:hover {
        background-color: #e0b030;
    }
    .message {
        margin-bottom: 15px;
        font-size: 16px;
    }
</style>
</head>
<body>
<div class="container">
    <h2>Delete Booking</h2>
    <?php if(!empty($message)) { echo "<div class='message'>{$message}</div>"; } ?>
    <form method="POST" action="">
        <input type="number" name="id" placeholder="Booking ID" required><br>
        <input type="text" name="guest_name" placeholder="Guest Name" required><br>
        <input type="submit" value="Delete Booking">
    </form>
</div>
</body>
</html>
