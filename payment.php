<?php
// Database connection parameters
$db_host = 'localhost';     // Change this to your database host
$db_user = 'root';     // Change this to your database username
$db_pass = ''; // Change this to your database password
$db_name = 'paymentdb';     // Change this to your database name

// Create a database connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$card_number = $_POST['card_number'];
$expiry_date = $_POST['expiry_date'];
$cvv = $_POST['cvv'];

// SQL query to insert data into the database
$sql = "INSERT INTO payments (name, phone, address, card_number, expiry_date, cvv)
        VALUES ('$name', '$phone', '$address', '$card_number', '$expiry_date', '$cvv')";

if (mysqli_query($conn, $sql)) {
    echo "Your order has been placed.";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

// Close the database connection
mysqli_close($conn);
?>
