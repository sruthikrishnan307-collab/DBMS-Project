<?php
session_start();
include 'db.php';

if (isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    $delete_query = "DELETE FROM bookings WHERE id = $booking_id";
    
    if (mysqli_query($conn, $delete_query)) {
        header("Location: index.php?msg=cancelled");
        exit();
    }
}
header("Location: index.php");
exit();
?>