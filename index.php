<?php
session_start();
// 1. Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

// 2. Fetch Movies
$movies_query = mysqli_query($conn, "SELECT * FROM movies");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Now Showing - Cinema</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), 
                        url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-attachment: fixed;
            color: white;
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header h1 { font-weight: 300; letter-spacing: 5px; text-transform: uppercase; }
        
        h2 { font-weight: 400; letter-spacing: 2px; border-bottom: 2px solid rgba(255,255,255,0.1); padding-bottom: 10px; margin-top: 40px; }

        /* Container for Movie Cards */
        .movie-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-bottom: 40px;
        }

        /* Matching Glass Card Style */
        .movie-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 15px;
            width: 250px;
            padding: 20px;
            text-align: center;
            transition: 0.3s;
        }

        .movie-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.2);
        }

        .movie-card h3 { margin: 15px 0; font-size: 1.4rem; }
        .movie-card p { color: #ccc; font-style: italic; }

        .btn-book {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 25px;
            background: #e50914;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-book:hover { background: #ff0a16; }

        .logout-link {
            position: absolute;
            top: 20px;
            right: 40px;
            color: #ccc;
            text-decoration: none;
        }
        
        .alert-success {
            background: rgba(46, 204, 113, 0.2);
            border: 1px solid #2ecc71;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <a href="logout.php" class="logout-link">Logout (<?php echo $_SESSION['user']; ?>)</a>

    <div class="header">
        <h1>🎬 Now Showing</h1>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'cancelled'): ?>
        <div class="alert-success">
            ❌ Booking has been successfully cancelled!
        </div>
    <?php endif; ?>

    <div class="movie-grid">
        <?php while($row = mysqli_fetch_assoc($movies_query)): ?>
            <div class="movie-card">
                <h3><?php echo $row['title']; ?></h3>
                <p><?php echo $row['genre']; ?></p>
                <a href="booking.php?id=<?php echo $row['id']; ?>" class="btn-book">Book Now</a>
            </div>
        <?php endwhile; ?>
    </div>

    <h2>🎟️ Your Current Bookings</h2>
    <div class="movie-grid">
        <?php
        // Fetch users' current bookings by joining bookings and movies table
        $bookings_query = mysqli_query($conn, "SELECT bookings.id as b_id, movies.title, bookings.seat_number 
                                               FROM bookings 
                                               INNER JOIN movies ON bookings.show_id = movies.id");

        if ($bookings_query && mysqli_num_rows($bookings_query) > 0):
            while($booking = mysqli_fetch_assoc($bookings_query)): 
        ?>
            <div class="movie-card" style="border-color: rgba(229, 9, 20, 0.4);">
                <h3><?php echo $booking['title']; ?></h3>
                <p>Seat Number: <b><?php echo $booking['seat_number']; ?></b></p>
                
                <a href="cancel.php?id=<?php echo $booking['b_id']; ?>" 
                   class="btn-book" 
                   style="background: #333; border: 1px solid #e50914;"
                   onclick="return confirm('Are you sure you want to cancel this ticket?');">
                   Cancel Ticket
                </a>
            </div>
        <?php 
            endwhile;
        else:
            echo "<p style='color: #ccc; font-style: italic;'>No active bookings found in the system.</p>";
        endif;
        ?>
    </div>

</body>
</html>