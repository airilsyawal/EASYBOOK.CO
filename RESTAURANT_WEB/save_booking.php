<?php
// save_booking.php

// Database configuration
$servername = "localhost";   // Usually localhost
$username = "root";          // Your phpMyAdmin username
$password = "";              // Your phpMyAdmin password
$dbname = "restaurant_web";  // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize POST inputs
$name = $conn->real_escape_string($_POST['name']);
$restaurant = $conn->real_escape_string($_POST['restaurant']);
$booking_date = $conn->real_escape_string($_POST['booking_date']);
$booking_time = $conn->real_escape_string($_POST['booking_time']);
$guests = (int)$_POST['guests'];

// Insert booking into database
$sql = "INSERT INTO bookings (name, restaurant, booking_date, booking_time, guests)
        VALUES ('$name', '$restaurant', '$booking_date', '$booking_time', '$guests')";

if ($conn->query($sql) === TRUE) {
    // Redirect to success page
    header("Location: success.html");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
