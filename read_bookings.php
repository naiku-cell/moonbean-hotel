<?php
// Debug + guaranteed output
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "STEP 0: script started<br>";

include "config.php"; // ensure this path is correct

echo "STEP 1: included config<br>";

// Simple test query
$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);

if (!$result) {
    die("STEP 2: Query failed: " . $conn->error);
}

echo "STEP 3: Query executed. Rows: " . $result->num_rows . "<br>";

if ($result->num_rows === 0) {
    echo "STEP 4: Table contains 0 rows<br>";
    $conn->close();
    exit;
}

echo "<pre>";
while ($row = $result->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

$conn->close();
?>
