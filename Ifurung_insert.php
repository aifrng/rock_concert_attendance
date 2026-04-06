<?php
include 'Ifurung_dbconfig.php';

$message = "";

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $concert_date = $_POST['concert_date'];
    $ticket_type = $_POST['ticket_type'];
    $seat_number = $_POST['seat_number'];
    $total_paid = $_POST['total_paid'];

    try {
        $stmt = $conn->prepare("INSERT INTO attendees (name, email, concert_date, ticket_type, seat_number, total_paid) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $concert_date, $ticket_type, $seat_number, $total_paid]);

        $message = "Attendee added successfully!";
    } catch(PDOException $e){
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Attendee</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333;
        }
        .container {
            width: 500px;
            margin: 50px auto;
            background: #e8f5e9;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #2ecc71;
        }
        form input, form button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 1em;
        }
        form button {
            background-color: #2ecc71;
            color: white;
            border: none;
            cursor: pointer;
        }
        form button:hover {
            background-color: #27ae60;
        }
        .message {
            text-align: center;
            margin-bottom: 15px;
            color: #2ecc71;
            font-weight: bold;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #2ecc71;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add New Attendee</h2>

    <?php if($message) echo "<div class='message'>$message</div>"; ?>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="date" name="concert_date" required>
        <input type="text" name="ticket_type" placeholder="Ticket Type" required>
        <input type="text" name="seat_number" placeholder="Seat Number" required>
        <input type="number" step="0.01" name="total_paid" placeholder="Total Paid" required>
        <button type="submit" name="submit">Add Attendee</button>
    </form>

    <a href="Ifurung_fetch.php">Back to List</a>
</div>

</body>
</html>