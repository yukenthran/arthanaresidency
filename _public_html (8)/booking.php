<?php
$servername = "localhost";
$username = "u845421989_resort"; 
$password = "RESORt123@"; 
$dbname = "u845421989_resort"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed");
}

// Get form inputs safely
$room_name = $_POST['room_name'];
$price     = $_POST['price'];
$email     = $_POST['email'];
$phone     = $_POST['phone'];
$checkin   = $_POST['checkin'];
$checkout  = $_POST['checkout'];
$rooms     = $_POST['rooms'];
$adults    = $_POST['adults'];
$children  = $_POST['children'];

// Insert with all required fields
$sql = "INSERT INTO bookings (room_name, price, email, phone, checkin, checkout, rooms, adults, children) 
        VALUES ('$room_name', '$price', '$email', '$phone', '$checkin', '$checkout', '$rooms', '$adults', '$children')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Booking successful!";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>
