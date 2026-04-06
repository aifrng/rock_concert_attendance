<?php
$host = "localhost";
$dbname = "rock_concert_attendance";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

     echo "Database connection established to " . $dbname;
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>