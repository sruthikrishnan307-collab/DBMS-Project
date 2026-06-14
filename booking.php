<?php 
include 'db.php'; 
$movie_id = $_GET['movie_id'] ?? 1;
// Handle Booking
if(isset($_POST['seat'])) {
    $seat = $_POST['seat'];
    mysqli_query($conn, "INSERT INTO bookings (show_id, seat_number) VALUES (1, '$seat')");
    echo "<script>alert('Seat $seat Booked!'); window.location.href='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        .grid { display: grid; grid-template-columns: repeat(5, 50px); gap: 10px; justify-content: center; margin-top: 30px; }
        .seat { width: 50px; height: 50px; cursor: pointer; border: 1px solid #333; }
        .booked { background: red; cursor: not-allowed; }
        .screen { width: 290px; height: 10px; background: #333; margin: 10px auto; }
    </style>
</head>
<body>
    <h2 align="center">Select a Seat</h2>
    <div class="screen"></div>
    <form method="POST">
        <div class="grid">
            <?php
            $b_res = mysqli_query($conn, "SELECT seat_number FROM bookings");
            $booked = [];
            while($r = mysqli_fetch_assoc($b_res)) { $booked[] = $r['seat_number']; }

            for($i=1; $i<=25; $i++) {
                $status = in_array($i, $booked) ? 'booked' : 'available';
                $disabled = in_array($i, $booked) ? 'disabled' : '';
                echo "<button type='submit' name='seat' value='$i' class='seat $status' $disabled>$i</button>";
            }
            ?>
        </div>
    </form>
</body>
</html>