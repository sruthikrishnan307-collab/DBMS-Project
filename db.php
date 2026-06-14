<?php
$host = "127.0.0.1";
$user = "root";     
$pass = "";         
$db   = "movie_booking";
$port = 3307; // <-- Add your XAMPP MySQL port number here if it's not 3306

// Add the port variable to the end of the connection line
$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>