<?php
$host = "localhost";
$user = "root"; // XAMPP default
$pass = "";
$db = "pharmacy_db";

$conn = mysqli_connect($host, $user, $pass, $db);
if(!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
