<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$roomType = $_POST['roomType'];
$checkin = $_POST['checkin'];
$checkout = $_POST['checkout'];
$payment = $_POST['payment'];

$sql = "INSERT INTO bookings (name, email, roomType, checkin, checkout, paymentMethod)
        VALUES ('$name', '$email', '$roomType', '$checkin', '$checkout', '$payment')";

if ($conn->query($sql) === TRUE) {
  header("Location: ../confirmation.html");
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>
