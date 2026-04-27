<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registration_db";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  if (empty($email) || empty($password)) {
    echo "Email and password are required!";
    exit;
  }

  $sql = "SELECT * FROM users WHERE email='$email'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();



    if ($password === $row['password']) {
      $_SESSION['id'] = $row['id'];
      $_SESSION['fullname'] = $row['fullname'];
      $_SESSION['email'] = $row['email'];

      header("Location: dashboard.html");
      exit();
    } else {
      echo "Wrong password";
    }
  } else {
    echo "No user found";
  }
}

$conn->close();
?>