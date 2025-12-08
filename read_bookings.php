<?php
include "config.php"; // your DB connection

// Fetch all bookings
$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);
$bookings = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read Bookings</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-cover bg-center font-sans"
      style="background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTmCv-LgkeKAw-T32_-3o3dzf7HdKcZZOzT8g&s');">

<div class="bg-black bg-opacity-50 min-h-screen p-6">
    <h1 class="text-4xl font-bold text-yellow-200 text-center mb-8">Read Bookings</h1>

    <div class="overflow-x-auto max-w-6xl mx-auto bg-black bg-opacity-30 p-6 rounded-lg shadow-lg">
        <table class="min-w-full divide-y divide-yellow-200 text-yellow-200">
            <thead class="bg-yellow-600 text-black">
                <tr>
                    <th class="px-4 py-2 text-left">ID</th>
                    <th class="px-4 py-2 text-left">Guest</th>
                    <th class="px-4 py-2 text-left">Room</th>
                    <th class="px-4 py-2 text-left">Check-In</th>
                    <th class="px-4 py-2 text-left">Check-Out</th>
                    <th class="px-4 py-2 text-left">Guests</th>
                    <th class="px-4 py-2 text-left">Price</th>
                    <th class="px-4 py-2 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-yellow-200">
                <?php if(!empty($bookings)): ?>
                    <?php foreach($bookings as $b): ?>
                        <tr class="hover:bg-yellow-100 hover:text-black transition">
                            <td class="px-4 py-2"><?php echo htmlspecialchars($b['id']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($b['guest_name']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($b['room_type']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($b['check_in']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($b['check_out']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($b['guests_count']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($b['price']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($b['status']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="px-4 py-2 text-center">No bookings found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
