<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "arczon_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$service = $_POST['service'];
$message = $_POST['message'];

$sql = "INSERT INTO enquiries (name, email, service, message)
VALUES ('$name', '$email', '$service', '$message')";

if ($conn->query($sql) === TRUE) {
  echo "Thank you! Your enquiry has been submitted.";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
