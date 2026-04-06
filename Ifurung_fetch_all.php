<?php
include 'Ifurung_dbconfig.php'; // PDO connection file


    $stmt = $conn->prepare("SELECT * FROM attendees");

    $stmt->execute();

    // Fetch all rows as associative array
    $attendees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Display results nicely
    echo "<h2>All Attendees:</h2>";
    echo "<pre>";
    print_r($attendees);
    echo "</pre>";


?>