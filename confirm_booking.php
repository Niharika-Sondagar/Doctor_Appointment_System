<?php
// connect to database
$conn = new mysqli('localhost', 'root', '', 'ce2_050');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Always sanitize input

    // Mark the time slot as booked
    $sql = "UPDATE appointments SET is_booked = 1 WHERE id = $id AND is_booked = 0";

    if ($conn->query($sql) === TRUE) {
       header("location:upload_index.php");
    } else {
        echo "Error booking appointment.";
    }
} else {
    echo "Invalid appointment ID.";
}

$conn->close();
?>