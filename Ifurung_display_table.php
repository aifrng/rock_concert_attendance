<?php
// Include your PDO database connection
include 'Ifurung_dbconfig.php';

try {
    // Fetch all attendees
    $stmt = $conn->prepare("SELECT * FROM attendees ORDER BY id ASC");
    $stmt->execute();
    $attendees = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e){
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rock Concert Attendance</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            padding: 30px 0;
            color: #2ecc71;
        }
        table {
            width: 90%;
            margin: 0 auto 50px auto;
            border-collapse: collapse;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #2ecc71;
            color: #fff;
            letter-spacing: 1px;
        }
        tr:nth-child(even) {
            background-color: #e8f5e9;
        }
        tr:hover {
            background-color: #a3e4a3;
        }
        a.button {
            text-decoration: none;
            background-color: #2ecc71;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            margin: 2px;
            display: inline-block;
        }
        a.button:hover {
            background-color: #27ae60;
        }
        .add-new {
            display: block;
            width: 150px;
            margin: 20px auto;
            text-align: center;
        }
    </style>
</head>
<body>

<h2>Rock Concert Attendance</h2>

<a href="insert.php" class="button add-new">Add New Attendee</a>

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

    <?php if(!empty($attendees)): ?>
        <?php foreach($attendees as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']); ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['email']); ?></td>
                <td><?= htmlspecialchars($row['concert_date']); ?></td>
                <td><?= htmlspecialchars($row['ticket_type']); ?></td>
                <td><?= htmlspecialchars($row['seat_number']); ?></td>
                <td>$<?= htmlspecialchars($row['total_paid']); ?></td>
                <td>
                    <a href="Ifurung_update.php?id=<?= $row['id']; ?>" class="button">Edit</a>
                    <a href="Ifurung_delete.php?id=<?= $row['id']; ?>" class="button" onclick="return confirm('Are you sure you want to delete this attendee?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="8">No data found</td></tr>
    <?php endif; ?>
</table>

</body>
</html>