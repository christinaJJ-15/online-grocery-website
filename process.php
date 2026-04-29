<?php
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "project";
$conn = new mysqli($servername, $username_db, $password_db, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$username = $_POST['username'];
$password = $_POST['password'];
$sql = "SELECT * FROM loginn WHERE username = '$username' AND password = '$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    header("Location: chris1.html");
} else {
    echo "Username or password is incorrect. <a href='chris.html'>Try again</a>";
}
$conn->close();
?>

