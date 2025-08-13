
<?php
// admin.php

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurant_web";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all bookings
$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - Bookings</title>
<link rel="stylesheet" href="admin.css">
<style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
    h1 { text-align: center; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; background: #fff; }
    th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
    th { background: orange; color: #fff; }
    tr:nth-child(even) { background: #f9f9f9; }
</style>
</head>
<body>

<h1>All Restaurant Bookings</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Restaurant</th>
        <th>Date</th>
        <th>Time</th>
        <th>Guests</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['restaurant']}</td>
                <td>{$row['booking_date']}</td>
                <td>{$row['booking_time']}</td>
                <td>{$row['guests']}</td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No bookings yet.</td></tr>";
    }
    $conn->close();
    ?>
</table>

</body>
</html>
