<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "signup";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$sql = "SELECT * FROM signupform WHERE username = '$username' OR email = '$email'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
  echo "Username or email already exists";
} else {
  $sql = "INSERT INTO signupform (username, email, password) VALUES ('$username', '$email', '$password')";
  if ($conn->query($sql) === TRUE) {
    header("Location: chris1.html");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
}
$conn->close();
?>
