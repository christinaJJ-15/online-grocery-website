<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "feeed";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $feedback = $_POST['feedback'];
  $sql = "INSERT INTO feeedback (name, email, feedback) VALUES ('$name', '$email', '$feedback')";
  if ($conn->query($sql) === TRUE) {
    echo "Feedback submitted successfully!";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
}
$sql = "SELECT * FROM feeedback";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<p>Name: " . $row['name'] . "</p>";
    echo "<p>Email: " . $row['email'] . "</p>";
    echo "<p>Feedback: " . $row['feedback'] . "</p>";
    echo "<hr>";
  }
} else {
  echo "No feedbacks yet.";
}
$conn->close();
?>
