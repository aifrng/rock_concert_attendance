<?php
include 'Ifurung_dbconfig.php';

if (!isset($_GET['id'])) {
    die("Invalid ID");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM attendees WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: Ifurung_fetch.php"); 