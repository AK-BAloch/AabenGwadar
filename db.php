<?php
// db.php - change these to your real values
$host = 'localhost';
$user = 'gwadar_user';      // <-- change to your DB user
$pass = 'YOUR_DB_PASSWORD'; // <-- change to your DB password
$db   = 'gwadar_shop';      // <-- change to your DB name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
