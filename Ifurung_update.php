<?php
include 'Ifurung_dbconfig.php';

if (!isset($_GET['id'])) {
    die("Invalid ID");
}

$id = $_GET['id'];

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM attendees WHERE id = :id");
$stmt->execute([':id' => $id]);
$attendee = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$attendee) {
    die("Attendee not found");
}

// Update record
if (isset($_POST['submit'])) {
    $sql = "UPDATE attendees SET 
                name = :name, 
                email = :email,
                concert_date = :concert_date,
                ticket_type = :ticket_type,
                seat_number = :seat_number,
                total_paid = :total_paid
            WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':name' => $_POST['name'],
        ':email' => $_POST['email'],
        ':concert_date' => $_POST['concert_date'],
        ':ticket_type' => $_POST['ticket_type'],
        ':seat_number' => $_POST['seat_number'],
        ':total_paid' => $_POST['total_paid'],
        ':id' => $id
    ]);

    header("Location: fetch.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Attendee</title>
    <style>
        body { font-family: Arial; background: #f0f9f0; color: #333; padding: 20px; }
        h2 { color: #28a745; }
        input, select { padding: 10px; margin: 5px 0; width: 100%; }
        input[type=submit] { background: #28a745; color: #fff; border: none; cursor: pointer; }
        input[type=submit]:hover { background: #218838; }
        form { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);}
    </style>
</head>
<body>

<h2>Edit Attendee</h2>
<form method="post">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($attendee['name']) ?>" required>
    
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($attendee['email']) ?>" required>
    
    <label>Concert Date</label>
    <input type="date" name="concert_date" value="<?= $attendee['concert_date'] ?>" required>
    
    <label>Ticket Type</label>
    <select name="ticket_type" required>
        <option value="VIP" <?= $attendee['ticket_type'] == 'VIP' ? 'selected' : '' ?>>VIP</option>
        <option value="Regular" <?= $attendee['ticket_type'] == 'Regular' ? 'selected' : '' ?>>Regular</option>
    </select>
    
    <label>Seat Number</label>
    <input type="text" name="seat_number" value="<?= $attendee['seat_number'] ?>" required>
    
    <label>Total Paid</label>
    <input type="number" step="0.01" name="total_paid" value="<?= $attendee['total_paid'] ?>" required>
    
    <input type="submit" name="submit" value="Update Attendee">
</form>

</body>
</html>