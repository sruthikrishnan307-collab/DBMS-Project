<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $username = $_POST['user'];
    $password = $_POST['pass'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['user'] = $username;
        header("Location: index.php");
    } else {
        echo "<script>alert('Wrong username or password');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Movie Booking</title>
    <style>
        /* This sets the background for the whole page */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            /* A nice dark gradient background */
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
        }

        /* The Login Box */
        .login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px); /* Blurs the background behind the box */
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            width: 350px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: white;
        }

        h2 { margin-bottom: 30px; font-weight: 300; letter-spacing: 2px; }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            outline: none;
            box-sizing: border-box; /* Ensures padding doesn't break width */
        }

        input::placeholder { color: #ddd; }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #e50914; /* Cinema Red */
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 20px;
        }

        button:hover { background: #ff0a16; transform: scale(1.02); }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>CINEMA LOGIN</h2>
        <form method="POST">
            <input type="text" name="user" placeholder="Username" required>
            <input type="password" name="pass" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>

</body>
</html>