<?php
include 'Ifurung_dbconfig.php';

$stmt = $conn->query("SELECT * FROM attendees");
$attendees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rock Concert Attendance</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f9f0; color: #333; margin: 0; padding: 0; }
        h2 { text-align: center; color: #2c6e49; padding: 20px 0; }
        table { width: 90%; margin: 20px auto; border-collapse: collapse; box-shadow: 0 0 10px rgba(0,0,0,0.1);}
        th, td { padding: 12px; text-align: center; border: 1px solid #ddd; }
        th { background-color: #2c6e49; color: #fff; }
        tr:nth-child(even) { background-color: #e6f2e6; }
        tr:hover { background-color: #c8e6c9; }
        a { text-decoration: none; font-weight: bold; }
        .edit { color: #006400; }
        .delete { color: #c00000; }
        .add { display: block; width: 120px; margin: 10px auto; padding: 8px; background-color: #2c6e49; color: white; text-align: center; border-radius: 5px; }
    </style>
</head>
<body>

<h2>Rock Concert Attendance</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Concert Date</th>
        <th>Ticket Type</th>
        <th>Seat Number</th>
        <th>Total Paid</th>
        <th>Actions</th>
    </tr>

    <?php if (!empty($attendees)): ?>
        <?php foreach ($attendees as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['concert_date'] ?></td>
                <td><?= $row['ticket_type'] ?></td>
                <td><?= $row['seat_number'] ?></td>
                <td>$<?= $row['total_paid'] ?></td>
                <td>
                    <a href="Ifurung_insert.php" style="background:#28a745;color:#fff;padding:8px 15px;border-radius:5px;text-decoration:none;">Add New Attendee</a>
                    <a href="Ifurung_update.php?id=<?= $row['id'] ?>" style="color:#28a745;">Edit</a> | 
                    <a href="Ifurung_delete.php?id=<?= $row['id'] ?>" style="color:#dc3545;">Delete</a>
                </td>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="8">No attendees found</td></tr>
    <?php endif; ?>
</table>

</body>
</html>