<?php
include "config.php"; // DB connection

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $guest_name = $_POST['guest_name'];
    $room_type = $_POST['room_type'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests_count = intval($_POST['guests_count']);
    $price = floatval($_POST['price']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE bookings SET guest_name=?, room_type=?, check_in=?, check_out=?, guests_count=?, price=?, status=? WHERE id=?");
    $stmt->bind_param("sssiiisi", $guest_name, $room_type, $check_in, $check_out, $guests_count, $price, $status, $id);

    if ($stmt->execute()) {
        $message = "Booking updated successfully!";
    } else {
        $message = "Error updating booking: " . $stmt->error;
    }
}

// Get booking details
if (!isset($_GET['id']) || !isset($_GET['guest_name'])) {
    die("Booking ID and Guest Name required.");
}

$id = intval($_GET['id']);
$guest_name = $_GET['guest_name'];

$stmt = $conn->prepare("SELECT * FROM bookings WHERE id=? AND guest_name=?");
$stmt->bind_param("is", $id, $guest_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("No booking found with the provided ID and Guest Name.");
}

$booking = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Booking</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-cover bg-center font-sans" 
      style="background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTb3cef9SCnWdOGeMBQHmUG0Q4rqhaUpswq4A&s');">

<div class="bg-black bg-opacity-50 min-h-screen p-6 flex items-center justify-center">

    <div class="bg-black bg-opacity-30 p-6 rounded-lg shadow-lg max-w-lg w-full">

        <h1 class="text-4xl font-bold text-yellow-200 text-center mb-6">Update Booking</h1>

        <?php if($message): ?>
            <div class="bg-green-500 text-black font-semibold p-3 rounded mb-4 text-center">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="grid grid-cols-1 gap-4">
            <input type="hidden" name="id" value="<?= $booking['id'] ?>">

            <!-- Guest Name -->
            <input type="text" name="guest_name" value="<?= htmlspecialchars($booking['guest_name']) ?>" 
                   placeholder="Guest Name" 
                   class="border border-yellow-200 bg-transparent text-yellow-200 px-4 py-3 rounded placeholder-yellow-400" required>

            <!-- Room Type -->
            <select name="room_type" id="room_type" class="border border-yellow-200 bg-transparent text-yellow-200 px-4 py-3 rounded" required>
                <?php
                $rooms = ["Standard","Deluxe","Suite","Presidential"];
                foreach($rooms as $room){
                    $selected = ($booking['room_type'] === $room) ? "selected" : "";
                    echo "<option value='$room' $selected>$room</option>";
                }
                ?>
            </select>

            <!-- Check-in with floating label -->
            <div class="relative">
                <input type="date" name="check_in" id="check_in" value="<?= $booking['check_in'] ?>"
                       class="peer border border-yellow-200 bg-yellow-50 bg-opacity-20 text-yellow-900 px-4 pt-5 pb-2 rounded w-full" required>
                <label for="check_in" class="absolute left-4 top-2 text-yellow-400 text-sm transition-all 
                       peer-placeholder-shown:top-5 peer-placeholder-shown:text-yellow-200 peer-placeholder-shown:text-base">
                    Check In
                </label>
            </div>

            <!-- Check-out with floating label -->
            <div class="relative">
                <input type="date" name="check_out" id="check_out" value="<?= $booking['check_out'] ?>"
                       class="peer border border-yellow-200 bg-yellow-50 bg-opacity-20 text-yellow-900 px-4 pt-5 pb-2 rounded w-full" required>
                <label for="check_out" class="absolute left-4 top-2 text-yellow-400 text-sm transition-all 
                       peer-placeholder-shown:top-5 peer-placeholder-shown:text-yellow-200 peer-placeholder-shown:text-base">
                    Check Out
                </label>
            </div>

            <!-- Guests Count -->
            <input type="number" name="guests_count" value="<?= $booking['guests_count'] ?>" 
                   placeholder="Number of Guests" 
                   class="border border-yellow-200 bg-transparent text-yellow-200 px-4 py-3 rounded placeholder-yellow-400" required>

            <!-- Price -->
            <input type="number" name="price" id="price" value="<?= $booking['price'] ?>" 
                   placeholder="Price" class="border border-yellow-200 bg-transparent text-yellow-200 px-4 py-3 rounded placeholder-yellow-400" readonly required>

            <!-- Status -->
            <select name="status" id="status" class="border border-yellow-200 bg-transparent text-yellow-200 px-4 py-3 rounded" required>
                <?php
                $statuses = ["Booked","Pending","Cancelled"];
                foreach($statuses as $statusOption){
                    $selected = ($booking['status'] === $statusOption) ? "selected" : "";
                    echo "<option value='$statusOption' $selected>$statusOption</option>";
                }
                ?>
            </select>

            <!-- Submit -->
            <button type="submit" class="bg-yellow-600 hover:bg-yellow-500 text-black font-semibold px-4 py-2 rounded w-full">
                Update Booking
            </button>
        </form>

    </div>

</div>

<script>
const roomPrices = { "Standard": 10000, "Deluxe": 20000, "Suite": 35000, "Presidential": 50000 };

// Auto-update price on room selection
document.getElementById('room_type').addEventListener('change', function(){
    document.getElementById('price').value = roomPrices[this.value] || '';
});
</script>

</body>
</html>
